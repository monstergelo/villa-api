<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'third_party/google-api-php-client/vendor/autoload.php';

class NotificationTokenModel extends MY_Model {
  public $tablename = 'notification_token';
  public $field = [
    "user_id",
    "user_type",
    "token",
  ];

  public function generate_token()
  {
    $client = new Google_Client();
    try {
      $client->setAuthConfig(APPPATH . 'config/firebase.json');
      $client->addScope(Google_Service_FirebaseCloudMessaging::CLOUD_PLATFORM);

      $client->fetchAccessTokenWithAssertion();
      $accessToken = $client->getAccessToken();
      $oauthToken = $accessToken["access_token"];

      return $oauthToken;

    } catch (Google_Exception $e) {
      return $e;
    }
  }

  public function store_notification_token($data) {
    $check = parent::getOne([
      "user_id" => $data["user_id"],
      "user_type" => $data["user_type"],
    ]);

    if(!empty($check)) {
      parent::update([
        "user_id" => $data["user_id"],
        "user_type" => $data["user_type"],
        "token" => $data["token"],
        "pic" => $data["pic"] ?? 'root'
      ], $check["id"]);
    } else {
      parent::insert([
        "user_id" => $data["user_id"],
        "user_type" => $data["user_type"],
        "token" => $data["token"],
        "pic" => $data["pic"] ?? 'root'
      ]);
    }

    return parent::getOne([
      "user_id" => $data["user_id"],
      "user_type" => $data["user_type"],
    ]);
  }

  public function get_chat_member($filter) {
    $query = $this->query(
      "SELECT DISTINCT
        u.id AS user_id,
        c.pic,
        t.token
      FROM chat_log c
      JOIN user_info u ON u.username = c.pic
      JOIN notification_token t ON user_id = u.id
      WHERE c.department = :department
      AND c.villa_code = :villa_code
      AND c.maintenance_no = :maintenance_no
      AND c.pic <> :username
      ", [
        ":department" => $filter["department"],
        ":villa_code" => $filter["villa_code"],
        ":maintenance_no" => $filter["maintenance_no"],
        ":username" => $filter["username"],
      ]);
  
    return $query->result_array();
  }

  public function get_guest_chat_member($filter) {
    $query = $this->query(
      "SELECT DISTINCT
          u.id AS user_id,
          c.pic,
          t.token
        FROM chat_log c
        JOIN user_info u ON u.username = c.pic
        JOIN acl ON acl.id = u.acl_id
        JOIN notification_token t ON user_id = u.id AND user_type = '1'
        WHERE acl.name IN ('SPV_Engineering', 'SPV_Housekeeping')
        AND c.pic <> :username

        UNION

        SELECT DISTINCT
          c.transaction_id,
          c.pic,
          t.token
        FROM transaction_villa_guest_chat_log c
        JOIN transaction_villa g ON g.id = c.transaction_id
        JOIN notification_token t ON user_id = g.id AND user_type = 2
        WHERE g.id = :transaction_id
        AND c.pic LIKE '%/%'
        AND c.pic <> :username
      ", [
        ":transaction_id" => $filter["transaction_id"],
        ":username" => $filter["username"],
      ]);
  
    return $query->result_array();
  }

  public function get_merchant_chat_member($filter) {
    $query = $this->query(
      "SELECT DISTINCT
        u.id AS user_id,
        c.pic,
        t.token
      FROM merchant_chat_log c
      JOIN merchant u ON u.username = c.pic
      JOIN notification_token t ON t.user_id = u.id AND t.user_type = '3'
      WHERE c.merchant_id = :merchant_id
      AND c.pic <> :username

      UNION ALL

      SELECT DISTINCT
        u.id AS user_id,
        c.pic,
        t.token
      FROM merchant_chat_log c
      JOIN user_info u ON u.username = c.pic
      JOIN notification_token t ON user_id = u.id AND user_type = '1'
      WHERE c.merchant_id = :merchant_id
      AND c.pic <> :username
      ", [
        ":merchant_id" => $filter["merchant_id"],
        ":username" => $filter["username"],
      ]);
  
    return $query->result_array();
  }
}

/* End of file VillaModel.php */

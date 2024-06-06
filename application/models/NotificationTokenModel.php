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

  private function generate_token()
  {
    $client = new Google_Client();
    try {
      $client->setAuthConfig(APPPATH . 'config\firebase.json');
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
}

/* End of file VillaModel.php */

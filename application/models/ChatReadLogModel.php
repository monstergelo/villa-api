<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ChatReadLogModel extends MY_Model {
  public $tablename = 'chat_read_log';
  public $field = [
    "department",
    "villa_code",
    "maintenance_no",
    "date_last_read",
  ];

  public function log_read($department, $villa_code, $maintenance_no, $pic, $latest_date) {
    $model_data = [
      "department" => $department,
      "villa_code" => $villa_code,
      "maintenance_no" => $maintenance_no,
      "pic" => $pic,
    ];
    $check = $this->getOne($model_data);
    $result = null;

    if(!empty($check)) {
      $laterest = max(array_map('strtotime', [$check["date_last_read"], $latest_date]));
      $model_data["date_last_read"] = date("Y-m-d H:i:s", $laterest);
      $result = $this->update($model_data, $check["id"]);
    } else {
      $model_data["date_last_read"] = $latest_date;
      $result = $this->insert($model_data);
    }

    return $result;
  }
  
  public function log_read_guest($transaction_id, $pic, $latest_date) {
    $model_data = [
      "transaction_id" => $transaction_id,
      "pic" => $pic,
    ];
    $check = $this->getOne($model_data);
    $result = null;

    if(!empty($check)) {
      $laterest = max(array_map('strtotime', [$check["date_last_read"], $latest_date]));
      $model_data["date_last_read"] = date("Y-m-d H:i:s", $laterest);
      $result = $this->update($model_data, $check["id"]);
    } else {
      $model_data["date_last_read"] = $latest_date;
      $result = $this->insert($model_data);
    }

    return $result;
  }
}

/* End of file ChatLogModel.php */

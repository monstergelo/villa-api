<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MerchantChatReadLogModel extends MY_Model {
  public $tablename = 'merchant_chat_read_log';
  public $field = [
    "merchant_id",
    "username",
  ];

  public function log_read($merchant_id, $pic, $latest_date) {
    $model_data = [
      "merchant_id" => $merchant_id,
      "username" => $pic,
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

/* End of file MerchantChatLogModel.php */

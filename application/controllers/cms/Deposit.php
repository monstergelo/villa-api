<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Deposit extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');

    $this->load->model('VillaModel');
    $this->load->model('DepositModel');
    $this->load->model('DepositLogModel');
    $this->load->model('TransactionVillaModel');
    $this->model = $this->DepositModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->file = [

    ];

    $this->relation = [
      [
        "name"  => "transaction_villa",
        "model" => $this->TransactionVillaModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "transaction_id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->params = [
      "detail" => [
        "code" => null,
        "deposit_date" => null,
        "deposit_type" => null,
        "notes" => null,
        "amount" => null,
        "status" => null,
        "transaction_id" => null,
        "transaction_villa" => null
      ]
    ];
	}
//======================================================================
  public function _create($postData) {
    $code = $this->_generate_code("DE", "code");
    $postData["code"] = $code;

    $result = parent::_create($postData);

    if(!empty($result)) {
      $log_data = [
        "deposit_id" => $result["data"],
        "status" => $postData["status"],
        "description" => "",
      ]; 
      $this->DepositLogModel->insert($log_data);
    }

    return $result;
  }
//======================================================================
  public function _update($postData) {
    if(isset($postData["status"])){
      $this->DepositLogModel->insert([
        "deposit_id" => $postData["id"],
        "status" => $postData["status"],
        "description" => "",
      ]);
    }

    return parent::_update($postData);
  }
//======================================================================
  public function _list($postData, $option) {
    if(isset($postData["status"]) AND $postData["status"] == "") {
      unset($postData["status"]);
    }

    if(!empty($postData["date_start"])) {
      $postData["deposit_date >="] = $postData["date_start"];
    }
    unset($postData["date_start"]);
    
    if(!empty($postData["date_end"])) {
      $postData["deposit_date <="] = $postData["date_end"];
    }
    unset($postData["date_end"]);

    $list = $this->model->getPerTransaction($postData, $option);

    return $list;
  }
//======================================================================
  public function _detail($postData) {
    $detail = $this->model->getPerTransaction($postData, []);
    $detail = !empty($detail) ? $detail[0] : [];
    $detail["total"] = $detail["amount"];
    unset($detail["amount"]);
    unset($detail["date_inserted"]);
    unset($detail["date_last_updated"]);
    unset($detail["pic"]);

    $list = [];
    if(!empty($detail)) {
      $list = $this->model->getAll(["transaction_id" => $detail["transaction_id"]]);

      usort($list, function($a, $b) {
        return $a["deposit_date"] < $b["deposit_date"];
      });

      $deposit = 0;
      foreach ($list as $key => &$value) {
        $deposit += $value["amount"];
        $value["amount"] = round($value["amount"]);
        $value["deposit"] = round($deposit);
      }

      usort($list, function($a, $b) {
        return $a["deposit_date"] > $b["deposit_date"];
      });
    }

    $log = [];
    if(!empty($list)) {
      $deposit_ids = array_column($list, "id");
      $log = $this->DepositLogModel->getAll(["deposit_id" => $deposit_ids]);
    }

    $detail["history"] = $list;
    $detail["log"] = $log;

    return $detail;
  }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_checkout extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

		$this->load->model('TransactionCheckoutDetailModel');
		$this->load->model('TransactionCheckoutModel');
		$this->load->model('TransactionCheckoutHousekeepingModel');
		$this->load->model('TransactionCheckoutHousekeepingDetailModel');
		$this->load->model('TransactionVillaModel');
		$this->load->model('VillaInventoryModel');
		$this->load->model('UserInfoModel');
    $this->model = $this->TransactionCheckoutModel;

    $this->relation = [
			[
        "name"  => "transaction_checkout_detail",
        "model" => $this->TransactionCheckoutDetailModel,
        "type"  => "many",
        "from"  => "transaction_id",
        "to"    => "transaction_no",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_checkout_housekeeping",
        "model" => $this->TransactionCheckoutHousekeepingModel,
        "type"  => "many",
        "from"  => "transaction_id",
        "to"    => "transaction_no",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "detail" => [
        "transaction_no" => null,
				"transaction_date" => null,
				"villa_code" => null,
				"villa_name" => null,
				"guest_email" => null,
				"guest_name" => null,
				"check_in" => null,
				"check_out" => null,
				"cost" => null,
				"deposit" => null,
				"status" => null,
				"notes" => null,
				"transaction_checkout_detail" => null,
      ]
    ];
	}
//=================================================================================================================
  public function _list($postData, $option){
    $list = parent::_list($postData, $option);
    $email_list = array_column($list, "guest_email");

    $guest = $this->TransactionVillaModel->getAll(["guest_email" => $email_list]);
    $guest = array_column($guest, null, "guest_email");

    foreach ($list as $key => &$value) {
      $email = $value["guest_email"];
      $value["guest_phone_number"] = !empty($guest[$email]) ? $guest[$email]["guest_phone_number"] : "";
    }

    return $list;
  }
//=================================================================================================================
  public function _room_list($postData) {
    $inventory = $this->VillaInventoryModel->getAll(["villa_code" => $postData["villa_code"]]);
    $inventory_room = array_column($inventory, "room_name", "room_name");

    return array_values($inventory_room);
  }
  public function room_list(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_room_list"), [
      "postData" => $postData
    ]);

    return $result;
  }
//=================================================================================================================
  public function _detail($postData){
    $detail = parent::_detail($postData);
    $email = $detail["guest_email"];

    //guest data
    $guest = $this->TransactionVillaModel->getAll(["guest_email" => $email]);
    $guest = array_column($guest, null, "guest_email");
    $detail["guest_phone_number"] = !empty($guest[$email]) ? $guest[$email]["guest_phone_number"] : "";

    //housekeeping log
    $log = $this->TransactionCheckoutHousekeepingModel->getAll(["transaction_id" => $detail["transaction_no"]]);
    $log_detail = $this->TransactionCheckoutHousekeepingDetailModel->getAll(["transaction_id" => $detail["transaction_no"]]);
    $log_detail = array_filter($log_detail, function($item) {
      return $item["qty"] != $item["actual_qty"];
    });
    $log_detail = array_compact($log_detail, "housekeeping_id");

    $employee_code_list = array_column($log, "receiver_employee_code");
    $employee = $this->UserInfoModel->getAll(["employee_code" => $employee_code_list]);
    $employee = array_column($employee, "employee_name", "employee_code");

    $inventory = $this->VillaInventoryModel->getAll(["villa_code" => $detail["villa_code"]]);
    $inventory_room = array_column($inventory, null, "room_name");

    $log = array_column($log, null, "room_name");
    $log_per_room = [];
    foreach ($inventory_room as $key => $_) {
      if(empty($log[$key])) {
        $log[$key] = [
          "id"                      => null,
          "transaction_id"          => $detail["transaction_no"],
          "inspection_date"         => null,
          "room_name"               => $key,
          "receiver_employee_code"  => null,
          "status"                  => 0,
          "notes"                   => "",
          "date_inserted"           => null,
          "date_last_updated"       => null,
          "pic"                     => "",
          "detail" => []
        ];
      } else {
        $value = &$log[$key];
  
        $value["detail"] = !empty($log_detail[$value["id"]]) ? $log_detail[$value["id"]] : [];
        $value["receiver_employee_name"] = !empty($employee[$value["receiver_employee_code"]]) ? $employee[$value["receiver_employee_code"]] : "";
      }
    }

    // $log = array_column($log, null, "room_name");
    $detail["transaction_checkout_housekeeping"] = $log;

    return $detail;
  }
//=================================================================================================================
  public function _update($postData){
    $update = parent::_update($postData);

    $newData = $this->_detail(["id" => $postData["id"]]);
    if(!empty($newData)) {
      $grand_total = 0;
      foreach ($newData["transaction_checkout_detail"] as $key => $value) {
        if(!empty($value["total_qty"]) AND !empty($value["price"])) {
          $grand_total += $value["total_qty"] * $value["price"];
        }
      }
      $this->TransactionCheckoutModel->update(["cost" => $grand_total], $postData["id"]);
    }
    
    return true;
  }
}

//======================================================================
// CONTOH
//======================================================================
// $this->relation = [
//   [
//     "name"  => "service_description",
//     "model" => $this->ServiceDescriptionModel,
//     "type"  => "many",
//     "from"  => "service_id",
//     "to"    => "id",
//     "relation" => [],
//     "cascade_delete" => false,
//   ],
//   [
//     "name"  => "service_image",
//     "model" => $this->ServiceImageModel,
//     "type"  => "many",
//     "from"  => "service_id",
//     "to"    => "id",
//     "relation" => [],
//     "cascade_delete" => false,
//   ],
// ];

// $this->params = [
//   "list" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "create" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "update" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "detail" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ]
// ];

// $this->file = [
//   "dir_image" => null
// ];

/* End of file Villa.php */

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_booking extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionBookingModel');
    $this->load->model('VillaModel');
    $this->load->model('VillaServiceModel');
    $this->load->model('TransactionBookingServiceModel');
    $this->load->model('TransactionVillaModel');
    $this->model = $this->TransactionBookingModel;

    $this->mapping = [
      "status" => [
        "0" => "guest entry",
        "1" => "wait confirmation",
        "2" => "confirmation",
        "3" => "on progress",
        "4" => "done",
        "9" => "reject",
      ]
    ]; 

    $this->relation = [
      [
        "name"  => "transaction_booking_service",
        "model" => $this->TransactionBookingServiceModel,
        "type"  => "many",
        "from"  => "transaction_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_villa",
        "model" => $this->TransactionVillaModel,
        "type"  => "single",
        "from"  => ["guest_email", "villa_code", "room_no"],
        "to"    => ["guest_email", "villa_code", "room_no"],
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "villa",
        "model" => $this->VillaModel,
        "type"  => "single",
        "from"  => ["code"],
        "to"    => ["villa_code"],
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "villa_name" => null,
        "villa_code" => null,
        "transaction_date" => null,
        "transaction_no" => null,
        "guest_email" => null,
        "guest_name" => null,
        "room_no" => null,
        "service_type" => null,
        "status" => null,
        "notes" => null,
        "transaction_villa" => null
      ],
      "detail" => [
        "transaction_date" => null,
        "transaction_no" => null,
        "guest_email" => null,
        "guest_name" => null,
        "villa_code" => null,
        "villa_name" => null,
        "room_no" => null,
        "status" => null,
        "notes" => null,
        "transaction_booking_service" => null,
        "transaction_villa" => null,
        "villa" => null,
      ]
    ];
	}
//========================================================================================
  public function _create($postData) {
    $code = $this->_generate_code("tb", "transaction_no");
    $postData["transaction_no"] = $code;
    $postData["transaction_date"] = date('Y-m-d H:i:s');
    $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
    $guest = $this->TransactionVillaModel->getOne(["id" => $postData["guest_id"]]);

    $postData["villa_code"] = $villa["code"];
    $postData["villa_name"] = $villa["name"];

    $postData["guest_name"] = $guest["guest_name"];
    $postData["guest_email"] = $guest["guest_email"];
    $postData["room_no"] = $guest["room_no"];

    if(!empty($postData["transaction_booking_service"])) {
      foreach ($postData["transaction_booking_service"] as $key => $value) {
        $service = $this->VillaServiceModel->getOne(["id" => $value["villa_service_id"]]);

        $postData["transaction_booking_service"][$key]["service_code"] = $service["service_code"];
        $postData["transaction_booking_service"][$key]["service_name"] = $service["name"];
        $postData["transaction_booking_service"][$key]["unit"] = $service["unit"];
        $postData["transaction_booking_service"][$key]["price"] = $service["price"];
        unset($postData["transaction_booking_service"][$key]["villa_service_id"]);
      }
    }

    return parent::_create($postData);
  }
//========================================================================================
  public function _update($postData) {
    if(empty($postData["id"])) {
      throw new Exception("Id not found");
    }
    $oldData = $this->model->getOne(["id" => $postData["id"]]);
    $villa = $this->VillaModel->getOne(["code" => $oldData["villa_code"]]);

    if(isset($postData["villa_code"])) {
      $villa = $this->VillaModel->getOne(["code" => $postData["villa_code"]]);
      $postData["villa_code"] = $villa["code"];
      $postData["villa_name"] = $villa["name"];
    }

    if(isset($postData["guest_id"])) {
      $guest = $this->TransactionVillaModel->getOne(["id" => $postData["guest_id"]]);
      $postData["guest_name"] = $guest["guest_name"];
      $postData["guest_email"] = $guest["guest_email"];
      $postData["room_no"] = $guest["room_no"];
    }
    
    if(!empty($postData["transaction_booking_service"])) {
      foreach ($postData["transaction_booking_service"] as $key => $value) {
        $service_code = $postData["transaction_booking_service"][$key]["service_code"] ?? '';
        if(!empty($service_code)) {
          $service = $this->VillaServiceModel->getOne(["parent_id" => $villa["id"], "service_code" => $service_code]);

          $postData["transaction_booking_service"][$key]["service_code"] = $service["service_code"];
          $postData["transaction_booking_service"][$key]["service_name"] = $service["name"];
          $postData["transaction_booking_service"][$key]["unit"] = $service["unit"];
          $postData["transaction_booking_service"][$key]["price"] = $service["price"];

        }
        
      }
    }

    return parent::_update($postData);
  }
//========================================================================================
  public function _list($postData, $option) {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);
    if(strtolower($employee["department"]) == 'customer_service'){
      $postData["villa_code"] = $employee["villa_code"];
    }

    $list = parent::_list($postData, $option);
    $list = array_map(function($item) {
      // $item["status_string"] = $this->mapping["status"][$item["status"]];
      $item["status_string"] = '';
			$item["status_paid"] = $item["status"] >= 3 ? 'paid' : 'unpaid';
      $item["guest_phone_number"] = $item["transaction_villa"]["guest_phone_number"] ?? "";
      $item["check_in"] = $item["transaction_villa"]["check_in"] ?? "";
      $item["check_out"] = $item["transaction_villa"]["check_out"] ?? "";
      $item["transaction_date"] = local_time($item["transaction_date"]);
      unset($item["transaction_villa"]);
      
      return $item;
    }, $list);

    return $list;
  }
//========================================================================================
  public function _detail($postData) {
    $detail = parent::_detail($postData);
    // $detail["status_string"] = $this->mapping["status"][$detail["status"]];
    $detail["status_string"] = '';
    $detail["status_paid"] = $detail["status"] > 3 ? 'paid' : 'unpaid';
    $detail["check_in"] = $detail["transaction_villa"]["check_in"] ?? '';
    $detail["check_out"] = $detail["transaction_villa"]["check_out"] ?? '';
		$detail["transaction_date"] = local_time($detail["transaction_date"]);
    unset($detail["transaction_villa"]);

    $detail["villa_id"] = $detail["villa"]["id"] ?? '';
    unset($detail["villa"]);
    
    return $detail;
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

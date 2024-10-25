<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_checkout_housekeeping extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    // $this->load->model('TransactionVillaModel');
    $this->load->model('VillaInventoryModel');
    $this->load->model('VillaModel');
    $this->load->model('UserInfoModel');
		$this->load->model('TransactionCheckoutModel');
		$this->load->model('TransactionCheckoutDetailModel');
		$this->load->model('TransactionCheckoutHousekeepingDetailModel');
		$this->load->model('TransactionCheckoutHousekeepingImageModel');
		
		$this->load->model('TransactionCheckoutHousekeepingModel');
    $this->model = $this->TransactionCheckoutHousekeepingModel;

		$this->map = [];
		$this->map["status"] = [
			"0" => "not yet",
			"1" => "on going",
			"2" => "done"
		];

    $this->relation = [
			[
        "name"  => "transaction_checkout_housekeeping_detail",
        "model" => $this->TransactionCheckoutHousekeepingDetailModel,
        "type"  => "many",
        "from"  => "housekeeping_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
			[
        "name"  => "transaction_checkout_housekeeping_image",
        "model" => $this->TransactionCheckoutHousekeepingImageModel,
        "type"  => "many",
        "from"  => "housekeeping_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
			"list" => [
        "transaction_id" => null,
				"inspection_date" => null,
				"room_name" => null,
				"receiver_employee_code" => null,
				"status" => null,
				"notes" => null,
        "transaction_checkout_housekeeping_detail" => null,
      ],
      "detail" => [
        "transaction_id" => null,
				"inspection_date" => null,
				"room_name" => null,
				"receiver_employee_code" => null,
				"status" => null,
				"notes" => null,
        "transaction_checkout_housekeeping_detail" => null,
				"transaction_checkout_housekeeping_image" => null,
      ]
    ];
	}

	protected function get_login_employee() {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);

    return $employee;
  }
//======================================================================================
	public function _detail($postData) {
		$detail = parent::_detail($postData);
		$checkout = $this->TransactionCheckoutModel->getOne(["transaction_no" => $detail["transaction_id"]]);
		$employee = $this->UserInfoModel->getOne(["employee_code" => $detail["receiver_employee_code"]]);
		$villa = $this->VillaModel->getOne(["code" => $checkout["villa_code"]]);

		$transaction_id = $detail["transaction_id"];
		$employee_code  = $detail["receiver_employee_code"];

		$detail["villa_code"]     = !empty($checkout["villa_code"]) ? $checkout["villa_code"] : "";
		$detail["villa_name"]     = !empty($checkout["villa_name"]) ? $checkout["villa_name"] : "";
		$detail["villa_geolocation"]     = !empty($villa["geolocation"]) ? $villa["geolocation"] : "";
		$detail["guest_name"]     = !empty($checkout["guest_name"]) ? $checkout["guest_name"] : "";
		$detail["check_in"]       = !empty($checkout["check_in"]) ? $checkout["check_in"] : "";
		$detail["check_out"]      = !empty($checkout["check_out"]) ? $checkout["check_out"] : "";
		$detail["employee_name"]  = !empty($employee["employee_name"]) ? $employee["employee_name"] : "";
		$detail["status_string"] = $this->map["status"][$detail["status"]];

		return $detail;
	}
	public function _list($postData, $option) {
		$list = parent::_list($postData, $option);
		if(empty($list)) {
			return [];
		}
		$transaction_no_list = array_column($list, "transaction_id");
		$employee_code_list = array_column($list, "receiver_employee_code");
		$checkout = $this->TransactionCheckoutModel->getAll(["transaction_no" => $transaction_no_list]);
		$checkout = array_column($checkout, null, "transaction_no");
		$employee = $this->UserInfoModel->getAll(["employee_code" => $employee_code_list]);
		$employee = array_column($employee, null, "employee_code");

		foreach ($list as $key => $value) {
			$transaction_id = $value["transaction_id"];
			$employee_code  = $value["receiver_employee_code"];

			if(empty($list[$key]["transaction_checkout_housekeeping_detail"])) {
				$list[$key]["damaged_item"] = 0;
			} else {
				$damaged_count = 0;
				foreach ($list[$key]["transaction_checkout_housekeeping_detail"] as $key2 => $value2) {
					if($value2['actual_qty'] < $value2["qty"]) {
						$damaged_count++;
					}
				}
				$list[$key]["damaged_item"] = $damaged_count;
			}

			$list[$key]["villa_code"]     = !empty($checkout[$transaction_id]["villa_code"]) ? $checkout[$transaction_id]["villa_code"] : "";
			$list[$key]["villa_name"]     = !empty($checkout[$transaction_id]["villa_name"]) ? $checkout[$transaction_id]["villa_name"] : "";
			$list[$key]["guest_name"]     = !empty($checkout[$transaction_id]["guest_name"]) ? $checkout[$transaction_id]["guest_name"] : "";
			$list[$key]["check_in"]       = !empty($checkout[$transaction_id]["check_in"]) ? $checkout[$transaction_id]["check_in"] : "";
			$list[$key]["check_out"]      = !empty($checkout[$transaction_id]["check_out"]) ? $checkout[$transaction_id]["check_out"] : "";
			$list[$key]["employee_name"]  = !empty($employee[$employee_code]["employee_name"]) ? $employee[$employee_code]["employee_name"] : "";
			$list[$key]["status_string"] = $this->map["status"][$value["status"]];
			
			unset($list[$key]["transaction_checkout_housekeeping_detail"]);
		}

		return $list;
	}
	public function _personal_list($postData, $option)
	{
		$login = $this->get_login_employee();
		// if(!empty($login["department"] AND strtolower($login["department"] = 'spv_housekeeping'))) {
		// 	$list = $this->_list($postData, $option);
		// } else {
		// }
		
		$postData["receiver_employee_code"] = $login["employee_code"];
		$list = $this->_list($postData, $option);

		return $list;
	}
	public function personal_list(){
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		$limit = $postData["limit"] ?? 0; unset($postData["limit"] );
		$offset = $postData["offset"] ?? 0; unset($postData["offset"] );
		$order = $postData["order"] ?? null; unset($postData["order"] );
		$order_by = $postData["order_by"] ?? null; unset($postData["order_by"] );
		
		$result = $this->FunctionWrapper(array($this, "_personal_list"), [
			"postData" => $postData,
			"option" => [
				"limit" => $limit,
				"offset" => $offset,
				"order" => $order,
				"order_by" => $order_by,
			]
		]);

		return $result;
	}
//======================================================================================
	public function _update($postData) {
		if(!empty($postData["transaction_checkout_housekeeping_detail"])) {
			foreach ($postData["transaction_checkout_housekeeping_detail"] as $key => $value) {
				unset($postData["transaction_checkout_housekeeping_detail"][$key]["last_qty"]);
			}
		}
		parent::_update($postData);

		if(!empty($postData["status"]) AND $postData["status"] == 2) {
			$housekeeping = $this->TransactionCheckoutHousekeepingModel->getOne(["id" => $postData["id"]]);
			$detail = $this->TransactionCheckoutHousekeepingDetailModel->getAll(["housekeeping_id" => $postData["id"]]);
			$old_checkout_detail = $this->TransactionCheckoutDetailModel->getAll(["transaction_id" => $housekeeping["transaction_id"], "room_name" => $housekeeping["room_name"]]);
			$old_checkout_detail_ids = array_column($old_checkout_detail, "id");

			if(!empty($old_checkout_detail_ids)) {
				$this->TransactionCheckoutDetailModel->delete(["id" => $old_checkout_detail_ids]);
			}

      //update checkout-detail
			$missing_item = [];
			$checkout_detail = [];
			foreach ($detail as $key => $value) {
				$missing_qty = $value["qty"] - $value["actual_qty"];
				if($missing_qty != 0) {
					$missing_item[$value["product_code"]] = [
						"current" => $value["actual_qty"],
						"missing" => $missing_qty
					];
					$checkout_detail[] = [
						"transaction_id" 	=> $housekeeping["transaction_id"],
						"room_name" 			=> $housekeeping["room_name"],
						"product_code" 		=> $value["product_code"],
						"product_name" 		=> $value["product_name"],
						"product_unit" 		=> $value["product_unit"],
						"total_qty" 			=> $missing_qty,
						"price" 					=> 0,
					];
				}
			}
			$this->TransactionCheckoutDetailModel->insert_batch($checkout_detail);

      //update villa-inventory
      $product_code = array_column($detail, "product_code");
      $transaction = $this->TransactionCheckoutModel->getOne(["transaction_no" => $housekeeping["transaction_id"]]);
      $villa_inventory = $this->VillaInventoryModel->getAll([
				"villa_code" => $transaction["villa_code"], 
				"room_name" => $housekeeping["room_name"], 
				"code" => $product_code,
				"status" => 1
			]);
			$villa_inventory_missing = $this->VillaInventoryModel->getAll([
				"villa_code" => $transaction["villa_code"], 
				"room_name" => $housekeeping["room_name"], 
				"code" => $product_code,
				"status" => 0
			]);
			$villa_inventory = array_column($villa_inventory, null, "code");
			$villa_inventory_missing = array_column($villa_inventory_missing, null, "code");
		
			$update_missing = [];
			$insert_missing = [];
      foreach ($missing_item as $key => $value) {
				$log_item = !empty($villa_inventory[$key]) ? $villa_inventory[$key] : [];
				$log_missing = !empty($villa_inventory_missing[$key]) ? $villa_inventory_missing[$key] : [];
				
				if(!empty($log_item)) {
					$log_item["qty"] = $value["current"];
					$update_missing[] = $log_item;
				} else {
					$insert_missing[] = [
						"villa_code" 	=> $transaction["villa_code"],
						"villa_name" 	=> !empty($log_missing["villa_name"]) ? $log_missing["villa_name"] : "",
						"room_name" 	=> $housekeeping["room_name"],
						"category" 		=> !empty($log_missing["category"]) ? $log_missing["category"] : "",
						"subcategory" => !empty($log_missing["subcategory"]) ? $log_missing["subcategory"] : "",
						"code" 				=> $key,
						"name" 				=> !empty($log_missing["name"]) ? $log_missing["name"] : "",
						"unit" 				=> !empty($log_missing["unit"]) ? $log_missing["unit"] : "",
						"qty" 				=> $value["current"],
						"status" => "1",
					];
				}

				if(!empty($log_missing)) {
					$log_missing["qty"] = $log_missing["qty"] + $value["missing"];
					$update_missing[] = $log_missing;
				} else {
					$insert_missing[] = [
						"villa_code" 	=> $transaction["villa_code"],
						"villa_name" 	=> !empty($log_item["villa_name"]) ? $log_item["villa_name"] : "",
						"room_name" 	=> $housekeeping["room_name"],
						"category" 		=> !empty($log_item["category"]) ? $log_item["category"] : "",
						"subcategory" => !empty($log_item["subcategory"]) ? $log_item["subcategory"] : "",
						"code" 				=> $key,
						"name" 				=> !empty($log_item["name"]) ? $log_item["name"] : "",
						"unit" 				=> !empty($log_item["unit"]) ? $log_item["unit"] : "",
						"qty" 				=> $value["missing"],
						"status" => "0",
					];
				}
			}

			if(!empty($insert_missing)) {
				$this->VillaInventoryModel->insert_batch($insert_missing);
			}
			if(!empty($update_missing)) {
				$this->VillaInventoryModel->update_batch($update_missing);
			}

			$missing_report = $this->TransactionCheckoutDetailModel->getAll(["transaction_id" => $housekeeping["transaction_id"]]);
			$missing_report = array_multicolumn($missing_report, ["room_name", "product_code", "product_name", "product_unit", "total_qty"]);

			return [
				"data" => $missing_report
			];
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

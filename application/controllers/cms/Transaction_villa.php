<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_villa extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

		$this->load->model('TransactionCheckoutModel');
		$this->load->model('TransactionCheckoutHousekeepingModel');
		$this->load->model('TransactionCheckoutHousekeepingDetailModel');
    $this->load->model('TransactionVillaModel');
    $this->load->model('VillaInventoryModel');
		
    $this->model = $this->TransactionVillaModel;

    $this->relation = [

    ];

    $this->file = [

    ];

    $this->params = [
      
    ];
	}

	public function _checkout($postData) {
		if(empty($postData["transaction_no"])) {
			throw new Exception("transaction not found");
		}

		$transaction = $this->TransactionVillaModel->getOne(["id" => $postData["transaction_no"]]);
		if(empty($transaction)) {
			throw new Exception("transaction not found");
		}

		$inventory = $this->VillaInventoryModel->getAll(["villa_code" => $transaction["villa_code"]]);
		$inventory = array_compact($inventory, "room_name");

		//create checkout
		$data = [
			"transaction_no" 		=> $transaction["id"],
			"transaction_date" 	=> $transaction["transaction_date"],
			"villa_code" 				=> $transaction["villa_code"],
			"villa_name" 				=> $transaction["villa_name"],
			"guest_email" 			=> $transaction["guest_email"],
			"guest_name" 				=> $transaction["guest_name"],
			"check_in" 					=> $transaction["check_in"],
			"check_out" 				=> date("Y-m-d H:i:s"),
			"cost" 							=> 0,
			"deposit" 					=> 0,
			"status" 						=> 0, //0: draft, 1: assigned, 2: on checking (mobile), 3: submited, 4: done, 9: cancel
			"notes" 						=> !empty($postData["notes"]) ? $postData["notes"] : "",
		];
		$result = $this->TransactionCheckoutModel->insert($data);

		//create housekeeping
		if(!empty($inventory)) {
			foreach ($inventory as $room => $item_list) {
				$housekeeping = [
					"transaction_id" => $transaction["id"],
					"inspection_date" => date("Y-m-d"),
					"room_name" => $room,
					"receiver_employee_code" => 0,
					"status" => 0,
					"notes" => '',
				];
				$housekeeping_id = $this->TransactionCheckoutHousekeepingModel->insert($housekeeping);
	
				foreach ($item_list as $key => $item) {
					$housekeeping_detail = [
						"transaction_id" 	=> $transaction["id"],
						"housekeeping_id" => $housekeeping_id,
						"product_code"	 	=> $item["code"],
						"product_name" 		=> $item["name"],
						"product_unit" 		=> $item["unit"],
						"qty" 						=> $item["qty"],
						"is_available" 		=> $item["status"],
						"actual_qty" 			=> $item["qty"],
					];
					$detail = $this->TransactionCheckoutHousekeepingDetailModel->insert($housekeeping_detail);
				}
			}
		}

		return [
			"data" => $result,
			"additional" => [
				"message" => "Checkout is successful"
			]
		];
	}
	public function checkout() {
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
    $result = $this->FunctionWrapper(array($this, "_checkout"), [
      "postData" => $postData,
    ]);

    return $result;
	}

  public function _list($postData, $option) {
    $list = parent::_list($postData, $option);
    $transaction_ids = array_column($list, "id");

    $checkout = $this->TransactionCheckoutModel->getAll(["transaction_no" => $transaction_ids]);
    $checkout = array_column($checkout, null, "transaction_no");

    foreach ($list as $key => &$value) {
      $status = '';
      if(!empty($checkout[$value["id"]])) {
        $status = '2';
      } else if (!empty($value)){
        $current_date = date("Y-m-d H:i:s");
        if($value["is_void"]) {
          $status = '9';
        } else if($current_date < $value["check_in"]) {
          $status = '0';
        } else if($current_date > $value["check_out"]) {
          $status = '2';
        } else {
          $status = '1';
        }
      }
      $value["status"] = $status;
    }

    return $list;
  }

  public function _detail($postData) {
    $detail = parent::_detail($postData);
    $checkout = $this->TransactionCheckoutModel->getOne(["transaction_no" => $postData["id"]]);

    $status = '';
    if(!empty($checkout)) {
      $status = '2';
    } else if (!empty($detail)){
      $current_date = date("Y-m-d H:i:s");
      if($detail["is_void"]) {
        $status = '9';
      } else if($current_date < $detail["check_in"]) {
        $status = '0';
      } else if($current_date > $detail["check_out"]) {
        $status = '2';
      } else {
        $status = '1';
      }
    }

    $detail["status"] = $status;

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

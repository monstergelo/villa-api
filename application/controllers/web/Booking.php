<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionBookingModel');
    $this->load->model('TransactionBookingServiceModel');
    $this->load->model('TransactionVillaModel');
    $this->load->model('VillaModel');
    $this->load->model('VillaServiceModel');
    $this->load->model('ApiUserAuthentication');
    $this->load->model('ApiToken');
    $this->model = $this->TransactionBookingModel;
    $this->app_name = "web";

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
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "transaction_date" => null,
        "transaction_no" => null,
        "guest_email" => null,
        "guest_name" => null,
        "villa_code" => null,
        "villa_name" => null,
        "room_no" => null,
        "service_type" => null,
        "status" => null,
        "notes" => null,
        "transaction_booking_service" => null,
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
      ]
    ];
	}
//=========================================================================================================
  public function _login_hint($room_no, $villa_code) {
    $room = $this->ApiUserAuthentication->selectInfoFromMd5($room_no, $villa_code);
    
    if(empty($room)) {
      throw new Exception("tidak ada tamu yang sedang menginap");
    }

    $maskedPass = substr_replace(
      $room->guest_email, 
      str_repeat("*", strlen($room->guest_email) - 4 - 4), 
      4, -3
    );
    
    return [
      "data" => $maskedPass,
      "additional" => [
        "room_no" => $room->room_no,
        "villa_name" => $room->villa_name,
        "villa_code" => $room->villa_code,
      ]
    ];
  }

  public function login_hint() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $room_no = $postData["room_no"];
    $villa_code = $postData["villa_code"];

    $this->FunctionWrapper(array($this, "_login_hint"), [
      "room_no" => $room_no,
      "villa_code" => $villa_code
    ]);
  }
//=========================================================================================================
  public function _login($postData) {
    $email = $postData["email"];
    $room_no = $postData["room_no"];
    $villa_code = $postData["villa_code"];

    $guest = $this->ApiUserAuthentication->authenticateGuest($email, $room_no, $villa_code); 
    if(empty($guest)) {
      throw new Exception("email salah");
    }

    $token = openssl_random_pseudo_bytes(16);
    $token = bin2hex($token);
    $username = $guest->guest_name."/".$guest->room_no;
    $role = 'GUEST';

    $data = array(
      'apps_name' => 'web',
      'user_type' => $role,
      'username' => $guest->id,
      'token' => $token,
      'date_expired' => date('Y-m-d H:i:s', strtotime('+1 month')),
      'pic' => $username
    );
    $result = $this->ApiToken->insert_command($data);

    return [
      "data" => $token,
      "additional" => [
        'user_type' => $role,
        'username' => $username,
      ]
    ];
  }

  public function login() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    $this->FunctionWrapper(array($this, "_login"), [
      "postData" => $postData
    ]);
  }

//=========================================================================================================
  public function _add_to_cart($postData) {
    //guest ambil dari token
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $acl = $this->ApiToken->authenticate($token, "web"); 
    $guest = $this->TransactionVillaModel->getOne(["id" => $acl->username]);
    $cart = $this->_get_cart();

    if(!empty($cart["transaction_booking_service"])) {
      foreach ($cart["transaction_booking_service"] as $key1 => $db_value) {
        foreach ($postData["transaction_booking_service"] as $key2 => $post_value) {
          if(
						$post_value["service_code"] == $db_value["service_code"] 
						AND strtotime($post_value["service_date"]) == strtotime($db_value["service_date"])
						AND empty($post_value["id"])
					) {
            $postData["transaction_booking_service"][$key2]["id"] = $db_value["id"];
            $postData["transaction_booking_service"][$key2]["qty"] = $db_value["qty"] + $post_value["qty"];
          }
        }
      }
    }

    $dbdata = [
      "guest_email" => $guest["guest_email"],
      "guest_name" => $guest["guest_name"],
      "villa_code" => $guest["villa_code"],
      "villa_name" => $guest["villa_name"],
      "room_no" => $guest["room_no"],
      "status" => 0,
      "notes" => "",
      "transaction_booking_service" => array_map(function($val) use($guest) {
        $villa = $this->VillaModel->getOne(["code" => $guest["villa_code"]]);
        $service = $this->VillaServiceModel->getOne(["parent_id" => $villa["id"], "group_service_code" => $val["service_code"]]);
				return [
          "id" => $val["id"] ?? null,
          "service_code" => $val["service_code"],
          "service_name" => $val["service_name"],
          "service_date" => $val["service_date"],
          "qty" => $val["qty"],
					"price" => $service["price"] ?? 0,
					"unit" => $service["unit"] ?? "",
          "instruction" => $val["instruction"]
        ];
      }, $postData["transaction_booking_service"])
    ];
		$deleteData = array_filter($dbdata["transaction_booking_service"], function($item) {
			return !empty($item["id"]) AND $item["qty"] <= 0;
		});
		$dbdata["transaction_booking_service"] = array_filter($dbdata["transaction_booking_service"], function($item) {
			return $item["qty"] >= 0;
		});

    $result;
    if(!empty($cart)) {
      $result = parent::_update(["id" => $cart["id"]] + $dbdata);
    } else {
      $code = $this->_generate_code("tb", "transaction_no");
      $additionalData = [
        "transaction_date" => date('Y-m-d H:i:s'),
        "transaction_no" => $code
      ];
      $result = parent::_create($additionalData + $dbdata);
    }
    
		if(!empty($deleteData)) {
			foreach ($deleteData as $key => $value) {
				$this->_remove_from_cart($value);
			}
		}

    return $result;
  }

  public function add_to_cart() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    $this->FunctionWrapper(array($this, "_add_to_cart"), [
      "postData" => $postData,
    ]);
  }
//=========================================================================================================
  public function _remove_from_cart($postData) {
    $result = $this->TransactionBookingServiceModel->delete(["id" => $postData["id"]]);
    
    return [
      "data" => $result,
      "additional" => [

      ]
    ];
  }

  public function remove_from_cart() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    $this->FunctionWrapper(array($this, "_remove_from_cart"), [
      "postData" => $postData
    ]);
  }
//=========================================================================================================
  public function _get_cart() {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);

    //guest ambil dari token
    $acl = $this->ApiToken->authenticate($token, "web");
    $guest = $this->TransactionVillaModel->getOne(["id" => $acl->username]); 

    $cart = parent::_detail([
      "guest_email" => $guest["guest_email"],
      "villa_code" => $guest["villa_code"],
      "room_no" => $guest["room_no"],
      "status" => 0,
      "transaction_date > " => $guest["check_in"],
      "transaction_date < " => $guest["check_out"],
    ]); 

    if(empty($cart)) {
      return null;
    }

    foreach ($cart["transaction_booking_service"] as $index => $value) {
      $villa = $this->VillaModel->getOne(["code" => $cart["villa_code"]]);
      $villa_service = $this->VillaServiceModel->getOne([
        "service_code" => $value["service_code"],
        "parent_id" => $villa["id"]
      ]);

      $cart["transaction_booking_service"][$index]["villa_service"] = $villa_service;
    }

		$cart["status_paid"] = $cart["status"] >= 3 ? 'paid' : 'unpaid';
		$cart["transaction_date"] = local_time($cart["transaction_date"]);
    
    return $cart;
  }

  public function get_cart() {
    $this->FunctionWrapper(array($this, "_get_cart"), []);
  }
//=========================================================================================================
  public function _submit($postData) {
    $result = parent::_update([
      "id" => $postData["id"],
      "status" => 1
    ]);
    
    return $result;
  }

  public function submit() {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);

    //guest ambil dari token
    $acl = $this->ApiToken->authenticate($token, "web");
    $guest = $this->TransactionVillaModel->getOne(["id" => $acl->username]); 

    $cart = parent::_detail([
      "guest_email" => $guest["guest_email"],
      "villa_code" => $guest["villa_code"],
      "room_no" => $guest["room_no"],
      "status" => 0,
      "transaction_date > " => $guest["check_in"],
      "transaction_date < " => $guest["check_out"],
    ]); 

    $this->FunctionWrapper(array($this, "_submit"), [
      "postData" => ["id" => $cart["id"]]
    ]);
  }
//=========================================================================================================
  public function _list($postData, $option = []) {
    $list = parent::_list($postData, $option);

    foreach ($list as $i => $booking) {
			$total = 0;
      foreach ($booking["transaction_booking_service"] as $j => $value) {
        $villa = $this->VillaModel->getOne(["code" => $booking["villa_code"]]);
        $villa_service = $this->VillaServiceModel->getOne([
          "service_code" => $value["service_code"],
          "parent_id" => $villa["id"]
        ]);
  
        $list[$i]["transaction_booking_service"][$j]["villa_service"] = $villa_service;
				$total += $list[$i]["transaction_booking_service"][$j]["price"] * $list[$i]["transaction_booking_service"][$j]["qty"];
      }
			$list[$i]["estimated_total_price"] = $total;
			$list[$i]["status_paid"] = $list[$i]["status"] >= 3 ? 'paid' : 'unpaid';
			$list[$i]["transaction_date"] = local_time($list[$i]["transaction_date"]);
    }
    return $list;
  }

  public function list() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $limit = $postData["limit"] ?? 0; unset($postData["limit"] );
    $offset = $postData["offset"] ?? 0; unset($postData["offset"] );
    $order = $postData["order"] ?? null; unset($postData["order"] );
    $order_by = $postData["order_by"] ?? null; unset($postData["order_by"] );

    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);

    //guest ambil dari token
    $acl = $this->ApiToken->authenticate($token, "web");
    $guest = $this->TransactionVillaModel->getOne(["id" => $acl->username]); 
    $filter = [
      "guest_email" => $guest["guest_email"],
      "villa_code" => $guest["villa_code"],
      // "transaction_date > " => $guest["check_in"],
      // "transaction_date < " => $guest["check_out"],
    ];

    $this->FunctionWrapper(array($this, "_list"), [
      "postData" => $filter,
      "option" => [
        "limit" => $limit,
        "offset" => $offset,
        "order" => $order,
        "order_by" => $order_by,
      ]
    ]);
  }
//=========================================================================================================
  public function _detail($postData) {
    $booking = parent::_detail($postData);

    foreach ($booking["transaction_booking_service"] as $j => $value) {
      $villa = $this->VillaModel->getOne(["code" => $booking["villa_code"]]);
      $villa_service = $this->VillaServiceModel->getOne([
        "service_code" => $value["service_code"],
        "parent_id" => $villa["id"]
      ]);

      $booking["transaction_booking_service"][$j]["villa_service"] = $villa_service;
    }

    return $booking;
  }
//=========================================================================================================
  public function create(){
    return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
      "status" => 0,
      "message" => "USER NOT AUTHORIZED"
    )));
  }

  public function update(){
    return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
      "status" => 0,
      "message" => "USER NOT AUTHORIZED"
    )));
  }

  public function delete(){
    return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
      "status" => 0,
      "message" => "USER NOT AUTHORIZED"
    )));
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

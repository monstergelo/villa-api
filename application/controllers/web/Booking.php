<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('TransactionBookingModel');
    $this->load->model('TransactionBookingServiceModel');
    $this->load->model('TransactionVillaModel');
    $this->load->model('ServiceModel');
    $this->load->model('ApiUserAuthentication');
    $this->load->model('ApiToken');
    $this->model = $this->TransactionBookingModel;

    $this->relation = [
      [
        "name"  => "transaction_booking_service",
        "model" => $this->TransactionBookingServiceModel,
        "type"  => "many",
        "from"  => "transaction_id",
        "to"    => "id",
        "relation" => [
          [
            "name"  => "service",
            "model" => $this->ServiceModel,
            "type"  => "single",
            "from"  => "code",
            "to"    => "service_code",
            "cascade_delete" => false,
          ],
        ],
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
        "room_no" => null,
        "service_type" => null,
        "status" => null,
        "notes" => null,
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
  public function _login_hint($roomNo) {
    $room = $this->ApiUserAuthentication->selectInfoFromMd5($roomNo);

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
      ]
    ];
  }

  public function login_hint() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $roomNo = $postData["roomNo"];

    $this->FunctionWrapper(array($this, "_login_hint"), [
      "roomNo" => $roomNo
    ]);
  }
//=========================================================================================================
  public function _login($postData) {
    $email = $postData["email"];
    $roomNo = $postData["roomNo"];

    $guest = $this->ApiUserAuthentication->authenticateGuest($email, $roomNo); 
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
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);

    //add ambil dari token
    $acl = $this->ApiToken->authenticate($token, "web");
    $guest = $this->TransactionVillaModel->getOne(["id" => $acl->username]);

    $update = $this->TransactionBookingModel->create();
    dd($guest);
    
    return [
      "data" => $result,
      "additional" => [

      ]
    ];
  }

  public function add_to_cart() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    $this->FunctionWrapper(array($this, "_add_to_cart"), [
      "postData" => $postData
    ]);
  }
//=========================================================================================================
  public function _edit_cart($postData) {
    //add Code
    
    return [
      "data" => $result,
      "additional" => [

      ]
    ];
  }

  public function edit_cart() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    $this->FunctionWrapper(array($this, "_edit_cart"), [
      "postData" => $postData
    ]);
  }
//=========================================================================================================
  public function _submit($postData) {
    //add Code
    
    return [
      "data" => $result,
      "additional" => [

      ]
    ];
  }

  public function submit() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    $this->FunctionWrapper(array($this, "_submit"), [
      "postData" => $postData
    ]);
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

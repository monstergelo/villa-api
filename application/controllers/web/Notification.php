<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'third_party/google-api-php-client/vendor/autoload.php';

class Notification extends MY_Controller {
	public function __construct()
	{
		parent::__construct();
    $this->load->model('NotificationMessageModel');
    $this->load->model('ApiToken');
    
    // $this->load->model('NotificationTokenModel');
    // $this->load->model('UserInfoModel');
    // $this->load->model('TransactionVillaModel');

    $this->model = $this->NotificationMessageModel;

    $this->relation = [

    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
				"user_id" => null,
				"user_type" => null,
				"type" => null,
				"title" => null,
				"body" => null,
				"data" => null,
				"status" => null,
				"date_inserted" => null,
				"date_last_updated" => null
			]
    ];
	}
//=========================================================================================
  public function _personal_list($postData) {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);

    $list = parent::_list([
      "user_id" => $employee["employee_id"],
    ], [
			"order" => "DESC",
			"order_by" => "date_inserted"
		]);

    $list = array_map(function($item) {
      $item["data"] = json_decode($item["data"]);

      return $item;
    }, $list);

    return $list;
  }

  public function personal_list() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_personal_list"), [
      "postData" => $postData
    ]);

    return $result;
  }

//=========================================================================================
  public function _read_all() {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);

    $query = $this->model->read_all($employee["employee_id"]);
    return $query;
  }

  public function read_all() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_read_all"), [
      "postData" => []
    ]);

    return $result;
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

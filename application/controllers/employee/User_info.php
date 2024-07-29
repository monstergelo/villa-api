<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_info extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('UserInfoModel');
    $this->load->model('AclModel');
    $this->model = $this->UserInfoModel;

    $this->relation = [
      [
        "name"  => "acl",
        "model" => $this->AclModel,
        "type"  => "single",
        "from"  => "id",
        "to"    => "acl_id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "acl" => null,
        "company_code" => null,
        "username" => null,
        "employee_code" => null,
        "employee_name" => null,
        "email" => null,
        "status" => null,
        "date_inserted" => null,
      ]
    ];

    $this->restricted_role = [
      "housekeeping" => ["housekeeping"],
      "engineering" => ["engineering"],
      "spv_housekeeping" => ["housekeeping", "SPV_Housekeeping"],
      "spv_engineering" => ["engineering", "SPV_Engineering"],
      "spv housekeeping" => ["housekeeping", "SPV_Housekeeping"],
      "spv engineering" => ["engineering", "SPV_Engineering"],
    ];
	} 
//============================================================================
  protected function get_login_employee() {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);

    return $employee;
  }

  public function _list($postData, $option) {
    $employee = $this->get_login_employee();
    $department = coalesce($this->restricted_role[strtolower($employee["department"])], ["housekeeping", "SPV_Housekeeping", "engineering", "SPV_Engineering"]);

    // $list = parent::_list($postData, $option);
    $list = $this->model->department_get($department); 
    return $list;
  } 
//============================================================================
  protected function _change_password($postData) {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);

    $update = parent::_update(["id" => $employee["employee_id"], "password" => $postData["password"]]);

    return $update;
  }

  public function change_password() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    if(isset($postData["password"])) {
      $postData["password"] = md5($postData["password"]);
    }

    $result = $this->FunctionWrapper(array($this, "_change_password"), [
      "postData" => $postData
    ]);

    return $result;
  } 
//============================================================================
  public function create(){
    return;
  }

  public function update(){
    return;
  }

  public function delete(){
    return;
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

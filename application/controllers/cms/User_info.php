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
        "username" => null,
        "employee_code" => null,
        "employee_name" => null,
        "profile_picture" => null,
        "email" => null,
        "status" => null,
        "date_inserted" => null,
      ],
      "detail" => [
        "acl" => null,
        "username" => null,
        "employee_code" => null,
        "employee_name" => null,
				"profile_picture" => null,
        "email" => null,
        "status" => null,
        "date_inserted" => null,
      ],
    ];
	}

  public function create(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $postData["password"] = md5($postData["password"]);

		//upload and fill route to postData
    $upload = [];
    foreach ($_FILES as $filename => $value) {
      $uploaded = $this->uploadimage($this->model->tablename , $filename);
      if(!isset($uploaded["err"]["file_name"])) {
        return $this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
          "status" => 0,
          "message" => "upload failed"
        )));
      }

      $postData[$filename] = "upload/".$this->model->tablename."/".$uploaded["err"]["file_name"];
    }
    
    $result = $this->FunctionWrapper(array($this, "_create"), [
      "postData" => $postData
    ]);

    return $result;
  }

  public function update(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    if(isset($postData["password"])) {
      $postData["password"] = md5($postData["password"]);
    }

    //upload and fill route to postData
    $upload = [];
    foreach ($_FILES as $filename => $value) {
      $uploaded = $this->uploadimage($this->model->tablename , $filename);
      if(!isset($uploaded["err"]["file_name"])) {
        return $this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
          "status" => 0,
          "message" => "upload failed"
        )));
      }

      $postData[$filename] = "upload/".$this->model->tablename."/".$uploaded["err"]["file_name"];
    }

    $result = $this->FunctionWrapper(array($this, "_update"), [
      "postData" => $postData
    ]);

    return $result;
  }

  public function current_login(){
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);
    $employee = $this->ApiToken->get_employee_info($token);
    $employee['dir_image'] = "https://randomuser.me/api/portraits/men/4.jpg";

    return $this->output
    ->set_status_header(200)
    ->set_content_type('application/json')
    ->set_output(json_encode($employee,JSON_UNESCAPED_SLASHES));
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

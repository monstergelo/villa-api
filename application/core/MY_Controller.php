<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
  protected $name;
  protected $model;
  protected $params;

  public function __construct() {
    parent::__construct(); 
    $this->load->database();
    $this->load->helper('function_helper');
    // $this->load->model('ApiToken');
    // $this->load->model('ApiUserAuthentication');
    // $this->load->model('UserDetail');
  }

  protected function authorize($apps_name = "") {
    return true;
    // try {
    //   $this->load->helper('mysql_helper');

    //   $bearer = $this->input->get_request_header('Authorization');
    //   $token  = str_replace('Bearer ', '', $bearer);

    //   $user = $this->ApiToken->authenticate($token, $apps_name);
    //   return $user;
    //   if (!empty($user)) {
    //     return true;
    //   } else {
    //     $this->output->set_status_header(401)->set_content_type('application/json')->set_output(json_encode(array(
    //       "status" => 0,
    //       "message" => "SESSION TELAH SELESAI, MOHON RELOGIN KEMBALI"
    //     )));

    //     return false;
    //   }
    // } catch (Exception $e) {
    //   log_message('error', $e->getMessage());
    //   $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
    //     "status" => 0,
    //     "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
    //   )));

    //   return false;
    // }
  }

  protected function checkPrivilege($category, $action) {
    return true; //add acl-detail to database first

    // try {
    //   $bearer = $this->input->get_request_header('Authorization');
    //   $token  = str_replace('Bearer ', '', $bearer);
    //   $tokenData = $this->ApiToken->authenticate($token, '');

    //   $actionMap = [
    //     'READ'    => 1,
    //     'WRITE'   => 2,
    //     'UPDATE'  => 3,
    //     'DELETE'  => 4,
    //     'PRINT'   => 5,
    //   ];
    //   $privilege = $this->UserDetail->checkPrivilege($tokenData->username, $category, $actionMap[$action]);
    //   return !empty($privilege);
    // } catch (Exception $e) {
    //   log_message('error', $e->getMessage());
    //   $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
    //     "status" => 0,
    //     "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
    //   )));

    //   return false;
    // }
  }

  protected function FunctionWrapper($callback, $props) {
    if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "WRITE")) {
          $result = call_user_func($callback, $props["postData"]);

          $res = [
            'status' => 1,
            'data' => $result,
          ];
      
          return $this->output
            ->set_status_header(202)
            ->set_content_type('application/json')
            ->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
        }
      } catch (Exception $e) {
				log_message('error', $e->getMessage());
				return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
					"status" => 0,
					"message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		} else {
			return $this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
				"status" => 0,
				"message" => "URL NOT FOUND"
			)));
		}
  }
  //=============================================================================
	public function _create($postData)
	{
    $model_field = array_to_associative($this->model->field);
    $data = getData($postData, $this->params["create"] ?? $model_field);
    $insertId = $this->model->insert($data);

    return $insertId;
	}
  public function create(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_create"), [
      "postData" => $postData
    ]);

    return $result;
  }
	//=============================================================================
	public function _list($postData)
	{
    $model_field = array_to_associative($this->model->field);
    $filter = $postData ?? [];
    $filter = filter_null($filter);
    $list = $this->model->getAll($filter);

    $data = [];
    if (!empty($list)) {
      foreach ($list as $value) {
        $data[] = getData($value, $this->params["list"] ?? $model_field);
      }
    }

    return $data;
	}
  public function list(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_list"), [
      "postData" => $postData
    ]);

    return $result;
  }
	//=============================================================================
	public function _detail($postData)
	{
    $model_field = array_to_associative($this->model->field);
    $filter = $postData ?? [];
    $filter = filter_null($filter);
    $data = $this->model->getOne($filter);

    return $data;
	}
  public function detail(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_detail"), [
      "postData" => $postData
    ]);

    return $result;
  }
	//=============================================================================
	public function _update($postData)
	{
    $model_field = array_to_associative($this->model->field);
    $data = getData($postData, $model_field);
    $data = filter_null($data);
    $transactionId = $this->model->update($data, $data["id"]);

    return $transactionId;
	}
  public function update(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_update"), [
      "postData" => $postData
    ]);

    return $result;
  }
	//=============================================================================
	public function _delete($postData)
	{
    $data = $postData;
    $transactionId = $this->model->delete($data["id"]);

    return $transactionId;
	}
  public function delete(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_delete"), [
      "postData" => $postData
    ]);

    return $result;
  }
}

/* End of file MY_Controller.php */

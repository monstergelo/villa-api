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
    $this->load->model('ApiToken');
    $this->load->model('ApiUserAuthentication');
    $this->load->model('UserLogModel');

    $this->log_methods = [
      "create",
      "create_empty",
      "update",
      "delete"
    ];
  }

  protected function authorize($apps_name = '') {

    // return true;
    try {
      $this->load->helper('mysql_helper');

      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);

      $user = $this->ApiToken->authenticate($token, $apps_name);


      if (!empty($user)) {
        return true;
      } else {
        return false;
      }
    } catch (Exception $e) {
      log_message('error', $e->getMessage());
      $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
        "status" => 0,
        "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
      )));

      return false;
    }
  }

  protected function authorizeMerchant($apps_name) {
    try {
        $this->load->helper('mysql_helper');
        $this->load->model('ApiToken');

        $bearer = $this->input->get_request_header('Authorization');
        $token  = str_replace('Bearer ', '', $bearer);

        $resultAPIToken = $this->ApiToken->authenticate($token, $apps_name );
        if (!empty($resultAPIToken)) {
          return $resultAPIToken;
          
        }else{
          $this->output->set_status_header(401)->set_content_type('application/json')->set_output(json_encode(array(
            "status" => 0,
            "message" => "SESSION FINISH, PLEASE RELOGIN"
          )));

          return false;
        }
          }
          catch (Exception $e) {
              log_message('error', $e->getMessage());
              $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
                "status" => 0,
                "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
              )));

              return false;
          }
    }
//-----------------------------------------------------------------------
  protected function get_username() {
    try {
      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);

      $this->load->model('ApiToken');
      $resultAPIToken = $this->ApiToken->authenticate($token);
      $username = '';
      if (!empty($resultAPIToken)) {
        $username = $resultAPIToken->username;
      }

      return $username;
    } catch (Exception $e) {
      log_message('error', $e->getMessage());
      $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
        "status" => 0,
        "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
      )));

      return "";
    }
  }
//-----------------------------------------------------------------------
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
//-----------------------------------------------------------------------
  function uploadimage($dir , $upload) {
    if(!is_dir("./upload")) {
      mkdir("./upload", 0777, true);
    }

    if(!is_dir("./upload/$dir")) {
      mkdir("./upload/$dir", 0777, true);
    }
    $image_path = realpath('./upload/'.$dir);
    

    $config['upload_path']          = $image_path;
    $config['allowed_types']        = 'jpg|jpeg|png|mp4|avi|csv|svg';
    
    $config['encrypt_name'] 		= TRUE;
    $config['max_size']             = 100000; // 100MB
    $config['max_width']            = 4480;
    $config['max_height']           = 4480;
    $config['overwrite']            = TRUE;

    $this->load->library('upload', $config);

    if ($this->upload->do_upload($upload)) {
      $data = $this->upload->data();
      return [
        'status' => 1,
        'err' => $data,
      ];
    }else {
      return [
        'status' => 0,
        'err' => $this->upload->display_errors(),
      ];
    }
  }
//-----------------------------------------------------------------------
  public function _generate_code($head, $codeColumn) {
    $query = $this->model->getLatest("$codeColumn desc");

    $string = isset($query[$codeColumn]) ? $query[$codeColumn] : null;
    $pattern = "/w*(\d{2})(\d{2})(\d{4})/";
    preg_match($pattern, $string, $matches);

    $current_year  = (int)substr(date("Y"), -2);
    $current_month = (int)date("m");

    $prev_year  = (!empty($matches) and isset($matches[1])) ? (int) $matches[1] : $current_year;
    $prev_month = (!empty($matches) and isset($matches[2])) ? (int) $matches[2] : $current_month;
    $prev_count = (!empty($matches) and isset($matches[3])) ? (int) $matches[3] : 0;

    $year = sprintf('%02s', $current_year); 
    $month = sprintf('%02s', $current_month); 
    $incrementCode = sprintf('%04s', $prev_count + 1);

    if($current_year > $prev_year or $current_month > $prev_month) {
      $incrementCode = '0000';
    } 

    $result = $head.$year.$month.$incrementCode;

    return $result;
  }
//-----------------------------------------------------------------------
  protected function FunctionWrapper($callback, $props) {
    $app_name = !empty($this->app_name) ? $this->app_name : ''; 

    if ($this->input->method() == 'post') {
			try {
				if ($this->authorize($app_name) and $this->checkPrivilege("booking", "WRITE")) {
          $log_data = $props["postData"]["log_data"] ?? [];
          unset($props["postData"]["log_data"]);

          $result = call_user_func_array($callback, $props);
          $res = [
            'status' => 1,
            'data' => isset($result["data"]) ? $result["data"] : $result,
          ];

          if(empty($result["additional"]["message"])) {
            $function_name = !empty($callback[1]) ? $callback[1] : ''; 
            $res["message"] = "$function_name is successful";
          }

          if(isset($result["additional"])) {
            foreach ($result["additional"] as $key => $value) {
              $res = $res + [$key => $value];
            }
          }
          
          //insert log
          if(in_array($callback[0]->router->method, $this->log_methods)) {
            $bearer = $this->input->get_request_header('Authorization');
            $token  = str_replace('Bearer ', '', $bearer);
            $user = $this->ApiToken->get_employee_info($token);
            $log = [
              "command_code"  => $log_data["command_code"]  ?? "",
              "user_ip"       => $log_data["user_ip"]       ?? get_client_ip(),
              "user_id"       => $log_data["user_id"]       ?? $user["employee_id"],
              "username"      => $log_data["username"]      ?? ($user["username"] ?? ""),
              "endpoint"      => $log_data["endpoint"]      ?? $callback[0]->router->uri->uri_string,
              "request_body"  => $log_data["request_body"]  ?? json_encode($props),
              "description"   => $log_data["description"]   ?? "",
              "ref_table"     => $log_data["ref_table"]     ?? "",
              "ref_id"        => $log_data["ref_id"]        ?? json_encode(isset($result["data"]) ? $result["data"] : $result),
            ];
            $logging = $this->UserLogModel->insert($log);
          }          
      
          return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
        } else {
          return $this->output->set_status_header(401)->set_content_type('application/json')->set_output(json_encode(array(
            "status" => 0,
            "message" => "SESSION TELAH SELESAI, MOHON RELOGIN KEMBALI"
          )));
        }
      } catch (MY_Exception $e) {
        $error_message = !empty($this->db->error()["message"]) ? $this->db->error()["message"] : $e->getMessage();
        $error_data = !empty($e->getData()) ? $e->getData() : [];
				log_message('error', $e->getMessage());
				return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
					"status" => 0,
					"message" => $error_message,
					"data" => $error_data,
          "errors" => $e->errors ?? ""
				)));
			} catch (Exception $e) {
        $error_message = !empty($this->db->error()["message"]) ? $this->db->error()["message"] : $e->getMessage();
				log_message('error', $e->getMessage());
				return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
					"status" => 0,
					"message" => $error_message,
          "errors" => $e->errors ?? ""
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
  public function _relation_create($relation, $postData, $entityData) 
  {
    if(!is_array($relation["from"])) {
      $relation["from"] = [$relation["from"]];
    }
    if(!is_array($relation["to"])) {
      $relation["to"] = [$relation["to"]];
    }

    $model_field = array_to_associative($relation["model"]->field);

    if($relation["type"] === "many") {
      $insert_data = [];
      $update_data = [];
      foreach ($postData as $key => $value) {
        $pushData = $value; //fill_array_keys($value, $this->params["create"][$relation["name"]] ?? $model_field);
        $pushData['pic'] = $this->get_username();
        if(isset($pushData["id"])) {
          $update_data[] = $pushData;
        } else {
          foreach ($relation["from"] as $index => $_) {
            $pushData[$relation["from"][$index]] = $entityData[$relation["to"][$index]]; 
          }
          $insert_data[] = $pushData;
        }
      }
      $insertId = !empty($insert_data) ? $relation["model"]->insert_batch($insert_data) : null;
      $updateId = !empty($update_data) ? $relation["model"]->update_batch($update_data) : null;
    } else {
      $data = fill_array_keys($postData, $this->params["create"][$relation["name"]] ?? $model_field, ["pic"]);
      $data['pic'] = $this->get_username();
      if(isset($data["id"])){
        $updateId = $relation["model"]->update($data);
      } else {
        foreach ($relation["from"] as $index => $_) {
          $data[$relation["from"][$index]] = $entityData[$relation["to"][$index]]; 
        }
        $insertId = $relation["model"]->insert($data);
      }
    }

    return $insertId ?? $updateId;
  }
	public function _create($postData)
	{
    $postData['pic'] = $this->get_username();
    $model_field = array_to_associative($this->model->field);

    // check required fields 
    $fields = $this->params["create"] ?? [];
    foreach ($fields as $key => $value) {
      if (!isset($postData[$key]) OR ($postData[$key] == '' AND $postData[$key] != '0')) {
        $errors[$key] = "Please Input $key!";
      }
    }
    
    if (!empty($errors)) {
      $e = new Exception('Validation error');
      $e->errors = $errors;
      throw $e;
    }

    // insert data
    $data = fill_array_keys($postData, $model_field, ["pic"]);
    $data = filter_array($data);
    $insertId = $this->model->insert($data);

    if(empty($insertId)) {
      throw new Exception("Insert failed");
    }

    // relation
    if(!empty($this->relation)) {
      foreach ($this->relation as $key => $relation) {
        if(!empty($postData[$relation["name"]])) {
          $this->_relation_create($relation, $postData[$relation["name"]], ["id" => $insertId] + $data);
        }
      }
    }

    return [
      "data" => $insertId,
      "additional" => [
        "message" => "Insert Successful"
      ]
    ];
	}
  public function create(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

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
  //=============================================================================
  public function _create_empty($postData)
	{
    $postData['pic'] = $this->get_username();
    $model_field = array_to_associative($this->model->field);

    // insert data
    $data = fill_array_keys($postData, $model_field, ["pic"]);
    $data = filter_array($data);
    $insertId = $this->model->insert($data);

    if(empty($insertId)) {
      throw new Exception("Insert failed");
    }

    return [
      "data" => $insertId,
      "additional" => [
        "message" => "Insert Successful"
      ]
    ];
	}
  public function create_empty(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    
    $result = $this->FunctionWrapper(array($this, "_create_empty"), [
      "postData" => $postData
    ]);

    return $result;
  }
	//=============================================================================
  public function _relation_list($relation, $entity) 
  {
    // Join On
    if(!is_array($relation["from"])) {
      $relation["from"] = [$relation["from"]];
    }
    if(!is_array($relation["to"])) {
      $relation["to"] = [$relation["to"]];
    }
    $relation_filter = [];
    foreach ($relation["from"] as $index => $value) {
      $relation_filter[$relation["from"][$index]] = $entity[$relation["to"][$index]];
    }

    $model_field = array_to_associative($relation["model"]->field);
    $list = null;
    if($relation["type"] === "many") {
      $list = $relation["model"]->getAll($relation_filter);
      
      $tempList = [];
      foreach ($list as $key => $value) {
        $tempList[] = fill_array_keys($value, $model_field, ["id"]);
      }
      $list = $tempList;
    } else {
      $list = $relation["model"]->getOne($relation_filter);
      $list = fill_array_keys($list, $model_field, ["id"]);
    }

    // check nested relation
    $safe_list = (!empty($list) AND array_keys($list)[0] === 0) ? $list : [$list];
    foreach ($safe_list as $index => $value) {
      if(!empty($relation["relation"]) AND !empty($value)) {
        foreach ($relation["relation"] as $key => $another_relation) {
          if($relation["type"] === "many") {
            $list[$index][$another_relation["name"]] = $this->_relation_list($another_relation, $value);
          } else {
            $list[$another_relation["name"]] = $this->_relation_list($another_relation, $value);
          }
        }
      }
    }

    return $list;
  }
	public function _list($postData, $option)
	{
    $model_field = array_to_associative($this->model->field);
    $filter = $postData ?? [];
    $filter = filter_null($filter);
    $list = $this->model->getAll($filter, $option);

    $data = [];

    foreach ($list as $value) {
      if(!empty($this->relation) AND !empty($value)) {
        foreach ($this->relation as $key => $relation) {
          $value[$relation["name"]] = $this->_relation_list($relation, $value);
        }
      }

      $pushData = fill_array_keys($value, $this->params["list"] ?? $model_field, ["id"]);
      $data[] = $pushData;
    }

    return $data;
	}
  public function list(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $limit = $postData["limit"] ?? 0; unset($postData["limit"] );
    $offset = $postData["offset"] ?? 0; unset($postData["offset"] );
    $order = $postData["order"] ?? null; unset($postData["order"] );
    $order_by = $postData["order_by"] ?? null; unset($postData["order_by"] );
    
    $result = $this->FunctionWrapper(array($this, "_list"), [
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
	//=============================================================================
	public function _detail($postData)
	{
    $model_field = array_to_associative($this->model->field);
    $filter = $postData ?? [];
    $filter = filter_null($filter);
    $data = $this->model->getOne($filter);

    if(!empty($this->relation) and !empty($data)) {
      foreach ($this->relation as $key => $relation) {
        $data[$relation["name"]] = $this->_relation_list($relation, $data);
      }
    }

    $pushData = fill_array_keys($data, $this->params["detail"] ?? $model_field, ["id"]);
    return $pushData;
	}
  public function detail(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_detail"), [
      "postData" => $postData
    ]);

    return $result;
  }
	//=============================================================================
	public function _option($postData)
	{
		$column = !empty($postData["column"]) ? $postData["column"] : null;
		unset($postData["column"]);
    $filter = $postData ?? [];
    $filter = filter_null($filter);
		$data = $this->model->get_distinct_value($column, $filter);
		$list = array_column($data, "values");
		$list = filter_null($list);

		return $list;
	}
	public function option(){
		$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
		$result = $this->FunctionWrapper(array($this, "_option"), [
			"postData" => $postData
		]);

		return $result;
	}
	//=============================================================================
	public function _update($postData)
	{
    $postData['pic'] = $this->get_username();

    $model_field = array_to_associative($this->model->field);
    $data = fill_array_keys($postData, $this->params["create"] ?? $model_field, ["id", "pic"]); 
    $data = filter_array($data); 
    $data = filter_null($data);

    $transactionId = $this->model->update($data, $data["id"]);
    $updatedData = $this->model->getOne(["id" => $data["id"]]);

    // relation
    if(!empty($this->relation)) {
      foreach ($this->relation as $key => $relation) {
        if(!empty($postData[$relation["name"]])) {
          $this->_relation_create($relation, $postData[$relation["name"]], $updatedData);
        }
      }
    }

    return [
      "data" => $transactionId,
      "additional" => [
        "message" => "Update Successful"
      ]
    ];
	}
  public function update(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
      
    //upload and fill route to postData
    $upload = [];
    foreach ($this->file as $filename => $value) {
      if(isset($_FILES[$filename])) {
        $uploaded = $this->uploadimage($this->model->tablename , $filename);    
        if(!isset($uploaded["err"]["file_name"])) {
          return $this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
            "status" => 0,
            "message" => "upload failed"
          )));
        }
        
        $postData[$filename] = "upload/".$this->model->tablename."/".$uploaded["err"]["file_name"];
      }
    }

    $result = $this->FunctionWrapper(array($this, "_update"), [
      "postData" => $postData
    ]);

    return $result;
  }
	//=============================================================================
  public function _relation_delete($relation, $entityData) 
  {
    if($relation["type"] !== "many") {
      return true;
    }

    if(!is_array($relation["from"])) {
      $relation["from"] = [$relation["from"]];
    }
    if(!is_array($relation["to"])) {
      $relation["to"] = [$relation["to"]];
    }
    
    $filter = [];
    foreach ($relation["from"] as $index => $value) {
      $filter[$relation["from"][$index]] = [$entityData[$relation["to"][$index]]];
    }
      
    $delete = $relation["model"]->delete($filter);


    // check nested relation
    // $data = [];
    // foreach ($list as $value) {
    //   $pushData = $value;

    //   if(!empty($relation["relation"])) {
    //     foreach ($relation["relation"] as $key => $another_relation) {
    //       $pushData[$another_relation["name"]] = _relation_list($another_relation, $value);
    //     }
    //   }

    //   $data[] = $pushData;
    // }

    return $delete;
  }
	public function _delete($postData)
	{
    $filter = [];
    foreach ($postData as $key => $value) {
      if(!empty($value)) {
        $filter = is_array($value) 
          ? $filter + [$key => $value] 
          : $filter + [$key => [$value]]; 
      }
    }
    
    $transactionId = $this->model->delete($filter);

    // if(empty($transactionId)) {
    //   throw new Exception("Delete Failed");
    // }

    // cascade-delete
    if(!empty($this->relation)) {
      foreach ($this->relation as $key => $relation) {
        if(!empty($relation["cascade_delete"])) {
          $this->_relation_delete($relation, $postData);
        }
      }
    }

    return [
      "data" => $transactionId,
      "additional" => [
        "message" => "Delete Successful"
      ]
    ];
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

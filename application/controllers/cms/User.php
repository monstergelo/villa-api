<?php


defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller {
	public function __construct()
	{
		parent::__construct();
		//Do your magic here
		$this->load->model('UserDetail','UserDetail');
		$this->load->helper('function_helper');
		
	}
	
  public function list(){
    $this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("user", "READ")) {
					$postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);
          $filter = [
            'acl.name' => isset($postData["Role"]) ? $postData["Role"] : null,
            'user_info.status' => isset($postData["Status"]) ? $postData["Status"] : null,
          ];
          $filter = array_filter($filter, function ($value) { return !is_null($value);});
					$list = $this->UserDetail->listData($filter);
					$data = [];
	
					if (!empty($list)) {
						foreach ($list as $key => $value) {
							$data[] = [
								'Id' => $value->id,
								'Name' => $value->employee_name,
								'Username' => $value->username,
								'Role' => $value->position_name,
								'Status' => $value->status,
							];
						}
					}
	
					$res = [
						'status' => 1,
						'data' => $data,
					];
					$this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
	
				}
			}
			catch (Exception $e) {
				log_message('error', $e->getMessage());
				$this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
				  "status" => 0,
				  "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		}else {
			$this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
				"status" => 0,
				"message" => "URL NOT FOUND"
			)));
		}
  }

	public function detail(){
		$this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("user", "READ")) {
					$postData = json_decode(file_get_contents('php://input'), true);
					$UserId = $this->db->escape_str(trim($postData['UserId']));

					$detail = $this->UserDetail->checkId($UserId);
					if (empty($detail)) {
						return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
							"status" => 0,
							"message" => "Data User Not Found"
						  )));
					}
					
					$data = [];
	
					if (!empty($detail)) {
							$data = [
								'Id' => $detail->id,
								'RoleId' => $detail->acl_id,
								'Username' => $detail->username,
								'Name' => $detail->employee_name,
								'Status' => $detail->status,
							];
					}
	
					$res = [
						'status' => 1,
						'data' => $data,
					];
					$this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
	
				}
			}
			catch (Exception $e) {
				log_message('error', $e->getMessage());
				$this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
				  "status" => 0,
				  "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		}else {
			$this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
				"status" => 0,
				"message" => "URL NOT FOUND"
			)));
		}
	}


	public function create() {
    $this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("user", "WRITE")) {
					$postData = json_decode(file_get_contents('php://input'), true);
					$user = $this->get_username();
					$RoleId = $this->db->escape_str(trim($postData['RoleId']));
					$AdminName = $this->db->escape_str(trim($postData['AdminName']));
					$Username = $this->db->escape_str(trim($postData['Username']));
					$Password = $this->db->escape_str(trim($postData['Password']));
					$Status = $this->db->escape_str(trim($postData['Status']));

					$data = [];
					$date = date('Y-m-d H:i:s');
					$exp = ['Notes'];
					foreach ($postData as $key => $value) {
						if (!in_array($key, $exp)) {
							if ($value == "") {
								$err[$key] = 'field cannot be empty';
							}
						}
					}

					$checkUsername = $this->UserDetail->checkUsername($Username);
					if (!empty($checkUsername)) {
						$err['Username'] = 'Username Already Used';
					}

					$checkRole = $this->UserDetail->checkRole($RoleId);
					if (empty($checkRole)) {
						$err['RoleId'] = 'Role Not Found';
					}

					$pass = validatePassword($Password);
					if ($pass != "") {
						$err['Password'] = $pass;
					}

                    if (empty($err)) {
						$data = [
							'acl_id' => $RoleId,
							'username' => $Username,
							'employee_name' => $AdminName,
							'password' => md5($Password),
							'status' => $Status,
							'date_inserted' => $date,
							'date_last_updated' => $date,
							'pic' => $user,
						];

						$insert = $this->UserDetail->insert($data);
						$res = [
							'status' => 1,
							'data' => 'User successfull created',
						];

						$this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
					}else{
						$res = [
							'status' => 0,
							'error' => $err,
						];
						$this->output->set_status_header(202)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
					}
	
				}
			}
			catch (Exception $e) {
				log_message('error', $e->getMessage());
				$this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
				  "status" => 0,
				  "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		}else {
			$this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
				"status" => 0,
				"message" => "URL NOT FOUND"
			)));
		}
  }

	public function update() {
    $this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("user", "UPDATE")) {
					$postData = json_decode(file_get_contents('php://input'), true);
					$user = $this->get_username();

					$AdminId = $this->db->escape_str(trim($postData['AdminId']));
					$RoleId = $this->db->escape_str(trim($postData['RoleId']));
					$AdminName = $this->db->escape_str(trim($postData['AdminName']));
					$Username = $this->db->escape_str(trim($postData['Username']));
					$Password = $this->db->escape_str(trim($postData['Password']));
					$Status = $this->db->escape_str(trim($postData['Status']));

					$data = [];
					$date = date('Y-m-d H:i:s');
					$exp = ['Password'];
					foreach ($postData as $key => $value) {
						if (!in_array($key, $exp)) {
							if ($value == "") {
								$err[$key] = 'field cannot be empty';
							}
						}
					}
					
					$checkId = $this->UserDetail->checkId($AdminId);
					if (empty($checkId)) {
						return $this->output->set_status_header(202)->set_content_type('application/json')->set_output(json_encode(array(
							"status" => 0,
							"message" => "Data User Not Found"
						)));
					}

					$checkUsername = $this->UserDetail->checkUsername($Username,$AdminId);
					if (!empty($checkUsername)) {
						$err['Username'] = 'Username Already Used';
					}

					$checkRole = $this->UserDetail->checkRole($RoleId);
					if (empty($checkRole)) {
						$err['RoleId'] = 'Role Not Found';
					}

					if ($Password != "") {
						$pass = validatePassword($Password);
						if ($pass != "") {
							$err['Password'] = $pass;
						}
					}
					
					if (empty($err)) {
						$data = [
							'acl_id' => $RoleId,
							'username' => $Username,
							'employee_name' => $AdminName,
							'status' => $Status,
							'date_last_updated' => $date,
							'pic' => $user,
						];
						if ($Password != "") {
							$data['password'] = md5($Password);
						}

						$update = $this->UserDetail->update($data,$AdminId);
						$res = [
							'status' => 1,
							'message' => 'User Data Updated Successfully',
						];

						$this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
					}else{
						$res = [
							'status' => 0,
							'error' => $err,
						];
						$this->output->set_status_header(202)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
					}
	
				}
			}
			catch (Exception $e) {
				log_message('error', $e->getMessage());
				$this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
				  "status" => 0,
				  "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		}else {
			$this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
				"status" => 0,
				"message" => "URL NOT FOUND"
			)));
		}
  }

	public function delete() {
    $this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("user", "DELETE")) {
					$user = $this->get_username();
					$postData = json_decode(file_get_contents('php://input'), true);
					$UserId = $this->db->escape_str(trim($postData['UserId']));

					$detail = $this->UserDetail->checkId($UserId);
					if (empty($detail)) {
						return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
							"status" => 0,
							"message" => "Data User Not Found"
						)));
					}
					
					// dd($detail);
					// if ($detail->id == $UserId) {
					// 	return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
					// 		"status" => 0,
					// 		"message" => "Terjadi Kesalahan"
					// 	)));
					// }
					
					$data = [];
	
					if (!empty($detail)) {
							$this->UserDetail->delete($UserId);
							$res = [
								'status' => 1,
								'message' => 'User Data Deleted Successfully',
							];
							$this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
					}
	
					
	
				}
			}
			catch (Exception $e) {
				log_message('error', $e->getMessage());
				$this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
				  "status" => 0,
				  "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		}else {
			$this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
				"status" => 0,
				"message" => "URL NOT FOUND"
			)));
		}
  }
}

/* End of file User.php */

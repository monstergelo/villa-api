<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_role extends MY_Controller {	
	public function __construct()
	{
		parent::__construct();
		$this->load->model('UserRoleModel');
		$this->load->model('UserRoleDetailModel');
		$this->load->helper('function_helper');
	}

	//=============================================================================
	public function create()
	{
		$this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("user", "WRITE")) {
					$postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);
          $pic = $this->get_username() ?? '';

					//List of required fields
					$exp = [];
					foreach ($postData as $key => $value) {
						if (!in_array($key, $exp)) {
							if ($value == "") {
								$err[$key] = 'field cannot be empty';
							}
						}
					}

					//insert data
					$data = [
						'name' => $this->db->escape_str(trim($postData['RoleName'])),
						'is_approval' => $this->db->escape_str(trim($postData['Status'])),
						'is_expired_password' => 0,
						'approval_term' => 0,
            'pic' => $pic
					];
					$insert = $this->UserRoleModel->insert($data);

          if(!empty($insert)) {
            $menuCategory = ["Service", "Bookings", "User & Access"];
            $menu = ["service", "booking", "user"];
            foreach ($menu as $key => $value) {
              $data = [
                'parent_id'         => $insert,
                'mod_pos'           => sprintf('%03s', $key + 1),
                'mod_category_name' => $menuCategory[$key],
                'mod_name'          => $value,
                'status' => $this->db->escape_str(trim($postData['RoleAccess'][$value])),
                'pic' => $pic
              ];
              $insertRole = $this->UserRoleDetailModel->insert($data);
            }
          }
					$res = [
						'status' => 1,
						'data' => 'User role successfully created',
					];

					$this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
				}	else {
					$res = [
						'status' => 0,
						'error' => "USER NOT AUTHORIZED",
					];
					$this->output->set_status_header(202)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
				}
			} catch (Exception $e) {
				log_message('error', $e->getMessage());
				$this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
					"status" => 0,
					"message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		} else {
			$this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
				"status" => 0,
				"message" => "URL NOT FOUND"
			)));
		}
	}
	//=============================================================================
	public function list()
	{
		$this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("user", "READ")) {
          $postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);
          $filter = [
            'is_approval' => isset($postData["Status"]) ? $postData["Status"] : null,
          ];
          $filter = array_filter($filter, function ($value) { return !is_null($value);});
					$list = $this->UserRoleModel->getAll($filter);
					$data = [];
	
					if (!empty($list)) {
						foreach ($list as $key => $value) {

							$data[] = [
                'Id' => $value->id,
								'RoleName' => $value->name,
								'Status' => $value->is_approval,
								'RoleAccess' => array_reduce($value->detail, function ($total, $curr) {
                  return array_merge($total, [
                    $curr->mod_name => $curr->status
                  ]);
                }, []),
							];
						}
					}
	
					$res = [
						'status' => 1,
						'data' => $data,
					];
					$this->output
						->set_status_header(202)
						->set_content_type('application/json')
						->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));

				} else {
					$res = [
						'status' => 0,
						'error' => "USER NOT AUTHORIZED",
					];
					$this->output
					->set_status_header(202)
					->set_content_type('application/json')
					->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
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
	//=============================================================================
	public function detail()
	{
		$this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("user", "READ")) {
					$postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);

					// Check if ID exist in request
					$id = $postData['Id'];
						
					$list = $this->UserRoleModel->get($id);
					$data = [];
	
					if (!empty($list)) {
						foreach ($list as $key => $value) {

							$data[] = [
                'Id' => $value->id,
								'RoleName' => $value->name,
								'Status' => $value->is_approval,
								'RoleAccess' => array_reduce($value->detail, function ($total, $curr) {
                  return array_merge($total, [
                    $curr->mod_name => $curr->status
                  ]);
                }, []),
							];
						}

            $res = [
							'status' => 1,
							'data' => $data,
						];
					} else {
						$res = [
							'status' => 0,
							'data' => "DATA NOT FOUND",
						];
					}
	
					$this->output
						->set_status_header(202)
						->set_content_type('application/json')
						->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
						
				} else {
					$res = [
						'status' => 0,
						'error' => "USER NOT AUTHORIZED",
					];
					$this->output
					->set_status_header(202)
					->set_content_type('application/json')
					->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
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
	//=============================================================================
	public function update()
	{
		$this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("user", "UPDATE")) {
					$postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);
          $pic = $this->get_username() ?? '';

					// List of required fields
					$exp = [];
					foreach ($postData as $key => $value) {
						if (!in_array($key, $exp)) {
							if ($value == "") {
								$err[$key] = 'field cannot be empty';
							}
						}
					}

					// Check if ID exist
					$id = $postData['Id'];

          if(!empty($id)) {
            //update data
            $data = [
              'name' => coalesce_value($postData['RoleName']),
              'is_approval' => coalesce_value($postData['Status']),
              'pic' => $pic
            ];
            $data = filter_null($data);
            $update = $this->UserRoleModel->update($data, $id);
          
            $menuCategory = ["Service", "Bookings", "User & Access"];
            $menu = ["service", "booking", "user"];
            foreach ($menu as $key => $value) {
              if (isset($postData['RoleAccess'][$value])) {
                $mod_pos = sprintf('%03s', $key + 1);
                $oldDetail = $this->UserRoleDetailModel->get(["parent_id" => $id, "mod_pos" => $mod_pos]);
                $data = [
                  'id'     => $oldDetail->id,
                  'status' => ($postData['RoleAccess'][$value]),
                  'pic' => $pic
                ];
                $upateRole = $this->UserRoleDetailModel->update($data, $oldDetail->id);
              }
            }
          }

					$res = [];
					if($update) {
						$res = [
							'status' => 1,
							'data' => 'User Role successfully updated',
						];
					} else {
						$res = [
							'status' => 0,
							'error' => "User Role failed to be updated",
						];
					}

					$this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
				}	else {
					$res = [
						'status' => 0,
						'error' => "USER NOT AUTHORIZED",
					];
					$this->output->set_status_header(202)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
				}
			} catch (Exception $e) {
				log_message('error', $e->getMessage());
				$this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
					"status" => 0,
					"message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		} else {
			$this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
				"status" => 0,
				"message" => "URL NOT FOUND"
			)));
		}
	}
	//=============================================================================
	public function delete()
	{
		$this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("user", "DELETE")) {
					$postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);

					// Check if ID exist in request
					$id = $postData['Id'];

					$delete = $this->UserRoleModel->delete($id);
					$deleteDetail = $this->UserRoleDetailModel->deleteFromParent($id);
					if($delete) {
						$res = [
							'status' => 1,
							'data' => 'User Role successfully deleted',
						];
					} else { //Delete does not remove a row, Id not found in DB
						$res = [
							'status' => 0,
							'error' => "User Role failed to be deleted",
						];
					}

					$this->output
						->set_status_header(202)
						->set_content_type('application/json')
						->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));

				} else { //User not Authorized
					$res = [
						'status' => 0,
						'error' => "USER NOT AUTHORIZED",
					];
					$this->output->set_status_header(202)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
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

/* End of file User_role.php */

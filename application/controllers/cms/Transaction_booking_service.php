<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_booking_service extends MY_Controller {	
	public function __construct()
	{
		parent::__construct();
		$this->load->model('TransactionBookingServiceModel','TransactionBookingServiceModel');
		
		$this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
	}

	//=============================================================================
	public function create()
	{
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "WRITE")) {
					$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
          $pic = $this->get_username();

					//List of required fields
					$exp = [
            "Instruction"
          ];
					foreach ($postData as $key => $value) {
						if (!in_array($key, $exp)) {
							if ($value == "") {
								$err[$key] = 'field cannot be empty';
							}
						}
					}

					if(!empty($err)) {
						return $this->output
						->set_status_header(200)
						->set_content_type('application/json')
						->set_output(json_encode([
							'status' => '0',
							'error' => $err
						],JSON_UNESCAPED_SLASHES));
					}

					//insert data
					$data = [
						'service_code'	=> $this->db->escape_str(trim($postData['ServiceCode'])),
						'service_name' 	=> $this->db->escape_str(trim($postData['ServiceName'])),
						'service_date' 	=> $this->db->escape_str(trim($postData['ServiceDate'])),
						'qty' 					=> $this->db->escape_str(trim($postData['Qty'])),
						'instruction' 	=> isset($postData['Instruction']) ? $this->db->escape_str(trim($postData['Instruction'])) : '',
						'parent_id' 		=> $this->db->escape_str(trim($postData['ParentId'])),
            'pic' => $pic
					];

					$insert = $this->TransactionBookingServiceModel->insert($data);
					$res = [
						'status' => 1,
						'data' => 'Transaction Booking Service successfully created',
					];

					return $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
				}	else {
					$res = [
						'status' => 0,
						'error' => "USER NOT AUTHORIZED",
					];
					return $this->output->set_status_header(202)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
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
	public function list()
	{
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "READ")) {
          $postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);
          $filter = [
            
          ];
          $filter = array_filter($filter, function ($value) { return !is_null($value);});
					$list = $this->TransactionBookingServiceModel->getAll($filter);
					$data = [];
	
					if (!empty($list)) {
						foreach ($list as $key => $value) {

							$data[] = [
								'Id' => $value->id,
								'ServiceCode' => $value->service_code,
								'ServiceName' => $value->service_name,
								'ServiceDate' => $value->service_date,
								'Qty'				 	=> $value->qty,
								'Instruction' => $value->instruction,
								'ParentId' 		=> $value->parent_id
							];
						}
					}
	
					$res = [
						'status' => 1,
						'data' => $data,
					];
					return $this->output
						->set_status_header(202)
						->set_content_type('application/json')
						->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));

				} else {
					$res = [
						'status' => 0,
						'error' => "USER NOT AUTHORIZED",
					];
					return $this->output
					->set_status_header(202)
					->set_content_type('application/json')
					->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
				}
			}
			catch (Exception $e) {
				log_message('error', $e->getMessage());
				return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
				  "status" => 0,
				  "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		}else {
			return $this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
				"status" => 0,
				"message" => "URL NOT FOUND"
			)));
		}
	}
	//=============================================================================
	public function detail()
	{
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "READ")) {
					$postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);

					// Check if ID exist in request
					$id = $postData['Id'];
						
					$list = $this->TransactionBookingServiceModel->getOne($id);
					$data = [];
	
					if (!empty($list)) {
						foreach ($list as $key => $value) {
							$data = [
								'Id' => $value->id ?? null,
								'ServiceCode' => $value->service_code ?? null,
								'ServiceName' => $value->service_name ?? null,
								'ServiceDate' => $value->service_date ?? null,
								'Qty'				 	=> $value->qty ?? null,
								'Instruction' => $value->instruction ?? null,
								'Parent' => !empty($value->parent) ? [
									'TransactionDate'	=> $value->parent->transaction_date ?? null,
									'TransactionNo' 	=> $value->parent->transaction_no ?? null,
									'GuestEmail' 			=> $value->parent->guest_email ?? null,
									'GuestName' 			=> $value->parent->guest_name ?? null,
									'RoomNo' 					=> $value->parent->room_no ?? null,
									'Status' 					=> $value->parent->status ?? null,
									'Notes' 					=> $value->parent->notes ?? null,
								] : null,
								'Service' => !empty($value->service) ? [
									'Id' 						=> $value->service->code ?? null,
									'ServiceName' 	=> $value->service->name ?? null,
									'Price' 				=> $value->service->price ?? null,
									'PricePer' 			=> $value->service->unit ?? null,
									'About' 				=> $value->service->content ?? null,
									'Status' 				=> $value->service->status ?? null,
									'DirThumbnail' 	=> !empty($value->service->dir_thumbnail) ? $this->get_base_upload_url()."serviceThumbnail/".$value->service->dir_thumbnail : null,
								] : null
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
	
					return $this->output
						->set_status_header(202)
						->set_content_type('application/json')
						->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
						
				} else {
					$res = [
						'status' => 0,
						'error' => "USER NOT AUTHORIZED",
					];
					return $this->output
					->set_status_header(202)
					->set_content_type('application/json')
					->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
				}
			}
			catch (Exception $e) {
				log_message('error', $e->getMessage());
				return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
				  "status" => 0,
				  "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		}else {
			return $this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
				"status" => 0,
				"message" => "URL NOT FOUND"
			)));
		}
	}
	//=============================================================================
	public function update()
	{
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "UPDATE")) {
					$postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);
          $pic = $this->get_username() ?? '';

					// List of required fields
					$exp = [
            "Instruction"
          ];
					foreach ($postData as $key => $value) {
						if (!in_array($key, $exp)) {
							if ($value == "") {
								$err[$key] = 'field cannot be empty';
							}
						}
					}

					if(!empty($err)) {
						return $this->output
						->set_status_header(200)
						->set_content_type('application/json')
						->set_output(json_encode([
							'status' => '0',
							'error' => $err
						],JSON_UNESCAPED_SLASHES));
					}

					// Check if ID exist
					$id = $postData['Id'];

					// Push to database
					$data = [
						'id' => $this->db->escape_str(trim($postData['Id'])),
						'service_code'	=> !empty($postData['ServiceCode']) ? $this->db->escape_str(trim($postData['ServiceCode'])) : null,
						'service_name' 	=> !empty($postData['ServiceName']) ? $this->db->escape_str(trim($postData['ServiceName'])) : null,
						'service_date' 	=> !empty($postData['ServiceDate']) ? $this->db->escape_str(trim($postData['ServiceDate'])) : null,
						'qty' 					=> !empty($postData['Qty'])					? $this->db->escape_str(trim($postData['Qty'])) : null,
						'instruction' 	=> !empty($postData['Instruction']) ? $this->db->escape_str(trim($postData['Instruction'])) : null,
						'parent_id' 		=> !empty($postData['ParentId']) 		? $this->db->escape_str(trim($postData['ParentId'])) : null,
            'pic' => $pic
					];
					$data = array_filter($data, function ($value) { return !is_null($value);});

					$update = $this->TransactionBookingServiceModel->update($data, $id);
					$res = [];
					if($update) {
						$res = [
							'status' => 1,
							'data' => 'Transaction Booking Service successfully updated',
						];
					} else {
						$res = [
							'status' => 0,
							'error' => "Transaction Booking Service failed to be updated",
						];
					}

					return $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
				}	else {
					$res = [
						'status' => 0,
						'error' => "USER NOT AUTHORIZED",
					];
					return $this->output->set_status_header(202)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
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
	public function delete()
	{
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "DELETE")) {
					$postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);

					// Check if ID exist in request
					$id = $postData['Id'];

					$delete = $this->TransactionBookingServiceModel->delete($id);
					if($delete) {
						$res = [
							'status' => 1,
							'data' => 'Transaction Booking Service successfully deleted',
						];
					} else { //Delete does not remove a row, Id not found in DB
						$res = [
							'status' => 0,
							'error' => "Transaction Booking Service failed to be deleted",
						];
					}

					return $this->output
						->set_status_header(202)
						->set_content_type('application/json')
						->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));

				} else { //User not Authorized
					$res = [
						'status' => 0,
						'error' => "USER NOT AUTHORIZED",
					];
					return $this->output->set_status_header(202)->set_content_type('application/json')->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
				}
			}
			catch (Exception $e) {
				log_message('error', $e->getMessage());
				return $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
				  "status" => 0,
				  "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
				)));
			}
		}else {
			return $this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
				"status" => 0,
				"message" => "URL NOT FOUND"
			)));
		}
	}
}

/* End of file Transaction_booking_service.php */

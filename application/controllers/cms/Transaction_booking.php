<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Shuchkin\SimpleXLSXGen;

class Transaction_booking extends MY_Controller {	
	public function __construct()
	{
		parent::__construct();
		$this->load->model('TransactionBookingModel','TransactionBookingModel');
		$this->load->model('TransactionBookingServiceModel','TransactionBookingServiceModel');

		$this->load->database();
    $this->load->library('SimpleXLSX_lib');
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
	}

  private $statusMap = [
    0 => "Guest Entry",
    '1' => "Waiting Confirmation",
    2 => "Confirmed",
    3 => "On Progress",
    4 => "Done",
    9 => "Rejected"
  ];

	//=============================================================================
	public function create()
	{
		$pic = $this->get_username();
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "WRITE")) {
					$postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

					//List of required fields
					$exp = [
            'Notes',
            'TransactionDate',
            'TransactionNo',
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

          $transactionNo = $this->TransactionBookingModel->getTransactionNumber();

          //insert data
          $data = [
            'transaction_date' 	=> !empty($postData['TransactionDate']) ? $this->db->escape_str(trim($postData['TransactionDate'])) : date('Y-m-d H:i:s'),
            'transaction_no' 		=> $transactionNo,
            'guest_email' 			=> $this->db->escape_str(trim($postData['GuestEmail'])),
            'guest_name' 				=> $this->db->escape_str(trim($postData['GuestName'])),
            'room_no' 					=> $this->db->escape_str(trim($postData['RoomNo'])),
            'status'						=> $postData["Status"] ? $this->db->escape_str(trim($postData['Status'])) : '0',
            'notes' 						=> !empty($postData['Notes']) ? $this->db->escape_str(trim($postData['Notes'])) : '',
            'pic' 							=> $pic
          ];
          $transactionId = $this->TransactionBookingModel->insert($data);

          //update children
          $data = [];
          if (isset($postData['Service'])) {
            foreach ($postData['Service'] as $key => $value) {
              if($transactionId) {
                $input = [
                  'parent_id'     => $transactionId,
                  'service_code'	=> isset($value['ServiceCode'])  ? $this->db->escape_str(trim($value['ServiceCode'])) : null,
                  'service_name' 	=> isset($value['ServiceName'])  ? $this->db->escape_str(trim($value['ServiceName'])) : null,
                  'service_date' 	=> isset($value['ServiceDate'])  ? $this->db->escape_str(trim($value['ServiceDate'])) : null,
                  'qty' 					=> isset($value['Qty'])				  ? $this->db->escape_str(trim($value['Qty'])) : null,
                  'instruction' 	=> isset($value['Instruction'])  ? $this->db->escape_str(trim($value['Instruction'])) : null,
                  'pic' => $pic
                ];
                $input = array_filter($input, function ($value) { return !is_null($value);});
                $data[] = $input;
              }
            }

            if(!empty($data)) {
              $update = $this->TransactionBookingServiceModel->insert_batch($data);
            } 
          }

          $res = [
            'status' => 1,
            'data' => 'Transaction Booking successfully created',
            "id" => $transactionId,
          ];

					return $this->output
					->set_status_header(200)
					->set_content_type('application/json')
					->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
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
          $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
          $filter = [
            "status" => isset($postData["Status"]) ? $postData["Status"] : null,
            "service_name" => isset($postData["ServiceName"]) ? $postData["ServiceName"] : null
          ];
          $filter = array_filter($filter, function ($value) { return !is_null($value);});
					$list = $this->TransactionBookingModel->getSearch($filter);

					$data = [];
	
					if (!empty($list)) {
						foreach ($list as $value) {
							$data[] = [
								"Id" => $value->id,
								'TransactionDate'	=> $value->transaction_date ?? null,
								'TransactionNo' 	=> $value->transaction_no ?? null,
								'GuestEmail' 			=> $value->guest_email ?? null,
								'GuestName' 			=> $value->guest_name ?? null,
								'RoomNo' 					=> $value->room_no ?? null,
								'Status' 					=> $value->status ?? null,
								'Notes' 					=> $value->notes ?? null,
                'Services'        => $value->service_type ?? null,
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

        return $data ?? [];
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
	public function export()
	{
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "READ")) {
          $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
          $filter = [
            "status" => isset($postData["Status"]) ? $postData["Status"] : null,
            "service_name" => isset($postData["ServiceName"]) ? $postData["ServiceName"] : null
          ];
          $filter = array_filter($filter, function ($value) { return !is_null($value);});
					$list = $this->TransactionBookingModel->getSearch($filter);

					$xlsx = new SimpleXLSXGen();
          $sheet = [
            [
              cell('Booking No.', ['yellowBg', 'bold', 'middleCenter', 'borderBold']),
              cell('Booking Date', ['yellowBg', 'bold', 'middleCenter', 'borderBold']),
              cell('Guest Name', ['yellowBg', 'bold', 'middleCenter', 'borderBold']),
              cell('Room No.', ['yellowBg', 'bold', 'middleCenter', 'borderBold']),
              cell('Type of Service', ['yellowBg', 'bold', 'middleCenter', 'borderBold']),
              cell('Status', ['yellowBg', 'bold', 'middleCenter', 'borderBold']),
            ],
          ];

          foreach($list as $value) {
            $sheet[] = [
              cell($value->transaction_no, ['border']),
              cell(date("d/m/Y", strtotime($value->transaction_date)), ['border']),
              cell($value->guest_name , ['border']),
              cell($value->room_no , ['border']),
              cell($value->service_type , ['border']),
              cell($this->statusMap[$value->status] ?? $value->status, ['border']),
            ];
          };
          $xlsx->addSheet( $sheet, 'booking' );


          $xlsx->downloadAs('REPORT-BOOKING.xlsx');
          exit();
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
						
					$value = $this->TransactionBookingModel->getOne($id);
					$data = [];
	
					if (!empty($value)) {
						$booking = [];
						foreach ($value->booking_service as $child) {
							$booking[] = array(
								'Id' 				=> $child->id,
								'ServiceCode' => $child->service_code,
								'ServiceName' => $child->service_name,
								'ServiceDate' => $child->service_date,
								'Qty'				 	=> $child->qty,
								'Instruction' => $child->instruction,
								'Service'			=> $child->service
							);
						}

						$data = [
							"Id" => $value->id,
							'TransactionDate'	=> $value->transaction_date,
							'TransactionNo' 	=> $value->transaction_no,
							'GuestEmail' 			=> $value->guest_email,
							'GuestName' 			=> $value->guest_name,
							'RoomNo' 					=> $value->room_no,
							'Status' 					=> $value->status,
							'Notes' 					=> $value->notes,
							"Booking"					=> $booking
						];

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

					// List of required fields
					$exp = [
            'Notes',
            'TransactionDate',
            'TransactionNo',
          ];
					foreach ($postData as $key => $value) {
						if (!in_array($key, $exp)) {
							if ($value == "") {
								$err[$key] = 'field cannot be empty';
							}
						}
					}

					if(!empty($err)) {
						$res = [
							'status' => 0,
							'error' => $err,
						];
						return $this->output
						->set_status_header(202)
						->set_content_type('application/json')
						->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
					}

					// Check if ID exist
					$Id = $postData['Id'];
					$pic = $this->get_username();

					// Push to database
					$data = [
						'id' => $Id,
						'transaction_date'	=> isset($postData['TransactionDate']) ? $this->db->escape_str(trim($postData['TransactionDate'])) : null,
						'transaction_no'		=> isset($postData['TransactionNo']) ? $this->db->escape_str(trim($postData['TransactionNo'])) : null,
						'guest_email'				=> isset($postData['GuestEmail']) ? $this->db->escape_str(trim($postData['GuestEmail'])) : null,
						'guest_name'				=> isset($postData['GuestName']) ? $this->db->escape_str(trim($postData['GuestName'])) : null,
						'room_no'						=> isset($postData['RoomNo']) ? $this->db->escape_str(trim($postData['RoomNo'])) : null,
						'status'						=> isset($postData['Status']) ? $this->db->escape_str(trim($postData['Status'])) : null,
						'notes'							=> isset($postData['Notes']) ? $this->db->escape_str(trim($postData['Notes'])) : null,
						'pic'								=> $pic,
					];
					$data = array_filter($data, function ($value) { return !is_null($value);});
					$insert = $this->TransactionBookingModel->update($data, $Id);
					$res = [
						'status' => 1,
						'data' => 'Transaction Booking successfully updated',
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
	public function update_cascade()
	{
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "UPDATE")) {
					$postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);

					// List of required fields
					$exp = [
            'notes',
            'transaction_date',
            'transaction_no',
          ];
					foreach ($postData as $key => $value) {
						if (!in_array($key, $exp)) {
							if ($value == "") {
								$err[$key] = 'field cannot be empty';
							}
						}
					}

					if(!empty($err)) {
						$res = [
							'status' => 0,
							'error' => $err,
						];
						return $this->output
						->set_status_header(202)
						->set_content_type('application/json')
						->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
					}

					// Check if ID exist
					$Id = $postData['Id'];
					$pic = $this->get_username();

					// Push to database
					$data = [
						'id' => $Id,
						'transaction_date'	=> isset($postData['TransactionDate']) ? $this->db->escape_str(trim($postData['TransactionDate'])) : null,
						'transaction_no'		=> isset($postData['TransactionNo']) ? $this->db->escape_str(trim($postData['TransactionNo'])) : null,
						'guest_email'				=> isset($postData['GuestEmail']) ? $this->db->escape_str(trim($postData['GuestEmail'])) : null,
						'guest_name'				=> isset($postData['GuestName']) ? $this->db->escape_str(trim($postData['GuestName'])) : null,
						'room_no'						=> isset($postData['RoomNo']) ? $this->db->escape_str(trim($postData['RoomNo'])) : null,
						'status'						=> isset($postData['Status']) ? $this->db->escape_str(trim($postData['Status'])) : null,
						'notes'							=> isset($postData['Notes']) ? $this->db->escape_str(trim($postData['Notes'])) : null,
						'pic'								=> $pic,
					];
					$data = array_filter($data, function ($value) { return !is_null($value);});
					$update = $this->TransactionBookingModel->update($data, $Id);

          //update children
          $data = [];
          if (isset($postData['Service'])) {
            foreach ($postData['Service'] as $key => $value) {
              if(isset($value['Id'])) {
                $input = [
                  'id'            => isset($value['Id'])  ? $this->db->escape_str(trim($value['Id'])) : null,
                  'service_code'	=> isset($value['ServiceCode'])  ? $this->db->escape_str(trim($value['ServiceCode'])) : null,
                  'service_name' 	=> isset($value['ServiceName'])  ? $this->db->escape_str(trim($value['ServiceName'])) : null,
                  'service_date' 	=> isset($value['ServiceDate'])  ? $this->db->escape_str(trim($value['ServiceDate'])) : null,
                  'qty' 					=> isset($value['Qty'])				  ? $this->db->escape_str(trim($value['Qty'])) : null,
                  'instruction' 	=> isset($value['Instruction'])  ? $this->db->escape_str(trim($value['Instruction'])) : null,
                  'pic' => $pic
                ];
                $input = array_filter($input, function ($value) { return !is_null($value);});
                $data[] = $input;
              }
            }

            if(!empty($data)) {
              $update = $this->TransactionBookingServiceModel->update_batch($data);
            } 
          }

					$res = [
						'status' => 1,
						'data' => 'Transaction Booking successfully updated',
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
	public function delete()
	{
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "DELETE")) {
					$postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);

					// Check ID in request
					$id = $postData['Id'];

					$delete = $this->TransactionBookingModel->delete($id);
					if($delete) {
						$res = [
							'status' => 1,
							'data' => 'Transaction Booking successfully deleted',
						];
					} else { //Delete does not remove a row, Id not found in DB
						$res = [
							'status' => 0,
							'error' => "Transaction Booking not found to be deleted",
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

/* End of file Transaction_booking.php */

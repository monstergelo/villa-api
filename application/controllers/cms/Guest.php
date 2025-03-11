<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guest extends MY_Controller {	
	public function __construct()
	{
		parent::__construct();
		$this->load->model('GuestModel');
		$this->load->model('TransactionVillaModel');
		$this->load->model('VillaModel');
		// $this->load->helper('function_helper');
    $this->load->library('SimpleXLSX_lib');
	}

	public function list()
	{
		$this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "READ")) {
          $postData = count($_POST) > 0 ? $_POST : json_decode(file_get_contents('php://input'), true);
          $filter = [
            "transaction_villa.is_void" => isset($postData["Status"]) ? $postData["Status"] : null
          ];
          $filter = array_filter($filter, function ($value) { return !is_null($value);});
					$list = $this->GuestModel->getGuest($filter);
          usort($list, function($a, $b) {
            return $a->check_in > $b->check_in;
          });

          $temp = [];
          foreach ($list as $key => $value) {
            $temp[$value->guest_email.'|'.$value->guest_name] = $value;
          }
          $list = array_values($temp);

					$data = [];
					if (!empty($list)) {
						foreach ($list as $key => $value) {

							$data[] = [
								'Id' => $value->id,
								'TransactionDate' => $value->transaction_date,
                "GuestName" => $value->guest_name ?? null,
                "GuestEmail" => $value->guest_email ?? null,
                "RoomNo" => $value->room_no ?? null,
                "Villa_name" => $value->villa_name ?? null,
                "Villa_code" => $value->villa_code ?? null,
                "CheckIn" => $value->check_in ?? null,
                "CheckOut" => $value->check_out ?? null,
                "IsVoid" => $value->is_void ?? null,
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
  public function import(){
		$pic = $this->get_username();
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "WRITE")) {
          if ( $xlsx = SimpleXLSX::parse($_FILES["RoomData"]['tmp_name']) ) {
            $rowData = $xlsx->rows();
          } else {
            $res = [
              'status' => 0,
              'err' =>  $lib->parseError(),
            ];
            
            return $this->output
            ->set_status_header(400)
            ->set_content_type('application/json')
            ->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
          }

          //check format excel
          $header = $rowData[0];
          $headerMap = [
            "transaction_date",
            "phone_number",
            "villa_code",
            "guest_email",
            "guest_name",
            "check_in",
            "check_out",
            "is_void",
            "total_cost"
          ];
          $headerError = [];
          foreach ($headerMap as $key => $value) {
            if(!isset($header[$key]) OR $header[$key] != $value) {
              $headerError[] = "Kolom $key salah: seharusnya $headerMap[$key]";
            }
          }
          if(!empty($headerError)) {
            $res = [
              'status' => 0,
              'err' =>  implode(";", $headerError)
            ];
            
            return $this->output
            ->set_status_header(400)
            ->set_content_type('application/json')
            ->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
          }

          array_shift($rowData); //remove header

					$data = [];
          foreach ($rowData as $key => $value) {
            $villa = $this->VillaModel->getOne(["code" => $value[2]]);
            if(empty($villa)) {
              continue;
            }

						if(
							strtotime($value[0]) > strtotime($value[5])
							OR strtotime($value[5]) > strtotime($value[6])
						) {
							$row_index = $key + 1;
							throw new Exception("There is an invalid data inputed on column 'check-in' at row $row_index");
						}

            //insert data
            $data[] = [
              'transaction_date' 	=> coalesce($value[0]),
              'guest_phone_number'=> coalesce($value[1]),
              'villa_code' 				=> coalesce($villa["code"]),
              'villa_name' 				=> coalesce($villa["name"]),
              'guest_email' 			=> coalesce($value[3]),
              'guest_name' 				=> coalesce($value[4]),
              'check_in' 					=> coalesce($value[5]),
              'check_out' 			  => coalesce($value[6]),
              'is_void' 					=> coalesce($value[7], 0),
              'total_cost' 				=> coalesce($value[8]),
              'pic' 							=> $pic
            ];
          }

					if(!empty($data)) {
						foreach ($data as $key => $value) {
							$transactionId = $this->TransactionVillaModel->insert($value);
						}
					}

          // $this->GuestModel->insert_missing_room([$pic]);

          $res = [
            'status' => 1,
            'data' => 'Transaction Room successfully created',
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
					"message" => $e->getMessage()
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
  public function import_of_the_day(){
		$pic = $this->get_username();
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "WRITE")) {
          if ( $xlsx = SimpleXLSX::parse($_FILES["RoomData"]['tmp_name']) ) {
            $rowData = $xlsx->rows();
          } else {
            $res = [
              'status' => 0,
              'err' =>  $lib->parseError(),
            ];
            
            return $this->output
            ->set_status_header(400)
            ->set_content_type('application/json')
            ->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
          }

          //check format excel
          $header = $rowData[0];
          $headerMap = [
            "transaction_date",
            "guest_email",
            "guest_name",
            "room_no",
            "check_in",
            "check_out",
            "is_void"
          ];
          $headerError = [];
          foreach ($headerMap as $key => $value) {
            if(!isset($header[$key]) OR $header[$key] != $value) {
              $headerError[] = "Kolom $key salah: seharusnya $headerMap[$key]";
            }
          }
          if(!empty($headerError)) {
            $res = [
              'status' => 0,
              'err' =>  implode(";", $headerError)
            ];
            
            return $this->output
            ->set_status_header(400)
            ->set_content_type('application/json')
            ->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
          }

          array_shift($rowData); //remove header

          //check if date the same
          $primeDate = date('Y-m-d', strtotime($rowData[0][0]));
          foreach ($rowData as $key => $value) {
            $checkedDate = date('Y-m-d', strtotime($value[0]));
            if ($checkedDate != $primeDate) {
              $res = [
                'status' => 0,
                'err' =>  "TANGGAL TIDAK SAMA",
              ];
              
              return $this->output
              ->set_status_header(400)
              ->set_content_type('application/json')
              ->set_output(json_encode($res,JSON_UNESCAPED_SLASHES));
            }
          }

          //delete determined date
          $this->GuestModel->deleteFromDate($rowData[0][0]);

          $data = [];
          foreach ($rowData as $key => $value) {
            //insert data
            $data = [
              'transaction_date' 	=> coalesce_value($value[0] ?? ''),
              'guest_email' 			=> coalesce_value($value[1] ?? ''),
              'guest_name' 				=> coalesce_value($value[2] ?? ''),
              'room_no' 					=> coalesce_value($value[3] ?? ''),
              'check_in' 					=> coalesce_value($value[4] ?? ''),
              'check_out' 			  => coalesce_value($value[5] ?? ''),
              'is_void' 					=> coalesce_value($value[6] ?? ''),
              'pic' 							=> $pic
            ];

            $transactionId = $this->GuestModel->insert($data);
          }

          $this->GuestModel->insert_missing_room([$pic]);

          $res = [
            'status' => 1,
            'data' => 'Transaction Room successfully created',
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
  public function get_last_sync()
	{
		$this->load->database();
		$this->load->helper('function_helper');
		$this->load->helper('mysql_helper');
		if ($this->input->method() == 'post') {
			try {
				if ($this->authorize() and $this->checkPrivilege("booking", "READ")) {
          $data = $this->GuestModel->lastSync();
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
}

/* End of file Guest.php */

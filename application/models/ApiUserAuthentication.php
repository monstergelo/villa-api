<?php
	defined('BASEPATH') OR exit('No direct script access allowed');

	class ApiUserAuthentication extends CI_Model {
		public function __construct() {
			parent::__construct(); 
			$this->load->database();
		}

		public function select_command_by_apps_name($apps_name, $api_type) {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$query = $thisDb->query("SELECT * FROM api_user_authentication 
										 WHERE apps_name='".$apps_name."' AND api_type='".$api_type."'");
										
				$result = $query->result_array();
				return $result;

			} 
			catch(Exception $e) {

			}
		}

		public function authenticate($username, $password) {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$query = $thisDb->query("SELECT * FROM user_info 
										 WHERE username = '".$username."' 
										 AND password = '".$password."'
										 AND status = 1 LIMIT 1");
				$result = $query->row();
				return $result;
			} 
			catch(Exception $e) {

			}
		}
		public function merchantAuthenticate($username, $password) {
      try {
          $thisDb = $this->load->database('default', TRUE);
          $query = $thisDb->query("
              SELECT * FROM merchant 
              WHERE (username = '".$username."' 
              OR email = '".$username."' 
              OR phone = '".$username."')
              AND password = '".$password."' 
              AND status = 1 
              LIMIT 1
          ");
          $result = $query->row();
          return $result;
      } catch (Exception $e) {
          log_message('error', $e->getMessage());
          return null;
      }
  }
  

    public function logout($user) {
			try {
        $user_token = $this->db->delete('api_token', ["username" => $user["username"]]);  
        $notification_token = $this->db->delete('notification_token', ["user_id" => $user["user_id"]]);  

				return $user_token AND $notification_token;
			} 
			catch(Exception $e) {

			}
		}

		public function selectInfo($username) {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$query = $thisDb->query("SELECT user_info.* , (SELECT name from acl where id = user_info.acl_id) as position_name
										 FROM user_info 
										 WHERE username = '".$username."' 
										 AND status = 1 LIMIT 1");
				$result = $query->row();
				return $result;
			} 
			catch(Exception $e) {

			}
		}
		public function selectInfoMerchant($username) {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$query = $thisDb->query("SELECT * 
										 FROM merchant 
										 WHERE (username = '".$username."' 
                      OR email = '".$username."' 
                      OR phone = '".$username."')
										 AND status = 1 LIMIT 1");
				$result = $query->row();
				return $result;
			} 
			catch(Exception $e) {

			}
		}

    public function authenticateGuest($email, $roomNo, $villa_code) {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$query = $thisDb->query("
          SELECT * FROM transaction_villa
          WHERE guest_email = ?
            AND room_no = ?
            AND villa_code = ?
            AND check_out > CURRENT_TIMESTAMP
            AND check_in < CURRENT_TIMESTAMP
            AND is_void = 0
          LIMIT 1
        ", [$email,  $roomNo, $villa_code]);
				$result = $query->row();
				return $result;
			} 
			catch(Exception $e) {

			}
		}

    public function selectInfoFromMd5($room_no, $villa_code) {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$query = $thisDb->query("
          SELECT transaction_villa.*
          FROM transaction_villa
          WHERE TRUE
            AND md5(transaction_villa.room_no) = ?
            AND md5(transaction_villa.villa_code) = ?
            AND check_out > CURRENT_TIMESTAMP
            AND check_in < CURRENT_TIMESTAMP
            AND is_void = 0
          ORDER BY transaction_date DESC
          LIMIT 1        
        ", [$room_no, $villa_code]);
				$result = $query->row();
				return $result;
			} 
			catch(Exception $e) {

			}
		}
	}
?>
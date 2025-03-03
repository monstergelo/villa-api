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
				$query = $thisDb->query("SELECT user_info.*, 
										(SELECT name from acl where id = user_info.acl_id) as position_name,
										(SELECT id from acl where id = user_info.acl_id) as position_id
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

    public function authenticateGuest($email, $villa_code) {
			try {
				$thisDb = $this->load->database('default', TRUE);

        $thisDb = $this->load->database('default', TRUE);
        $thisDb->select("transaction_villa.*");
        $thisDb->from("transaction_villa");
        $thisDb->where("guest_email", $email);
        $thisDb->where("villa_code", $villa_code);
        $thisDb->where("check_out >=", date("Y-m-d H:i:s"));
        $thisDb->where("check_in <=", date("Y-m-d H:i:s"));
        $thisDb->where("is_void", 0);
        $thisDb->order_by("transaction_date", "DESC");
        $thisDb->limit(1);
        $query = $thisDb->get();

				$result = $query->row(); 
				return $result;
			} 
			catch(Exception $e) {

			}
		}

    public function selectInfoFromMd5($villa_code) {
			try {
				$thisDb = $this->load->database('default', TRUE);
        $thisDb->select("transaction_villa.*");
        $thisDb->from("transaction_villa");
        $thisDb->where("md5(transaction_villa.villa_code)", $villa_code);
        $thisDb->where("check_out >=", date("Y-m-d H:i:s"));
        $thisDb->where("check_in <=", date("Y-m-d H:i:s"));
        $thisDb->where("is_void", 0);
        $thisDb->order_by("transaction_date", "DESC");
        $thisDb->limit(1);
        $query = $thisDb->get();

				$result = $query->row();
				return $result;
			} 
			catch(Exception $e) {

			}
		}
	}
?>

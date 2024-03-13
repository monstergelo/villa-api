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

    public function selectInfoFromRoom($roomNo) {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$query = $thisDb->query("
          SELECT *
          FROM transaction_room 
          WHERE room_no = ?
          AND check_out > ?
          AND check_in < ?
          AND is_void = 0
          LIMIT 1
        ", [$roomNo, date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]);
				$result = $query->row();
				return $result;
			} 
			catch(Exception $e) {

			}
		}

    public function authenticateGuest($email, $roomNo) {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$query = $thisDb->query("
          SELECT * FROM transaction_room 
          WHERE guest_email = ?
          AND room_no = ?
          AND check_out > ?
          AND check_in < ?
          AND is_void = 0
          LIMIT 1
        ", [$email,  $roomNo, date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]);
				$result = $query->row();
				return $result;
			} 
			catch(Exception $e) {

			}
		}
	}
?>
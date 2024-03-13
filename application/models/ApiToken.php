<?php
	defined('BASEPATH') OR exit('No direct script access allowed');

	class ApiToken extends CI_Model {
		public function __construct() {
			parent::__construct(); 
    	}

		public function authenticate($token, $apps_name="") {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$query = $thisDb->query("
          SELECT api_token.* 
          FROM api_token 
          WHERE apps_name = ? 
          AND token = ?
          AND (?) < date_expired 
          LIMIT 1
        ", [$apps_name, $token, date('Y-m-d H:i:s')]);
				$result = $query->row();
				return $result;
			} 
			catch(Exception $e) {

			}
		}

		public function insert_command($data) {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$thisDb->insert('api_token', $data);
			} 
			catch(Exception $e) {

			}
		}

		public function insert_command_by_area($area, $data) {
			try {
				$thisDb = $this->load->database($area, TRUE);
				$thisDb->insert('api_token', $data);
			} 
			catch(Exception $e) {

			}
		}

		public function update_command($id, $data) {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$thisDb->where('id', $id);
				$thisDb->update('api_token', $data);
			} 
			catch(Exception $e) {

			}
		}
	
	}
?>
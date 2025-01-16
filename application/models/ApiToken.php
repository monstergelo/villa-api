<?php
	defined('BASEPATH') OR exit('No direct script access allowed');

	class ApiToken extends MY_Model {
		public function __construct() {
			parent::__construct(); 
    }

    public $tablename = 'api_token';
    public $field = [
      "apps_name",
      "user_type",
      "username",
      "token",
      "date_expired"
    ];

		public function authenticate($token, $apps_name="") {
			try {
				$thisDb = $this->load->database('default', TRUE);
				$query = $thisDb->query("
          SELECT api_token.* 
          FROM api_token 
          WHERE apps_name = ? 
          AND token = ?
          AND date_expired > ? 
          LIMIT 1
        ", [$apps_name, $token, date('Y-m-d H:i:s')]);
				$result = $query->row();
				return $result;
			} 
			catch(Exception $e) {

			}
		}

    public function get_employee_info($token) {
      $query = $this->db->query
      ("SELECT 
          t.username,
          t.user_type AS department,
          u.id as employee_id,
          u.employee_code,
          u.acl_id,
          v.code AS villa_code,
          v.name AS villa_name
        FROM api_token t
        LEFT JOIN user_info u ON t.username = u.username
        LEFT JOIN user_info_villa e ON e.parent_id = u.id
        LEFT JOIN villa v ON v.code = e.villa_code
        WHERE t.token = ?
      ", [$token]);

      $result = $query->result_array();
			$villa_code = array_column($result, "villa_code");
			$villa_code = array_filter($villa_code, function($item) { return !empty($item); });
			$villa_name = array_column($result, "villa_name");
			$villa_name = array_filter($villa_name, function($item) { return !empty($item); });
			$employee = !empty($result) ? $result[0] : [];
			$employee["villa_code"] = $villa_code;
			$employee["villa_name"] = $villa_name;


      return $employee;
    }

		public function insert_command($data) {
			try {
				$data["date_inserted"] = !empty($data["date_inserted"]) ? $data["date_inserted"] : date("Y-m-d H:i:s"); 
				$data["date_last_updated"] = !empty($data["date_last_updated"]) ? $data["date_last_updated"] : date("Y-m-d H:i:s"); 
				
				$thisDb = $this->load->database('default', TRUE);
				$thisDb->insert('api_token', $data);
			} 
			catch(Exception $e) {

			}
		}

		public function insert_command_by_area($area, $data) {
			try {
				$data["date_inserted"] = !empty($data["date_inserted"]) ? $data["date_inserted"] : date("Y-m-d H:i:s"); 
				$data["date_last_updated"] = !empty($data["date_last_updated"]) ? $data["date_last_updated"] : date("Y-m-d H:i:s"); 
				
				$thisDb = $this->load->database($area, TRUE);
				$thisDb->insert('api_token', $data);
			} 
			catch(Exception $e) {

			}
		}

		public function update_command($id, $data) {
			try {
				$data["date_last_updated"] = !empty($data["date_last_updated"]) ? $data["date_last_updated"] : date("Y-m-d H:i:s"); 

				$thisDb = $this->load->database('default', TRUE);
				$thisDb->where('id', $id);
				$thisDb->update('api_token', $data);
			} 
			catch(Exception $e) {

			}
		}
	
	}
?>

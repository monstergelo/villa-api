<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionVillaModel extends MY_Model {
  public $tablename = 'transaction_villa';
  public $field = [
    "transaction_date",
    "guest_email",
    "guest_name",
    "guest_phone_number",
    "villa_code",
    "villa_name",
    "room_no",
    "bookability",
    "check_in",
    "check_out",
    "message",
    "total_cost",
    "is_void",
  ];
//=================================================================
	public function monthly($filter = [], $option = []) {
		//search
		if(!empty($filter["search"])) {
			$fields = $this->field;

			$this->db->group_start();
			foreach ($fields as $key => $field) {
				$this->db->or_like($field, $filter["search"]);
			}
			$this->db->group_end();
			unset($filter["search"]);
		}

		//filter
		foreach ($filter as $key => $value) {
			if(is_array($value)) {
				$this->db->where_in($key, $value);
			} else {
				$this->db->where($key, $value);
			}
		}

		if(!empty($option["limit"])) {
			$limit = $option["limit"] ?? 0;
			$offset = $option["offset"] ?? 0;
			$this->db->limit($limit, $offset);
		}

		$this->db->select("YEAR(transaction_date) AS year");
		$this->db->select("MONTH(transaction_date) AS monthly");
		$this->db->select("SUM(total_cost) AS total_cost");
		$this->db->group_by(["MONTH(transaction_date)", "YEAR(transaction_date)"]);

		return $this->db->get($this->tablename)->result_array();
	}
//=================================================================
	public function occupancy_summary($filter = [], $option = []) {
		//search
		if(!empty($filter["search"])) {
			$fields = $this->field;

			$this->db->group_start();
			foreach ($fields as $key => $field) {
				$this->db->or_like($field, $filter["search"]);
			}
			$this->db->group_end();
			unset($filter["search"]);
		}

		//filter
		foreach ($filter as $key => $value) {
			if(is_array($value)) {
				$this->db->where_in($key, $value);
			} else {
				$this->db->where($key, $value);
			}
		}

		if(!empty($option["limit"])) {
			$limit = $option["limit"] ?? 0;
			$offset = $option["offset"] ?? 0;
			$this->db->limit($limit, $offset);
		}

		$this->db->select("SUM(TIMESTAMPDIFF(DAY, t.check_in, t.check_out)) AS day_occupied");
		$this->db->select("SUM(
											CASE WHEN is_void = 1 THEN TIMESTAMPDIFF(DAY, t.check_in, t.check_out)
											ELSE 0
											END) AS room_paid");
		$this->db->select("SUM(
											CASE WHEN is_void = 0 THEN TIMESTAMPDIFF(DAY, t.check_in, t.check_out)
											ELSE 0
											END) AS room_complimentary");
		$this->db->from("transaction_villa t");
		$this->db->group_by(["t.villa_code"]);

		return $this->db->get()->result_array();
	}
//=================================================================
	public function inventory_summary($filter = [], $option = []) {
		//search
		if(!empty($filter["search"])) {
			$fields = $this->field;

			$this->db->group_start();
			foreach ($fields as $key => $field) {
				$this->db->or_like($field, $filter["search"]);
			}
			$this->db->group_end();
			unset($filter["search"]);
		}

		//filter
		foreach ($filter as $key => $value) {
			if(is_array($value)) {
				$this->db->where_in($key, $value);
			} else {
				$this->db->where($key, $value);
			}
		}

		if(!empty($option["limit"])) {
			$limit = $option["limit"] ?? 0;
			$offset = $option["offset"] ?? 0;
			$this->db->limit($limit, $offset);
		}

		$this->db->select("villa_code");
		$this->db->select("villa_name");
		$this->db->select("SUM(
											CASE WHEN STATUS = 1 THEN qty
											ELSE 0 END) AS total_item");
		$this->db->select("SUM(
											CASE WHEN STATUS = 0 THEN qty
											ELSE 0 END) AS damage_item");
		$this->db->select("SUM(
											CASE WHEN STATUS = 1 AND MONTH(date_inserted) = MONTH(CURRENT_DATE) THEN qty
											ELSE 0 END) AS new_item");
		$this->db->from("villa_inventory v");
		$this->db->group_by(["v.villa_code"]);

		return $this->db->get()->result_array();
	}
}

/* End of file VillaModel.php */

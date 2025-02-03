<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionCheckoutModel extends MY_Model {
  public $tablename = 'transaction_checkout';
  public $field = [
    "transaction_no",
    "transaction_date",
    "villa_code",
    "villa_name",
    "guest_email",
    "guest_name",
    "check_in",
    "check_out",
    "cost",
    "deposit",
    "status",
    "notes",
  ];

	public function monthly_summary($filter = [], $option = []) {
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

		$this->db->select("YEAR(t.transaction_date) AS year");
		$this->db->select("MONTH(t.transaction_date) AS monthly");
		$this->db->select("t.villa_code");
		$this->db->select("t.villa_name");
		$this->db->select("SUM(d.price*d.total_qty) AS total");
		$this->db->from("transaction_checkout t");
		$this->db->join("transaction_checkout_detail d", "t.transaction_no = d.transaction_id");
		$this->db->group_by([
			"MONTH(transaction_date)", 
			"YEAR(transaction_date)",
			"t.villa_code"
		]);

		return $this->db->get()->result_array();
	}
}


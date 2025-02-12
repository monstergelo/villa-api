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

		$this->db->select("DAYOFYEAR(CONCAT(YEAR(transaction_date), '-12-31')) AS day_available");
		$this->db->select("DAYOFYEAR(CONCAT(YEAR(transaction_date), '-12-31')) - SUM(TIMESTAMPDIFF(DAY, t.check_in, t.check_out)) AS day_empty");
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

		return $this->db->get()->row_array();
	}
//=================================================================
	public function cost_summary($filter = []) {
		$query = $this->query(
			"SELECT 
				AVG(service_cost) AS average_service_cost,
				AVG(room_cost) AS average_room_rate
			FROM (
				SELECT
					b.transaction_date,
					b.transaction_no,
					SUM(qty * price) AS service_cost,
					AVG(v.total_cost) AS room_cost
				FROM transaction_booking_service s
				JOIN transaction_booking b ON b.id = s.transaction_id
				JOIN transaction_villa v ON
					v.guest_email = b.guest_email
					AND v.check_in <= b.transaction_date
					AND v.check_out >= b.transaction_date
				WHERE v.transaction_date >= :start_date
				AND v.transaction_date <= :end_date
				AND v.villa_code = :villa_code
				GROUP BY b.guest_email
			) AS villa_cost"
		, [
			":start_date" => $filter["start_date"],
			":end_date" => $filter["end_date"],
			":villa_code" => $filter["villa_code"],
		]);

		return $query->row_array();
	}
//=================================================================
	public function income_summary($filter = []) {
		//ROOM income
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

		$this->db->select("SUM(total_cost) AS room_income");
		$this->db->from("transaction_villa");
		$this->db->group_by(["villa_code"]);
		$villa = $this->db->get()->row_array();

		//Service income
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

		$this->db->select("SUM(qty*price) AS service_income");
		$this->db->from("transaction_booking_service s");
		$this->db->join("transaction_booking b", "b.id = s.transaction_id");
		$service = $this->db->get()->row_array();

		return $villa + $service;
	}
//=================================================================
	public function report_financial($filter = []) {
		//ROOM income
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

		$this->db->select("transaction_date");
		$this->db->select("villa_code");
		$this->db->select("villa_name");
		$this->db->select("'villa' AS category");
		$this->db->select("'income' AS type");
		$this->db->select("total_cost AS amount");
		$this->db->from("transaction_villa");
		$this->db->group_by(["villa_code"]);
		$villa = $this->db->get()->result_array();

		//Service income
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

		$this->db->select("transaction_date");
		$this->db->select("villa_code");
		$this->db->select("villa_name");
		$this->db->select("'service' AS category");
		$this->db->select("'income' AS type");
		$this->db->select("qty*price AS amount", false);
		$this->db->from("transaction_booking_service s");
		$this->db->join("transaction_booking b", "b.id = s.transaction_id");
		$service = $this->db->get()->result_array();

		return array_merge($villa, $service);
	}
//=================================================================
	public function report_guest($filter = []) {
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

		$this->db->select("v.guest_email");
		$this->db->select("v.guest_phone_number");
		$this->db->select("v.guest_name");
		$this->db->select("COUNT(DISTINCT v.id) AS villa_booking_count");
		$this->db->select("COUNT(DISTINCT b.id) AS service_booking_count");
		$this->db->select("COUNT(DISTINCT r.id) AS request_count");
		$this->db->from("transaction_villa v");
		$this->db->join("transaction_booking b", "b.guest_email = v.guest_email", "left");
		$this->db->join("transaction_villa_request r", "r.transaction_id = v.id", "left");
		$this->db->group_by("v.guest_email");
		$result = $this->db->get()->result_array();

		return $result;
	}
}

/* End of file VillaModel.php */

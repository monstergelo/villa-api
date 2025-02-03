<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMaintenanceModel extends MY_Model {
  public $tablename = 'transaction_maintenance';
  public $field = [
    "transaction_date",
    "transaction_no",
    "villa_code",
    "villa_name",
    "type",
    "requestor_name",
    "department",
    "category",
    "repeat_type",
    "priority",
    "title",
    "task_name",
    "description",
    "provider_employee_code",
    "receiver_employee_code",
    "check_in",
    "check_out",
    "cost",
    "status",
  ];

	public function getAll($filter = [], $option = []) {
    if(!empty($filter["search"])) {
      $fields = $this->field;

      $this->db->group_start();
      foreach ($fields as $key => $field) {
        $this->db->or_like($field, $filter["search"]);
      }
      $this->db->group_end();
      unset($filter["search"]);
    }

    foreach ($filter as $key => $value) {
      if(is_array($value)) {
				if(!empty($value)) {
					$this->db->where_in($key, $value);
				}
      } else {
				if($key == 'department') {
					$this->db->where("LOWER($key)", "LOWER('$value')", false);
				} else {
					$this->db->where($key, $value);
				}
      }
    }

    if(!empty($option["limit"])) {
      $limit = $option["limit"] ?? 0;
      $offset = $option["offset"] ?? 0;
      $this->db->limit($limit, $offset);
    }

		if(in_array("position", $this->field)) {
			$this->db->order_by("position", "ASC");
		}

    if(!empty($option["order_by"])) {
      $order = $option["order"] ?? 'ASC';
      $order_by = $option["order_by"];
      $this->db->order_by($order_by, $order);
    }
		$result = $this->db->get($this->tablename)->result_array();

    return $result;
  }

//=================================================================
	public function work_summary($filter = [], $option = []) {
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
		$this->db->select('COUNT(t.id) AS work_created');
		$this->db->select('SUM(
												CASE WHEN t.status <= 1 THEN 1
												ELSE 0 END
											) AS work_pending');
		$this->db->select('SUM(
												CASE WHEN t.status > 1 THEN 1
												ELSE 0 END
											) AS work_done');

		$this->db->from("transaction_maintenance t");
		$this->db->group_by(["t.villa_code"]);

		return $this->db->get()->result_array();
	}
//=================================================================
	public function division_work_summary($filter = [], $option = []) {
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
		$this->db->select('COUNT(t.id) AS work_created');
		$this->db->select('SUM(
												CASE WHEN t.status = 0 THEN 1
												ELSE 0 END
											) AS work_pending');
		$this->db->select('SUM(
												CASE WHEN t.status = 1 THEN 1
												ELSE 0 END
											) AS work_current');
		$this->db->select('SUM(
												CASE WHEN t.status > 1 THEN 1
												ELSE 0 END
											) AS work_done');

		$this->db->from("transaction_maintenance t");
		$this->db->join("user_info u", "u.employee_code = t.receiver_employee_code");
		$this->db->group_by(["t.villa_code"]);

		return $this->db->get()->result_array();
	}
}

/* End of file VillaModel.php */

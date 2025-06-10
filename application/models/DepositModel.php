<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DepositModel extends MY_Model {
  public $tablename = 'deposit';
  public $field = [
    "code",
    "deposit_date",
    "deposit_type",
    "transaction_id",
    "notes",
    "amount",
    "status",
  ];

  public function getPerTransaction($filter = [], $option = []) {
    if(!empty($filter["search"])) {
      $fields = $this->field;

      $this->db->group_start();
      foreach ($fields as $key => $field) {
        $this->db->or_like($field, $filter["search"]);
      }
      $this->db->group_end();
      unset($filter["search"]);
    }

		if(!empty($filter)) {
			foreach ($filter as $key => $value) {
				if(is_array($value)) {
					if(!empty($value)) {
						$this->db->where_in($key, $value);
					}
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

    $this->db->select("id");
    $this->db->select("code");
    $this->db->select("deposit_date");
    $this->db->select("deposit_type");
    $this->db->select("transaction_id");
    $this->db->select("notes");
    $this->db->select("SUM(amount) AS amount", FALSE);
    $this->db->select("status");
    $this->db->select("date_inserted");
    $this->db->select("date_last_updated");
    $this->db->select("pic");
    $this->db->group_by("transaction_id");

    $result = $this->db->get($this->tablename)->result_array();
    return $result;
  }
}

/* End of file VillaModel.php */

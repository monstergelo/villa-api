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

    $this->db->select("deposit.id");
    $this->db->select("deposit.code");
    $this->db->select("deposit.deposit_date");
    $this->db->select("deposit.deposit_type");
    $this->db->select("deposit.transaction_id");
    $this->db->select("deposit.notes");
    $this->db->select("ROUND(SUM(deposit.amount)) AS amount", FALSE);
    $this->db->select("deposit.status");
    $this->db->select("deposit.date_inserted");
    $this->db->select("deposit.date_last_updated");
    $this->db->select("deposit.pic");
    $this->db->select("transaction_villa.villa_name");
    $this->db->select("transaction_villa.check_in");
    $this->db->select("transaction_villa.check_out");
    $this->db->select("transaction_villa.guest_name");
    $this->db->join("transaction_villa", "transaction_id = transaction_villa.id");
    $this->db->group_by("transaction_id");

    $result = $this->db->get($this->tablename)->result_array();
    return $result;
  }
}

/* End of file VillaModel.php */

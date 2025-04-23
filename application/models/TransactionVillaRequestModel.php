<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionVillaRequestModel extends MY_Model {
  public $tablename = 'transaction_villa_request';
  public $field = [
    "transaction_id",
    "request_date",
    "description",
    "status"
  ];

  public function getList($filter = [], $option = []) {
    $this->db->select('t.id AS guest_id');
    $this->db->select('r.id AS id');
    $this->db->select('r.transaction_id');
    $this->db->select('t.villa_name');
    $this->db->select('t.guest_name');
    $this->db->select('t.check_in');
    $this->db->select('t.check_out');
    $this->db->select('SUM(r.status) AS done_count');
    $this->db->select('COUNT(r.status) AS request_count');
    $this->db->from('transaction_villa_request r');
    $this->db->join('transaction_villa t', 't.id = r.transaction_id', 'left');
    $this->db->join('villa v', 't.villa_code = v.code', 'left');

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
    $this->db->group_by('t.id'); 

    if(!empty($option["limit"])) {
      $limit = $option["limit"] ?? 0;
      $offset = $option["offset"] ?? 0;
      $this->db->limit($limit, $offset);
    }

    if(!empty($option["order_by"])) {
      $order = $option["order"] ?? 'ASC';
      $order_by = $option["order_by"];
      $this->db->order_by($order_by, $order);
    }

    return $this->db->get()->result_array();
  }
}

/* End of file VillaModel.php */

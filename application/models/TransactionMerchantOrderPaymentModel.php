<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMerchantOrderPaymentModel extends MY_Model {
  public $tablename = 'transaction_merchant_order_payment';
  public $field = [
    "parent_id",
    "payment_date",
    "payment_coa_type",
    "payment_coa_bank",
    "payment_coa_no",
    "payment_coa_name",
    "total",
    "payment_status",
    "image_dir",
    "notes"
  ];

	public function report_purchasing($filter = []) {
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
		
		$this->db->select("payment_date AS transaction_date");
		$this->db->select("o.villa_code");
		$this->db->select("o.villa_name");
		$this->db->select("o.merchant_code");
		$this->db->select("o.merchant_name");
		$this->db->select("CASE WHEN p.payment_coa_type = 0 THEN 'tunai'
			ELSE 'transfer' END AS type");
		$this->db->select("p.total");
		$this->db->from("transaction_merchant_order_payment p");
		$this->db->join("transaction_merchant_order o", "p.parent_id = o.id");
		$result = $this->db->get()->result_array();

		return $result;
	}
}

/* End of file TransactionMerchantOrderModel.php */

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMerchantProductModel extends MY_Model {
  public $tablename = 'transaction_merchant_product';
  public $field = [
    "merchant_code",
    "merchant_name",
    "type",
    "code",
    "name",
    "description",
    "dir_image",
    "unit",
    "price",
    "status",
  ];

  public function getSearch($filter = [], $option = [], $search = '') {
    $this->db->select('p.id');
    $this->db->select('t.type');
    $this->db->select('t.name');
    $this->db->select('t.code');
    $this->db->select('t.category');
    $this->db->select('t.subcategory');
    $this->db->select('t.name AS product_type');
    $this->db->select('m.id AS merchant_id');
    $this->db->select('m.name AS merchant_name');
    $this->db->select('m.code AS merchant_code');
    $this->db->select('m.address');
    $this->db->select('m.province');
    $this->db->select('m.district');
    $this->db->select('p.name AS product_name');
    $this->db->select('p.description');
    $this->db->select('p.dir_image');
    $this->db->select('p.unit');
    $this->db->select('p.price');
    $this->db->select('p.type');
    $this->db->select('p.status AS status');
    $this->db->select('s.order_count');
    $this->db->select('s.success_count');
    $this->db->from('transaction_merchant_product p');
    $this->db->join('merchant_product t', 'p.code = t.code', 'left');
    $this->db->join('merchant m', 'm.code = p.merchant_code', 'left');
    $this->db->join(
      "(SELECT 
        merchant_code,
        COUNT(merchant_code) AS order_count,
        COUNT(CASE WHEN STATUS = 5 THEN 1 END) AS success_count
      FROM transaction_merchant_order
      GROUP BY merchant_code) s"

      ,'s.merchant_code = p.merchant_code'
      ,'left'
    );

    foreach ($filter as $key => $value) {
      if(is_array($value)) {
        $this->db->where_in($key, $value); 
      } else {
        $this->db->where([$key => $value]); 
      }
    }

    if(!empty($search)) {
      $fields = [
        'p.id',
        't.type',
        't.name',
        't.code',
        't.category',
        't.subcategory',
        't.name',
        'm.name',
        'm.status',
        'm.code',
        'm.address',
        'm.province',
        'm.district',
        'p.name',
        'p.description',
        'p.unit',
        'p.price',
        'p.type',
        'p.status',
        's.order_count',
        's.success_count',
      ];

      $this->db->group_start();
      foreach ($fields as $key => $field) {
        $this->db->or_like($field, $search);
      }
      $this->db->group_end();
    }
    
    if(!empty($option["limit"])) {
      $limit = $option["limit"] ?? 0;
      $offset = $option["offset"] ?? 0;
      $this->db->limit($limit, $offset);
    }

    if(!empty($option["order_by"])) {
      $order = $option["order"] ?? 'ASC';
      $order_by = $option["order_by"];
      $this->db->order_by($order_by, $order);
    } else {
      $this->db->order_by("p.id");
    }

    $query = $this->db->get()->result_array();
    return $query;
  }

  public function getSuccessRate() {
    $query = $this->query(
      "SELECT 
        merchant_code,
        COUNT(merchant_code) AS order_count,
        COUNT(CASE WHEN STATUS = 5 THEN 1 END) AS success_count
      FROM transaction_merchant_order
      GROUP BY merchant_code",
      [

      ]
    );

    $list = $query->result_array();
    $keys = array_map(function($item) {
      return $item["merchant_code"];
    }, $list);

    $list = array_combine($keys, $list);

    return $list;
  }

  public function getList($code) {
    try {
      $query = $this->db->query("SELECT *
                     FROM transaction_merchant_product 
                     WHERE merchant_code = '".$code."' 
                     ");
      $result = $query->result_array();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function getCategory() {
    try {
      $query = $this->db->query("SELECT *
                     FROM merchant_product 
                     ");
      $result = $query->result_array();
      return $result;

    } catch(Exception $e) {

    }
  }
}

/* End of file TransactionMerchantOrderDetailModel.php */

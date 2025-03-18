<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMerchantOrderModel extends MY_Model {
  public $tablename = 'transaction_merchant_order';
  public $field = [
    "invoice_no",
    "invoice_date",
    "invoice_term",
    "delivery_date",
    "merchant_code",
    "merchant_name",
    "merchant_address",
    "merchant_province",
    "merchant_district",
    "villa_code",
    "villa_name",
    "total",
    "discount_type",
    "discount",
    "discount_percent",
    "grand_total",
    "status",
    "payment_type",
    "is_paid",
    "notes",
  ];

  public function getOne($filter = []) {
    $query = $this->db->where($filter)->order_by("date_inserted", "DESC")->limit(1)->get($this->tablename)->row();
    return (array) $query;
  }

  public function getSearch($filter, $search, $filter_arr) {
    $this->db->select('order.*');
    $this->db->select('payment.payment_status AS payment_status');
    $this->db->from($this->tablename." order");
    $this->db->join("transaction_merchant_order_payment payment", "order.id = payment.parent_id", "left");
    $this->db->where($filter);

    foreach ($filter_arr as $key => $value) {
      if($key == "payment.payment_status") {
        if (in_array(0, $value)) {
          $this->db->group_start();
          $this->db->where_in($key, $value);
          $this->db->or_where("$key is NULL");
          $this->db->group_end();
        } else {
          $this->db->where_in($key, $value);
        }
      } else {
        $this->db->where_in($key, $value);
      }
    }

    if(!empty($search)) {
      $this->db->group_start();
      $this->db->like('order.id', $search);
      $this->db->or_like('order.invoice_no', $search);
      $this->db->or_like('order.payment_type', $search);
      $this->db->or_like('order.status', $search);
      $this->db->or_like('order.invoice_date', $search);
      $this->db->or_like('order.pic', $search);
      $this->db->or_like('order.villa_name', $search);
      $this->db->or_like('order.total', $search);
      $this->db->group_end();
    }

    $query = $this->db->get()->result_array();
    return $query;
  }

  public function getLog($ref_id, $code) {
    try {
      $query = $this->db->query("SELECT *
                     FROM inventory_log 
                     WHERE ref_id = '".$ref_id."' 
                     AND product_code = '".$code."'
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function getList($code) {
    try {
      $query = $this->db->query("SELECT *
                     FROM transaction_merchant_order 
                     WHERE merchant_code = '".$code."' 
                     ");
      $result = $query->result_array();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function detail($id) {
    try {
      $query = $this->db->query("SELECT *
                     FROM transaction_merchant_order 
                     WHERE id = '".$id."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function detailList($id) {
    try {
      $query = $this->db->query("SELECT d.*, p.dir_image
                     FROM transaction_merchant_order_detail d
                     LEFT JOIN transaction_merchant_order o ON o.id = d.parent_id
                     LEFT JOIN (
                      SELECT dir_image, merchant_code, code
                      FROM transaction_merchant_product
                      GROUP BY merchant_code, code
                     ) p ON p.merchant_code = o.merchant_code AND p.code = d.product_code
                     WHERE parent_id = '".$id."' 
                     ");
      $result = $query->result_array();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function villaDetail($code) {
    try {
      $query = $this->db->query("SELECT *
                     FROM villa 
                     WHERE code = '".$code."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function phone() {
    try {
      $query = $this->db->query("SELECT description
                     FROM setting 
                     WHERE parameter = 'our_email'
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function email() {
    try {
      $query = $this->db->query("SELECT description
                     FROM setting 
                     WHERE parameter = 'our_phone'
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function updateBatch($data) {
    try {
				foreach ($data as $key => $value) {
					$data[$key]["date_last_updated"] = !empty($data[$key]["date_last_updated"]) ? $data[$key]["date_last_updated"] : date("Y-m-d H:i:s");
				}
        $result = $this->db->update_batch('inventory_log', $data, 'id');

        return $result;
    } catch(Exception $e) {

    }
  }
  public function updateData($data,$id) {
    try {
			$data["date_last_updated"] = !empty($data["date_last_updated"]) ? $data["date_last_updated"] : date("Y-m-d H:i:s");

      $this->db->where('id', $id);
      $this->db->update('transaction_merchant_received_order', $data);

    } catch(Exception $e) {

    }
  }
  public function delete($id) {
    try {
      $this->db->where('id', $id);
      $this->db->delete('transaction_merchant_received_order');

    } catch(Exception $e) {

    }
  }
  public function deleteOrder($id) {
    try {
      $this->db->where('id', $id);
      $this->db->delete('transaction_merchant_order');

    } catch(Exception $e) {

    }
  }

  public function deleteProduct($id) {
    try {
      $this->db->where('parent_id', $id);
      $this->db->delete('transaction_merchant_order_detail');

    } catch(Exception $e) {

    }
  }
  public function deleteChild($id) {
    try {
      $this->db->where('id', $id);
      $this->db->delete('inventory_mutation_detail');

    } catch(Exception $e) {

    }
  }
  public function deleteAllChild($id) {
    try {
      $this->db->where('parent_id', $id);
      $this->db->delete('transaction_merchant_received_order_detail');

    } catch(Exception $e) {

    }
  }
  public function deleteAllLog($id) {
    try {
      $this->db->where('ref_id', $id);
      $this->db->delete('inventory_log');

    } catch(Exception $e) {

    }
  }
  public function insertNew($data) {
    try {
			$data["date_inserted"] = !empty($data["date_inserted"]) ? $data["date_inserted"] : date("Y-m-d H:i:s"); 
			$data["date_last_updated"] = !empty($data["date_last_updated"]) ? $data["date_last_updated"] : date("Y-m-d H:i:s");

      $this->db->insert('transaction_merchant_order_payment', $data);
    } catch(Exception $e) {

    }
  }
  public function deleteLog($ref_id, $product) {
    try {
      $this->db->where('ref_id', $ref_id);
      $this->db->where('product_code', $product);
      $this->db->delete('inventory_log');

    } catch(Exception $e) {

    }
  }


  public function checkId($id) {
    try {
      $query = $this->db->query("SELECT *
                     FROM transaction_merchant_received_order 
                     WHERE id = '".$id."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function cekOrder($id) {
    try {
      $query = $this->db->query("SELECT *
                     FROM transaction_merchant_order
                     WHERE id = '".$id."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function updateStatus($id, $data) {
    try {
			$data["date_last_updated"] = !empty($data["date_last_updated"]) ? $data["date_last_updated"] : date("Y-m-d H:i:s");

      $this->db->where('id', $id);
      $this->db->update('transaction_merchant_order', $data);
    } catch(Exception $e) {

    }
  }
  public function checkChild($id) {
    try {
      $query = $this->db->query("SELECT *
                     FROM transaction_merchant_received_order_detail 
                     WHERE id = '".$id."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function updatePayment($data, $id){
    try {
			$data["date_last_updated"] = !empty($data["date_last_updated"]) ? $data["date_last_updated"] : date("Y-m-d H:i:s");

      $this->db->where('id', $id);
      $this->db->update('transaction_merchant_order_payment', $data);
    } catch (Exception $e) {
    }
  }
  public function receivedOrder($data, $id){
    try {
      $data["date_last_updated"] = !empty($data["date_last_updated"]) ? $data["date_last_updated"] : date("Y-m-d H:i:s");
			
			$this->db->where('parent_id', $id);
      $this->db->update('transaction_merchant_order_payment', $data);
    } catch (Exception $e) {
    }
  }



}

/* End of file TransactionMerchantOrderModel.php */

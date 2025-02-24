<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionMerchantOrderDetailModel extends MY_Model {
  public $tablename = 'transaction_merchant_order_detail';
  public $field = [
    "parent_id",
    "product_code",
    "product_name",
    "qty",
    "unit",
    "price",
  ];



  public function getTotalPayment($id) {
    try {
      $query = $this->db->query("SELECT SUM(price) as total
                     FROM transaction_merchant_order_detail 
                     WHERE parent_id = '".$id."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function checkExistPayment($id) {
    try {
      $query = $this->db->query("SELECT * 
                     FROM transaction_merchant_order_payment 
                     WHERE parent_id = '".$id."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function getTotal($id) {
    try {
      $query = $this->db->query("SELECT SUM(price) as total
                     FROM transaction_merchant_order_detail 
                     WHERE parent_id = '".$id."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function getPrice($id) {
    try {
      $query = $this->db->query("SELECT *
                     FROM transaction_merchant_order_detail 
                     WHERE id = '".$id."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
  public function getProduct($id) {
    try {
      $query = $this->db->query("SELECT *
                     FROM transaction_merchant_product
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
  public function updateGrandTotal($data, $id){
    try {
			$data["date_last_updated"] = !empty($data["date_last_updated"]) ? $data["date_last_updated"] : date("Y-m-d H:i:s");

      $this->db->where('id', $id);
      $this->db->update('transaction_merchant_order', $data);
      
    } catch (Exception $e) {
    }
  }
  public function insert_detail($data){
    try {
			foreach ($data as $key => &$value) {
				$value["date_inserted"] = !empty($value["date_inserted"]) ? $value["date_inserted"] : date("Y-m-d H:i:s"); 
				$value["date_last_updated"] = !empty($value["date_last_updated"]) ? $value["date_last_updated"] : date("Y-m-d H:i:s");
			}

      $this->db->insert_batch('transaction_merchant_order_detail', $data);
    } catch (Exception $e) {
    }
  }
  public function updateOrder($data){
    try {

      $this->db->update_batch('transaction_merchant_order_detail', $data, 'id');
    } catch (Exception $e) {
    }
  }

  public function delete_batch($data) {

    try {
        $this->db->where_in('id', $data);
        $this->db->delete('transaction_merchant_order_detail');
        return $this->db->affected_rows() > 0;
    } catch (Exception $e) {
    }
  }

  public function updateOrderTotal($id, $data){
    try {
			$data["date_last_updated"] = !empty($data["date_last_updated"]) ? $data["date_last_updated"] : date("Y-m-d H:i:s");

      $this->db->where('id', $id);
      $this->db->update('transaction_merchant_order', $data);
    } catch (Exception $e) {
    }
  }
}

/* End of file TransactionMerchantOrderDetailModel.php */

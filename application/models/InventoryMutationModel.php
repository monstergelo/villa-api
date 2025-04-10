<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class InventoryMutationModel extends MY_Model {
  public $tablename = 'inventory_mutation';
  public $field = [
    "invoice_no",
    "invoice_date",
    "sender_villa_code",
    "sender_villa_name",
    "receiver_villa_code",
    "receiver_villa_name",
    "sender_name",
    "sender_notes",
    "receiver_name",
    "receiver_notes",
    "status",
  ];
//=========================================================================
  public function getAll($filter = [], $option = []) {
    if(!empty($filter["invoice_date <="])) {
      $this->db->where("cast(invoice_date as date) <=", $filter["invoice_date <="]);
      unset($filter["invoice_date <="]);
    }
    if(!empty($filter["invoice_date >="])) {
      $this->db->where("cast(invoice_date as date) >=", $filter["invoice_date >="]);
      unset($filter["invoice_date >="]);
    }
    $this->db->where($filter); 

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

    return $this->db->get($this->tablename)->result_array();
  }
//=========================================================================
  public function pushLog($data) {
    $inserted = [];

    foreach ($data["detail"] as $key => $value) {
      $pushData = [
        "branch_id" => !empty($data["sender"]["id"]) ? $data["sender"]["id"] : '0',
        "date"          => $data["date"],
        "product_code"  => $value["product_code"],
        "product_name"  => $value["product_name"],
        "unit"          => $value["unit"],
        "description"   => "",
        "qty"           => -1 * $value["qty"],
        "ref_table"     => 'inventory_mutation',
        "ref_id"        => $data["inserted_id"],
        "date_inserted"        => date("Y-m-d H:i:s"),
        "date_last_updated"    => date("Y-m-d H:i:s"),
        "pic"    => $value["pic"],
      ];
  
      $query = $this->db->insert("inventory_log", $pushData); 
      $inserted[] = $this->db->insert_id();
      
      $pushData["branch_id"] = !empty($data["receiver"]["id"]) ? $data["receiver"]["id"] : '0';
      $pushData["qty"] = $value["qty"];
      $query = $this->db->insert("inventory_log", $pushData);
      $inserted[] = $this->db->insert_id();
    }
  
    return $inserted;
  }
//=========================================================================
  public function getLog($refId, $code, $branch) {
    try {
      $query = $this->db->query("SELECT *
                     FROM inventory_log 
                     WHERE ref_id = '".$refId."' 
                     AND product_code = '".$code."' 
                     AND branch_id = '".$branch."'
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
//=========================================================================
  public function checkId($id) {
    try {
      $query = $this->db->query("SELECT *
                     FROM inventory_mutation 
                     WHERE id = '".$id."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
//=========================================================================
  public function checkChild($id) {
    try {
      $query = $this->db->query("SELECT *
                     FROM inventory_mutation_detail 
                     WHERE id = '".$id."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
//=========================================================================
  public function getDetail($id) {
    try {
      $query = $this->db->query("SELECT *
                     FROM inventory_mutation_detail 
                     WHERE id = '".$id."' 
                     ");
      $result = $query->row();
      return $result;

    } catch(Exception $e) {

    }
  }
//=========================================================================
  public function updateBatch($data) {
		try {
			foreach ($data as $key => &$value) {
			  $value["date_last_updated"] = !empty($value["date_last_updated"]) ? $value["date_last_updated"] : date("Y-m-d H:i:s");
      }
			$result = $this->db->update_batch('inventory_log', $data, 'id');

			return $result;
		} catch(Exception $e) {

		}
  }
//=========================================================================
  public function insertLog($data) {
		try {
			foreach ($data as $key => &$value) {
        $value["date_inserted"] = !empty($value["date_inserted"]) ? $value["date_inserted"] : date("Y-m-d H:i:s"); 
			  $value["date_last_updated"] = !empty($value["date_last_updated"]) ? $value["date_last_updated"] : date("Y-m-d H:i:s");
      }
			$result = $this->db->insert_batch('inventory_log', $data);

			return $result;
		} catch(Exception $e) {

		}
  }
//=========================================================================
  public function insertDetail($data) {
		try {
			foreach ($data as $key => &$value) {
        $value["date_inserted"] = !empty($value["date_inserted"]) ? $value["date_inserted"] : date("Y-m-d H:i:s"); 
			  $value["date_last_updated"] = !empty($value["date_last_updated"]) ? $value["date_last_updated"] : date("Y-m-d H:i:s");
      }
			$result = $this->db->insert_batch('inventory_mutation_detail', $data);

			return $result;
		} catch(Exception $e) {

		}
  }
//=========================================================================
  public function delete($id) {
    try {
      $this->db->where('id', $id);
      $this->db->delete('inventory_mutation');

    } catch(Exception $e) {

    }
  }
//=========================================================================
  public function deleteChild($id) {
    try {
      $this->db->where('id', $id);
      $this->db->delete('inventory_mutation_detail');

    } catch(Exception $e) {

    }
  }
//=========================================================================
  public function deleteAllChild($id) {
    try {
      $this->db->where('parent_id', $id);
      $this->db->delete('inventory_mutation_detail');

    } catch(Exception $e) {

    }
  }
//=========================================================================
  public function deleteAllLog($id) {
    try {
      $this->db->where('ref_id', $id);
      $this->db->delete('inventory_log');

    } catch(Exception $e) {

    }
  }
//=========================================================================
  public function deleteLog($ref_id, $product) {
    try {
      $this->db->where('ref_id', $ref_id);
      $this->db->where('product_code', $product);
      $this->db->delete('inventory_log');

    } catch(Exception $e) {

    }
  }
}

/* End of file VillaModel.php */

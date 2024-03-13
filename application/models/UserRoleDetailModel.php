<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserRoleDetailModel extends CI_Model {
  public function __construct() {
    parent::__construct();

    $this->load->helper('function_helper');
  }

  public function getAll($filter = []) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->where($filter)->get('acl_detail')->result(); 
    foreach ($query as $key => $value) {
      $service_query = $thisDb
      ->where('id', $value->parent_id)
      ->limit(1)
      ->get('service')->result();
      
      $value->parent = $service_query[0] ?? null;
    }
    return $query;
  }

  public function get($filter = []) {
    $thisDb = $this->load->database('default', TRUE);
    $query = $thisDb->where($filter)->limit(1)->get('acl_detail')->row(); 

    return $query;
  }
  
  public function insert($data) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->insert('acl_detail' , array_merge($data, generate_date_column()));
    return $thisDb->insert_id();
  }

  public function update($data , $id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where('id', $id);
    $query = $thisDb->update('acl_detail' , array_merge($data, generate_update_date_column()));
    return $query;
  }

  public function delete($id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where('id', $id);
    $query = $thisDb->delete('acl_detail');

    if ( $thisDb->affected_rows() == '1' ) {
      return TRUE;
    }
    else {
      return FALSE;
    }
  }

  public function deleteFromParent($parent_id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where('parent_id', $parent_id);
    $query = $thisDb->delete('acl_detail');

    if ( $thisDb->affected_rows() >= '1' ) {
      return TRUE;
    }
    else {
      return FALSE;
    }
  }
}

/* End of file ServiceDescriptionModel.php */

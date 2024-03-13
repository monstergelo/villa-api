<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserRoleModel extends CI_Model {
  public function __construct() {
    parent::__construct();

    $this->load->helper('function_helper');
  }

  public function getAll($filter = []) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->where($filter)->get('acl')->result(); 
    foreach ($query as $key => $value) {
      $detail_query = $thisDb
      ->where('parent_id', $value->id)
      ->get('acl_detail')->result();
      
      $value->detail = $detail_query ?? null;
    }
    return $query;
  }

  public function get($id) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->where('id', $id)->limit(1)->get('acl')->result(); 
    foreach ($query as $key => $value) {
      $detail_query = $thisDb
      ->where('parent_id', $value->id)
      ->get('acl_detail')->result();
      
      $value->detail = $detail_query ?? null;
    }

    return $query;
  }
  
  public function insert($data) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->insert('acl' , array_merge($data, generate_date_column()));
    return $thisDb->insert_id();
  }

  public function update($data , $id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where('id', $id);
    $query = $thisDb->update('acl' , array_merge($data, generate_update_date_column()));
    return $query;
  }

  public function delete($id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where('id', $id);
    $query = $thisDb->delete('acl');

    if ( $thisDb->affected_rows() == '1' ) {
      return TRUE;
    }
    else {
      return FALSE;
    }
  }
}

/* End of file ServiceDescriptionModel.php */

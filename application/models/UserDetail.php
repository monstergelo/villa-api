<?php


defined('BASEPATH') OR exit('No direct script access allowed');

class UserDetail extends MY_Model {

  public function listData($filter = []) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->select('user_info.*');
    $thisDb->select('acl.name as position_name');
    
    $thisDb->from('user_info');
    $thisDb->join('acl', 'acl.id = user_info.acl_id');
    $thisDb->where($filter);
    
    $query = $thisDb->get();
    return $query->result();
  }

  public function checkUsername($username, $id = "") {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->select('user_info.*');
    if ($id != "") {
        $thisDb->where('id !=', $id);
    }
    $thisDb->where('username', $username);
    $query = $thisDb->get('user_info');
    return $query->row();
  }

  public function checkRole($RoleId) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb
    ->select('acl.*')
    ->where('id', $RoleId)
    ->get('acl')->row();

    $detail_query = $thisDb
    ->where('parent_id', $query->id)
    ->get('acl_detail')->result();
    
    $query->detail = $detail_query ?? null;
    return $query;
  }

  public function checkPrivilege($username, $category, $action) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $this->query('
      SELECT *
      FROM user_info
      JOIN acl ON user_info.acl_id = acl.id
      JOIN acl_detail ON acl.id = acl_detail.parent_id
      WHERE user_info.username = :username
      AND acl_detail.mod_name = :category
      AND acl_detail.status >= :action
    ', [
      ":username" => $username,
      ":category" => $category,
      ":action" => $action,
    ]);

    return $query->row();
}
  
  public function insert($data) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->insert('user_info' , $data);
    return $query;
  }

  public function checkId($id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->select('user_info.*');
    $thisDb->where('id', $id);
    $query = $thisDb->get('user_info');
    return $query->row();
  }

  public function update($data , $id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where('id', $id);
    $query = $thisDb->update('user_info' , $data);
    return $query;
  }

  public function delete($id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where('id', $id);
    $query = $thisDb->delete('user_info');
    return $query;
  }

}

/* End of file UserDetail.php */

<?php
class MY_Model extends CI_Model{

  protected $db;
  private $sql;
  private $bind_marker;

  public $tablename;
  public $field;

  public function __construct() {
    $CI =& get_instance();
    $this->db = $CI->db;
    $this->bind_marker = $this->db->bind_marker;
    parent::__construct();

    $this->load->helper('function_helper');
    // $this->db->db_debug = false;
  }

  final protected function query($sql, $bind=false, $return_object = true){
    $this->sql = $sql;
    if(is_array($bind) and count($bind)>0){
      $bind = $this->process_bind($bind);
    }
    $query = $this->db->query($this->sql, $bind, $return_object);
    return $query;
  }

  private function process_bind($bind){
    $bindOrder = null;
    $bindList = null;

    $pattern = "/[^']:[A-Za-z0-9_]+[^']/";
    $preg = preg_match_all($pattern, $this->sql, $matches, PREG_OFFSET_CAPTURE);
    if($preg !== 0 and $preg !== false){
      foreach($matches[0] as $key=>$val){
        $bindOrder[$key] = trim($val[0]);
      }
      foreach($bindOrder as $field){
        $this->sql = str_replace($field, $this->bind_marker, $this->sql);
        $bindList[] = $bind[$field];
      }
    }else{
      $bindList = $bind;
    }

    return $bindList;
  }
  //=========================================================================================
  public function getAll($filter = [], $option = []) {
    if(!empty($filter["search"])) {
      $fields = $this->field;

      $this->db->group_start();
      foreach ($fields as $key => $field) {
        $this->db->or_like($field, $filter["search"]);
      }
      $this->db->group_end();
      unset($filter["search"]);
    }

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

		if(in_array("position", $this->field)) {
			$this->db->order_by("position", "ASC");
		}

    if(!empty($option["order_by"])) {
      $order = $option["order"] ?? 'ASC';
      $order_by = $option["order_by"];
      $this->db->order_by($order_by, $order);
    }

    return $this->db->get($this->tablename)->result_array();
  }
  //=========================================================================================
  public function getOne($filter = []) {
    $query = $this->db->where($filter)->limit(1)->get($this->tablename)->row();
    return (array) $query;
  }
  //=========================================================================================
  public function getLatest($column = "date_inserted desc", $filter = []) {
    $query = $this->db->where($filter)->limit(1)->order_by($column)->get($this->tablename)->row(); 
    return (array) $query;
  }
  //=========================================================================================
  public function insert($data) {
    $query = $this->db->insert($this->tablename , $data);
    return $this->db->insert_id();
  }
  //=========================================================================================
  public function insert_empty($data) {
    $query = $this->db->insert($this->tablename , []);
    return $this->db->insert_id();
  }
  //=========================================================================================
  public function insert_batch($data) {
		if(empty($data)) {
			return null;
		}
    $query = $this->db->insert_batch($this->tablename, $data, "id");

    $lastId = $this->db->insert_id();
    return range($lastId-count($data) , $lastId);
  }
  //=========================================================================================
  public function update($data, $id) {
    $this->db->where('id', $id);
    $query = $this->db->update($this->tablename , $data);
    return $query;
  }
  //=========================================================================================
  public function update_batch($data) {
    foreach ($data as $key2 => $value) {
      foreach ($value as $key => $field) {
        if(is_array($field)) {
          unset($data[$key2][$key]);
        }
      }
    }

    $query = $this->db->update_batch($this->tablename, $data, "id");
    return $query;
  }
  //=========================================================================================
  public function delete($filter) {
    if(empty($filter)) {
      return false;
    }

    foreach ($filter as $key => $value) {
      $this->db->where_in($key, $value);
    }
    $query = $this->db->delete($this->tablename);

    return $this->db->affected_rows() >= 1;
  }
  //=========================================================================================
  public function delete_batch($ids) {
    $this->db->where_in('id', $ids);
    $query = $this->db->delete($this->tablename);

    return $this->db->affected_rows();    
  }
  //=========================================================================================
  public function generate_code($head, $codeColumn) {
    $query = $this->getLatest();

    $string = isset($query[$codeColumn]) ? $query[$codeColumn] : null;
    $pattern = "/w*(\d{2})(\d{2})(\d{4})/";
    preg_match($pattern, $string, $matches);

    $current_year  = (int)substr(date("Y"), -2);
    $current_month = (int)date("m");

    $prev_year  = (!empty($matches) and isset($matches[1])) ? (int) $matches[1] : $current_year;
    $prev_month = (!empty($matches) and isset($matches[2])) ? (int) $matches[2] : $current_month;
    $prev_count = (!empty($matches) and isset($matches[3])) ? (int) $matches[3] : 0;

    $year = sprintf('%02s', $current_year); 
    $month = sprintf('%02s', $current_month); 
    $incrementCode = sprintf('%04s', $prev_count + 1);

    if($current_year > $prev_year or $current_month > $prev_month) {
      $incrementCode = '0000';
    } 

    $result = $head.$year.$month.$incrementCode;

    return $result;
  }
}

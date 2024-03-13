<?php
class MY_Model extends CI_Model{

  protected $db;
  private $sql;
  private $bind_marker;

  public function __construct() {
      $CI =& get_instance();
      $this->db = $CI->db;
      $this->bind_marker = $this->db->bind_marker;
      parent::__construct();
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
}
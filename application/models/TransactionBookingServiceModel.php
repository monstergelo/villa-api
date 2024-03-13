<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionBookingServiceModel extends CI_Model {
  public function __construct() {
    parent::__construct();

    $this->load->helper('function_helper');
  }

  public function getAll($filter = []) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->where($filter)->get('transaction_booking_service')->result(); 
    foreach ($query as $key => $value) {
        $booking_query = $thisDb
        ->where('id', $value->parent_id)
        ->limit(1)
        ->get('transaction_booking')->result();
        
        $value->parent = $booking_query[0] ?? null;
    }
    return $query;
  }

  public function getOne($id) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->where('id', $id)->limit(1)->get('transaction_booking_service')->result(); 
    foreach ($query as $key => $value) {
        $booking_query = $thisDb
        ->where('id', $value->parent_id)
        ->limit(1)
        ->get('transaction_booking')->result();
        
        $value->parent = $booking_query[0] ?? null;

        $service_query = $thisDb
        ->where('code', $value->service_code)
        ->limit(1)
        ->get('service')->result();
        
        $value->service = $service_query[0] ?? null;
    }

    return $query;
  }

  private function mapFilter($key, $value, $db) {
    if(empty($value)) {
      return ;
    }
    $arrayValue = is_array($value) ? $value : [$value];

    $db->group_start();
    foreach ($arrayValue as $v) {
      switch ($key) {
        case "yearmonth":
          $pattern = "/(\d{4})(\d{2})/";
          preg_match($pattern, $v, $matches);
          $year = $matches[1];
          $month = $matches[2];
          $db->where("transaction_date <", date('Y-m-d', strtotime('+1 month', strtotime("$year-$month-01"))));
          $db->where("transaction_date >", date('Y-m-d', strtotime('now', strtotime("$year-$month-01"))));
          break;
        case "service_name":
          $db->or_where("transaction_booking_service.service_name", $v);
          break;
        case "status":
          $db->or_where("transaction_booking.status", $v);
          break;
        default:
      }
    }
    $db->group_end();
  }

  public function getSearch($filter = []) {
    $thisDb = $this->load->database('default', TRUE);

    foreach ($filter as $key => $values) {
      $this->mapFilter($key, $values, $thisDb);
    } 
    $query = $thisDb
    ->join('transaction_booking', 'transaction_booking.id = transaction_booking_service.parent_id')
    ->join('service', 'service.code = transaction_booking_service.service_code')
    ->select('transaction_no')
    ->select('transaction_date')
    ->select('guest_name')
    ->select('room_no')
    ->select('service_name')
    ->select('qty')
    ->select('price')
    ->select('transaction_booking.status as status')
    ->get('transaction_booking_service')->result(); 

    return $query;
  }

  public function getOneFromRoom($room, $service_code) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb
    ->limit(1)
    ->query('
        SELECT tbs.* 
        FROM transaction_booking_service tbs
        JOIN transaction_booking tb ON tb.id = tbs.parent_id
        WHERE tb.room_no = ?
        AND tb.status = 0
        AND tbs.service_code = ?
    ', [$room, $service_code])
    ->result(); 

    return $query;
  }
  
  public function insert($data) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->insert('transaction_booking_service' , array_merge($data, generate_date_column()));
    return $query;
  }

  public function insert_batch($data) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->insert_batch(
      'transaction_booking_service', 
      array_map(
        function ($value) { return array_merge($value, generate_date_column()); },
        $data
      )
    );
    return $query;
  }

  public function update($data , $id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where('id', $id);
    $query = $thisDb->update('transaction_booking_service' , array_merge($data, generate_update_date_column()));
    return $query;
  }

  public function update_batch($data) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->update_batch(
      'transaction_booking_service' , 
      array_map(
        function ($value) { return array_merge($value, generate_update_date_column()); },
        $data
      ),
      "id"
    );
    return $query;
  }

  public function delete($id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where('id', $id);
    $query = $thisDb->delete('transaction_booking_service');

    if ( $thisDb->affected_rows() == '1' ) {
        return TRUE;
    }
    else {
        return FALSE;
    }
  }

  public function delete_batch($ids) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where_in('id', $ids);
    $query = $thisDb->delete('transaction_booking_service');

    return $thisDb->affected_rows();    
  }

  public function checkUnique($val) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb
    ->where('transaction_no', $val)
    ->limit(1)
    ->get('transaction_booking_service')->result();

    return $query;
}
}

/* End of file TransactionBookingServiceModel.php */

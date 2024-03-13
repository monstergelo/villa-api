<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TransactionBookingModel extends CI_Model {
  public function __construct() {
    parent::__construct();

    $this->load->helper('function_helper');
  }

  public function getAll() {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->get('transaction_booking')->result();
    foreach ($query as $key => $value) {
      $service_query = $thisDb
      ->where('parent_id', $value->id)
      ->get('transaction_booking_service')->result();
      
      $value->service = $service_query;
    }
    return $query;
  }

  private function mapFilter($key, $value, $db) {
    $arrayValue = is_array($value) ? $value : [$value];

    $db->group_start();
    foreach ($arrayValue as $v) {
      switch ($key) {
        case "service_name":
          $db->or_where("tbs.service_name", $v);
          break;
        case "status":
          $db->or_where("tb.status", $v);
          break;
        default:
      }
    }
    $db->group_end();
  }

  public function getSearch($filter) {
    $db = $this->load->database('default', TRUE);

    $query = $db
    ->select('GROUP_CONCAT(DISTINCT service_name SEPARATOR ",") AS service_type')
    ->select("tb.*")
    ->from("transaction_booking tb")
    ->join("transaction_booking_service tbs", "tbs.parent_id = tb.id", "left")
    ->group_by("tb.id");

    foreach ($filter as $key => $values) {
      $this->mapFilter($key, $values, $query);
    }

    return $query->get()->result();
  }

  public function getOne($id) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->where('id', $id)->limit(1)->get('transaction_booking')->result();
    foreach ($query as $key => $value) {
      $booking_service_query = $thisDb
      ->where('parent_id', $value->id)
      ->get('transaction_booking_service')->result();

      foreach ($booking_service_query as $booking_value) {
        $service_query = $thisDb
        ->where('code', $booking_value->service_code)
        ->get('service')->result();

        if(!empty($service_query[0])) {
          $image_query = $thisDb
          ->where('parent_id', $service_query[0]->id)
          ->get('service_image')->result();

          $service_query[0]->image = $image_query;
        }
        $booking_value->service = $service_query[0] ?? null;
      }
      
      $value->booking_service = $booking_service_query;
    }
    return $query[0] ?? null;
  }

  public function getOneFromRoom($roomNo) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->query('
      SELECT 
        transaction_booking.*
      FROM transaction_booking
      JOIN transaction_room ON transaction_room.room_no = transaction_booking.room_no
      WHERE cast(transaction_booking.transaction_date AS DATETIME) > cast(transaction_room.check_in AS DATETIME)
      AND transaction_booking.status = 0
      AND transaction_room.room_no = ?
      AND transaction_room.is_void = 0
      ORDER BY transaction_no DESC
      LIMIT 1
    ', [$roomNo])->result();

    foreach ($query as $key => $value) {
      $booking_service_query = $thisDb
      ->where('parent_id', $value->id)
      ->get('transaction_booking_service')->result();

      foreach ($booking_service_query as $booking_value) {
        $service_query = $thisDb
        ->where('code', $booking_value->service_code)
        ->get('service')->result();

        if(!empty($service_query[0])) {
          $image_query = $thisDb
          ->where('parent_id', $service_query[0]->id)
          ->get('service_image')->result();

          $service_query[0]->image = $image_query;
        }
        $booking_value->service = $service_query[0] ?? null;
      }
      
      $value->booking_service = $booking_service_query;
    }

    return $query[0] ?? null;
  }

  public function getAllFromRoom($roomNo) {
    $thisDb = $this->load->database('default', TRUE);
    $query = $thisDb->query('
      SELECT 
        transaction_booking.*
      FROM transaction_booking
      JOIN transaction_room ON transaction_room.room_no = transaction_booking.room_no
      WHERE cast(transaction_booking.transaction_date AS DATETIME) > cast(transaction_room.check_in AS DATETIME)
      AND transaction_room.is_void = 0
      AND transaction_room.room_no = ?
      ORDER BY transaction_no DESC
    ', [$roomNo])->result();

    foreach ($query as $key => $value) {
      $booking_service_query = $thisDb
      ->where('parent_id', $value->id)
      ->get('transaction_booking_service')->result();

      foreach ($booking_service_query as $booking_value) {
        $service_query = $thisDb
        ->where('code', $booking_value->service_code)
        ->get('service')->result();

        if(!empty($service_query[0])) {
          $image_query = $thisDb
          ->where('parent_id', $service_query[0]->id)
          ->get('service_image')->result();

          $service_query[0]->image = $image_query;
        }
        
        $booking_value->service = $service_query[0] ?? null;
      }
      
      $value->booking_service = $booking_service_query;
    }

    return $query;
  }
  
  public function insert($data) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->insert('transaction_booking', array_merge($data, generate_date_column()));
    return $thisDb->insert_id();
  }

  public function update($data , $id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where('id', $id);
    $query = $thisDb->update('transaction_booking' , array_merge($data, generate_update_date_column()));
    return $query;
  }

  public function delete($id) {
    $thisDb = $this->load->database('default', TRUE);

    $thisDb->where('id', $id);
    $query = $thisDb->delete('transaction_booking');

    if ( $thisDb->affected_rows() == '1' ) {
      return TRUE;
    }
    else {
      return FALSE;
    }
  }

  public function checkUnique($val) {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb
    ->where('transaction_no', $val)
    ->limit(1)
    ->get('transaction_booking')->result();

    return $query;
  }

  public function getTransactionNumber() {
    $thisDb = $this->load->database('default', TRUE);

    $query = $thisDb->query("
      SELECT transaction_no
      FROM transaction_booking
      ORDER BY date_inserted DESC
      LIMIT 1    
    ")->row();

    $string = $query->transaction_no;
    $pattern = "/LO\/SI\/(\d{2})(\d{2})(\d+)/";
    preg_match($pattern, $string, $matches);

    $head = "LO/SI/";
    $current_year  = (int)substr(date("Y"), -2);
    $current_month = (int)date("m");

    $prev_year  = !empty($matches) ? (int) $matches[1] : $current_year;
    $prev_month = !empty($matches) ? (int) $matches[2] : $current_month;
    $prev_count = !empty($matches) ? (int) $matches[3] : 0;

    $year = sprintf('%02s', $current_year); 
    $month = sprintf('%02s', $current_month); 
    $incrementCode = sprintf('%04s', $prev_count + 1);

    if($current_year > $prev_year or $current_month > $prev_month) {
      $incrementCode = '0000';
    } 

    return $head.$year.$month.$incrementCode;
  }
}

/* End of file TransactionBookingModel.php */

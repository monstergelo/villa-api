<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chat_log extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('ChatLogModel');
    $this->load->model('VillaModel');
    $this->load->model('TransactionMaintenanceModel');
    $this->model = $this->ChatLogModel;

    $this->relation = [
      [
        "name"  => "villa",
        "model" => $this->VillaModel,
        "type"  => "single",
        "from"  => "code",
        "to"    => "villa_code",
        "relation" => [],
        "cascade_delete" => false,
      ],
      [
        "name"  => "transaction_maintenance",
        "model" => $this->TransactionMaintenanceModel,
        "type"  => "single",
        "from"  => "transaction_no",
        "to"    => "maintenance_no",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [
      "dir_image" => null,
    ];

    $this->params = [
      "create" => [
        "department" => null,
        "villa_code" => null,
        "maintenance_no" => null,
        "comment" => null,
      ]
    ];
	}

  protected function authorize($apps_name = "") {
    return true;
  }
  
  public function test() {

    return $this->output
      ->set_status_header(202)
      ->set_content_type('application/json')
      ->set_output(json_encode("wawawu"));
  }

//===================================================================================================
  private function _send_message($id, $progress, $postData) {
    $filter = $postData; $filter = filter_null($filter);
    $list = $this->_list($filter);
    $message = array_map(function($item) {return [
      "dir_image" => $item["dir_image"],
      "comment" => $item["comment"],
    ];}, $list);
    echo "id: $id" . PHP_EOL;
    echo "data: " . json_encode($message) . PHP_EOL;
    echo PHP_EOL;
    ob_flush();
    flush();
  }

  public function _sse($postData) {
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('Connection: keep-alive');
    set_time_limit(0);

    $i = 0;
    while(true) {
      $this->_send_message($i, $i * 10, $postData);
      $i = $i+1;
      sleep(1);
    }
  }
  public function sse() {
    $postData = !empty($_GET) ? $_GET : json_decode(file_get_contents('php://input'), true);

    $this->_sse($postData);
  }
    
}


//======================================================================
// CONTOH
//======================================================================
// $this->relation = [
//   [
//     "name"  => "service_description",
//     "model" => $this->ServiceDescriptionModel,
//     "type"  => "many",
//     "from"  => "service_id",
//     "to"    => "id",
//     "relation" => [],
//     "cascade_delete" => false,
//   ],
//   [
//     "name"  => "service_image",
//     "model" => $this->ServiceImageModel,
//     "type"  => "many",
//     "from"  => "service_id",
//     "to"    => "id",
//     "relation" => [],
//     "cascade_delete" => false,
//   ],
// ];

// $this->params = [
//   "list" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "create" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "update" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ],
//   "detail" => [
//     "code" => null,
//     "name" => null,
//     "content" => null,
//     "dir_thumbnail" => null,
//     "status" => null,
//     "service_description" => null,
//     "service_image" => null,
//   ]
// ];

// $this->file = [
//   "dir_image" => null
// ];

/* End of file Villa.php */
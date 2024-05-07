<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chat_log extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('ChatLogModel'); 
    $this->model = $this->ChatLogModel;

    $this->relation = [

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
      ],
      "list" => [
        "dir_image" => null,
        "comment" => null,
        "date_inserted" => null,
        "pic" => null,
      ]
    ];
	}
  
  public function test() {
    $result = $this->get_username();
    return $this->output
      ->set_status_header(202)
      ->set_content_type('application/json')
      ->set_output(json_encode($result));
  }

//===================================================================================================
  protected function authorize($apps_name = "") {
    return true;
  }

  protected function get_username() {
    try {
      $bearer = $this->input->get_request_header('Authorization');
      $token  = str_replace('Bearer ', '', $bearer);

      $resultAPIToken = $this->ApiToken->authenticate($token, 'web');
      $username = '';
      if (!empty($resultAPIToken)) {
        $username = $resultAPIToken->pic;
      } else {
        $resultAPIToken = $this->ApiToken->authenticate($token);
        $username = isset($resultAPIToken->pic) ? $resultAPIToken->username : "";
      }

      return $username;
    } catch (Exception $e) {
      $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(array(
        "status" => 0,
        "message" => "AN ERROR HAS OCCURRED IN THE SYSTEM"
      )));

      return "";
    }
  }
//===================================================================================================
  private function _send_message($id, $postData) {
    $filter = $postData; $filter = filter_null($filter);
    $option = [
      "limit"    => 20,
      "order_by" => "date_inserted",
      "order"    => "DESC"
    ];

    $list = $this->_list($filter, $option);
    $message = array_map(function($item) {return [
      "dir_image" => $item["dir_image"],
      "comment" => $item["comment"],
      "created_date" => $item["date_inserted"],
      "sender" => $item["pic"] ?? 'guest',
    ];}, $list);
    
    echo "id: " . $id . PHP_EOL;
    echo "data: " . json_encode($message) . PHP_EOL;
    echo PHP_EOL;
    ob_flush();
    flush();
  }

  public function _sse($postData) {
    header('Content-Type: text/event-stream');
    header('Cache-Control: no-cache');
    header('Connection: keep-alive');
    // header('Access-Control-Allow-Origin: *'); //for allow any domain, insecure
    // header('Access-Control-Allow-Headers: *'); //for allow any headers, insecure
    // header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE'); //method allowed
    set_time_limit(0);

    $i = 0;
    while(true) {
      $this->_send_message($i, $postData);
      $i++;
      sleep(3);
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
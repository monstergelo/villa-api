<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_checkout extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

		$this->load->model('TransactionCheckoutDetailModel');
		$this->load->model('TransactionCheckoutModel');
		$this->load->model('TransactionVillaModel');
    $this->model = $this->TransactionCheckoutModel;

    $this->relation = [
			[
        "name"  => "transaction_checkout_detail",
        "model" => $this->TransactionCheckoutDetailModel,
        "type"  => "many",
        "from"  => "transaction_id",
        "to"    => "transaction_no",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "detail" => [
        "transaction_no" => null,
				"transaction_date" => null,
				"villa_code" => null,
				"villa_name" => null,
				"guest_email" => null,
				"guest_name" => null,
				"check_in" => null,
				"check_out" => null,
				"cost" => null,
				"deposit" => null,
				"status" => null,
				"notes" => null,
				"transaction_checkout_detail" => null,
      ]
    ];
	}

  public function _list($postData, $option){
    $list = parent::_list($postData, $option);
    $email_list = array_column($list, "guest_email");

    $guest = $this->TransactionVillaModel->getAll(["guest_email" => $email_list]);
    $guest = array_column($guest, null, "guest_email");

    foreach ($list as $key => &$value) {
      $email = $value["guest_email"];
      $value["guest_phone_number"] = !empty($guest[$email]) ? $guest[$email]["guest_phone_number"] : "";
    }

    return $list;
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

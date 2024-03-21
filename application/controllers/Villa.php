<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('VillaModel');
    $this->name = "villa";
    $this->model = $this->VillaModel;

    $this->relation = [

    ];

    $this->file = [

    ];

    $this->params = [
      "create" => [
        "code"              => null, 
        "name"              => null, 
        "title"             => null, 
        "short_description" => null, 
        "description"       => null, 
        "province"          => null, 
        "district"          => null, 
        "geolocation_name"  => null, 
        "geolocation"       => null, 
        "price"             => null, 
        "status"            => 1, 
        "ref_ota_id"        => null
      ]
    ];
	}

  public function _create($postData) {
    $code = $this->_generate_code("v", "code");
    $postData["code"] = $code;

    return parent::_create($postData);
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

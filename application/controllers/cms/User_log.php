<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_log extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('UserLogModel');
    $this->load->model('UserInfoModel');
    $this->model = $this->UserLogModel;

    $this->relation = [
			[
				"name"  => "user_info",
				"model" => $this->UserInfoModel,
				"type"  => "one",
				"from"  => "username",
				"to"    => "username",
				"relation" => [],
				"cascade_delete" => false,
			],
    ];

    $this->file = [

    ];

    $this->params = [

    ];
	}

	public function _list($postData = [], $option = []) {
		$list = parent::_list($postData, $option);
		$user_info = $this->UserInfoModel->getAll();
		$user_info = array_column($user_info, "employee_name", "username");
		
		$list = array_map(function($item) use($user_info){
			$command = explode("/",$item["endpoint"]);
			$command = array_reverse($command);
			$description = str_replace("\"","",$item["request_body"]);
			$description = str_replace("{postData:","",$description);
			$description = substr($description, 0, -1);

			return [
				"id" => $item["id"],
				"date_transaction" => $item["date_transaction"],
				"username" => $item["username"],
				"fullname" => coalesce($user_info[$item["username"]], ''),
				"command" => $command[0],
				"menu" => $command[1],
				"description" => $description,
			];
		}, $list);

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

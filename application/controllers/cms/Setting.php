<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->model('SettingModel');
    $this->model = $this->SettingModel;

    $this->relation = [

    ];

    $this->file = [

    ];

    $this->params = [
      
    ];
	}

  public function _create($postData)
	{
    $postData['pic'] = $this->get_username();
    $model_field = array_to_associative($this->model->field);

    // check required fields 
    $fields = $this->params["create"] ?? $model_field;
    foreach ($fields as $key => $value) {
      if (!isset($postData[$key]) OR ($postData[$key] == '' AND $postData[$key] != '0')) {
        $errors[$key] = "Please Input $key!";
      }
    }

    if (!empty($errors)) {
      $e = new Exception('Validation error');
      $e->errors = $errors;
      throw $e;
    }

    //check if exist
    $entry = $this->model->getOne(["parameter" => $postData["parameter"]]);
    $data = fill_array_keys($postData, $this->params["create"] ?? $model_field, ["pic"]);
    $data = filter_array($data);
    $transaction = null;

    if(empty($entry)) {
      // insert data
      $transaction = $this->model->insert($data);

      if(empty($transaction)) {
        throw new Exception("Insert failed");
      }
    } else {
      // insert data
      $transaction = $this->model->update($data, $entry["id"]);

      if(empty($transaction)) {
        throw new Exception("Insert failed");
      }
    }

    
    return $transaction;
  }

  public function upload() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);

    //upload and fill route to postData
    $upload = [];
    foreach ($_FILES as $filename => $value) {
      $uploaded = $this->uploadimage($this->model->tablename , $filename);
      if(!isset($uploaded["err"]["file_name"])) {
        return $this->output->set_status_header(404)->set_content_type('application/json')->set_output(json_encode(array(
          "status" => 0,
          "message" => "upload failed"
        )));
      }

      $postData[$filename] = "upload/".$this->model->tablename."/".$uploaded["err"]["file_name"];
    }
    
    $result = $this->FunctionWrapper(array($this, "_create"), [
      "postData" => $postData
    ]);

    return $result;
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

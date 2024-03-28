<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_inventory_adjustment extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('VillaPolicyModel');
    $this->load->model('VillaInventoryModel');
    $this->model = $this->VillaInventoryModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->file = [
    
    ];

    $this->relation = [
     
    ];

    $this->params = [
      
    ];
	}

  // public function _list($postData){
  //   throw new Exception("error dari inventory");

  //   parent::_list($postData);
  // }
}
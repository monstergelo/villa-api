<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_inventory_adjustment_detail extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('VillaPolicyModel');
    $this->load->model('VillaInventoryAdjustmentDetailModel');
    $this->model = $this->VillaInventoryAdjustmentDetailModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->file = [
    
    ];

    $this->relation = [
     
    ];

    $this->params = [
      
    ];
	}

  // public function _create($postData){
  //   $postData['date_transaction'] = date('Y-m-d h:i:s');
  //   $head = "voc";
  //   $postData['voucher_no'] = $this->_generate_code($head , 'voucher_no');
    
  //   return 
  //   parent::_create($postData);
  // }
}
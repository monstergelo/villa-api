<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Villa_inventory_adjustment extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->helper('function_helper');
    $this->load->model('VillaPolicyModel');
    $this->load->model('VillaInventoryAdjustmentDetailModel');
    $this->load->model('VillaInventoryAdjustmentModel');
    $this->model = $this->VillaInventoryAdjustmentModel;
    $this->model_field = array_to_associative($this->model->field);

    $this->file = [
    
    ];

    $this->relation = [
      [
        "name"  => "villa_adjustment_detail",
        "model" => $this->VillaInventoryAdjustmentDetailModel,
        "type"  => "many",
        "from"  => "parent_id",
        "to"    => "id",
        "relation" => [],
        "cascade_delete" => false,
      ],
    ];

    $this->params = [
      "list" => [
        "voucher_no" => null,
        "date_transaction" => null,
        "villa_code" => null,
        "villa_name" => null,
        "notes" => null,
        "status" => null,
        "villa_adjustment_detail" => null
      ],
      "detail" => [
        "voucher_no" => null,
        "date_transaction" => null,
        "villa_code" => null,
        "villa_name" => null,
        "notes" => null,
        "status" => null,
        "villa_adjustment_detail" => null
      ]
    ];
	}

  public function _create($postData){
    $postData['date_transaction'] = date('Y-m-d h:i:s');
    $head = "voc";
    $postData['voucher_no'] = $this->_generate_code($head , 'voucher_no');
    
    return 
    parent::_create($postData);
  }
}
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Merchant extends MY_Controller {
	public function __construct()
	{
		parent::__construct();

    $this->load->library('mailer');
    $this->load->model('TransactionMerchantProductModel');
    $this->load->model('MerchantModel');
    $this->load->model('MerchantProductModel');
    $this->load->model('ApiUserAuthentication');
    $this->model = $this->MerchantModel;
    $this->app_name = "Merchant";

    $this->relation = [
      [
        "name"  => "transaction_merchant_product",
        "model" => $this->TransactionMerchantProductModel,
        "type"  => "many",
        "from"  => "merchant_code",
        "to"    => "code",
        "relation" => [
          [
            "name"  => "merchant_product",
            "model" => $this->MerchantProductModel,
            "type"  => "one",
            "from"  => "code",
            "to"    => "code",
            "relation" => [],
            "cascade_delete" => false,
          ],
        ],
        "cascade_delete" => false,
      ],
    ];

    $this->file = [

    ];

    $this->params = [
      "list" => [
        "code" => null,
        "name" => null,
        "address" => null,
        "province" => null,
        "district" => null,
        "email" => null,
        "phone" => null,
        "owner_name" => null,
        "wa" => null,
        "geolocation" => null,
        "status" => null,
        "username" => null,
        "product_count" => null,
        "notes" => null,
      ],
      "detail" => [
        "code" => null,
        "name" => null,
        "address" => null,
        "province" => null,
        "district" => null,
        "email" => null,
        "phone" => null,
        "owner_name" => null,
        "wa" => null,
        "geolocation" => null,
        "status" => null,
        "username" => null,
        "notes" => null,
        "transaction_merchant_product" => null,
      ]
    ];
	}

//==================================================================
  public function login() {

    $username = isset($_SERVER['PHP_AUTH_USER']) ? $_SERVER['PHP_AUTH_USER'] : '';
    $password = isset($_SERVER['PHP_AUTH_PW']) ? $_SERVER['PHP_AUTH_PW'] : '';

    $check = $this->ApiUserAuthentication->merchantAuthenticate($username, md5($password));

    if (!empty($check)) {
      if ($this->input->method() == 'post') { 
        $user_info = $this->generateToken($username); 


        $this->output
          ->set_content_type('application/json')
          ->set_output(json_encode(array(
            "status" => 1,
            "username" => $username,
            "merhant_id" => $user_info->id,
            "name" => $check->name,
            "email" => $check->email,
            "token" => $user_info->token,
            "expired_at" => strtotime(date('Y-m-d H:i:s', strtotime('+1 month'))),
            'dir_image' => "https://randomuser.me/api/portraits/men/4.jpg"
        )));
      }
      else {
        $this->output
          ->set_status_header(404)
          ->set_content_type('application/json')
          ->set_output(json_encode(array(
            "status" => 0,
            "message" => "URL NOT FOUND"
          )));
      }
    } else {
      $this->output
      ->set_status_header(401)
      ->set_content_type('application/json')
      ->set_output(json_encode(array(
        "status" => 0,
        "message" => "USERNAME ATAU PASSWORD SALAH"
      )));
    }
  }
//==================================================================
  public function _logout() {
    $login_info = $this->get_merchant();
    $deleted = $this->ApiToken->delete(["id" => $login_info["id"]]);

    return [
      "data" => "deleted",
      "additional" => [
        "message" => "successfully logged-out"
      ]
    ];
  }
  public function logout() {
    $result = $this->FunctionWrapper(array($this, "_logout"), []);

    return $result;
  }
//==================================================================
  private function generateToken($username) 
  {
    $employee_code = '';
    $employee_name = '';
    $user_role = '';
    $user_info     = $this->ApiUserAuthentication->selectInfoMerchant($username);


    if (empty($user_info)) {
      $this->output
        ->set_status_header(401)
        ->set_content_type('application/json')
        ->set_output(json_encode(array(
            "status" => 0,
            "message" => "USERNAME TIDAK TERDAFTAR"
        )));
    } else {
      $token = openssl_random_pseudo_bytes(16);
      $token = bin2hex($token);

      $data = array(
        'apps_name' => 'Merchant',
        'user_type' => $user_info->code,
        'username' => $username,
        'token' => $token,
        'date_expired' => date('Y-m-d H:i:s', strtotime('+1 month')),
        'date_inserted' => date('Y-m-d H:i:s'),
        'date_last_updated' => date('Y-m-d H:i:s'),
      );
      $this->ApiToken->insert_command($data);

      $user_info->token = $token;
      return $user_info;
    }
  }
//==================================================================
  protected function get_merchant() {
    $bearer = $this->input->get_request_header('Authorization');
    $token  = str_replace('Bearer ', '', $bearer);

    $resultAPIToken = $this->ApiToken->authenticate($token, 'Merchant'); 
    if(empty($resultAPIToken)) {
      throw new Exception("Login credential missing");
    }

    return (array) $resultAPIToken;
  }
  //==================================================================
  public function register() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $postData["code"] = $this->_generate_code("MB", "code");
    $postData["password"] = md5($postData["password"]);
    $postData["status"] = !empty($postData["status"]) ? $postData["status"] : '1';
    
    $_POST = $postData;
    $result = parent::create();
    $output = $this->output->get_output();
    $output = (array) json_decode($output);
    $output = $output + ["message" => "Successfully create account!"];

    $this->output->set_output(json_encode($output));
    return $result; 
  }
//==================================================================
  public function update() {
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    if(!empty($postData["password"])) {
      $postData["password"] = md5($postData["password"]);
    }
    
    $_POST = $postData;
    $result = parent::update();
    $output = $this->output->get_output();
    $output = (array) json_decode($output);
    $output = $output + ["message" => "Successfully change password!"];

    return $result;
  }
//==================================================================
  public function _getFilter() {
    $region = $this->model->getRegion();
    $region = array_map(function($item) {
      return [
        "region" => $item["province"],
        "cities" => explode(",",$item["district"])
      ];
    }, $region);

    $city = $this->model->getCity();
    $city = array_map(function($item) {
      return [
        "abjad" => $item["head"],
        "city" => explode(",",$item["district"])
      ];
    }, $city);
    
    return [
      "regionalFilterList" => $region,
      "cityFilterList" => $city,
    ];
  }

  public function getFilter(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $result = $this->FunctionWrapper(array($this, "_getFilter"), [
      "postData" => $postData
    ]);

    return $result;
  }
//==================================================================
  public function forget_password(){
    $postData = !empty($_POST) ? $_POST : json_decode(file_get_contents('php://input'), true);
    $merchant = $this->MerchantModel->getOne(["email" => $postData["email"]]);

    if(empty($merchant)) {
      return $this->output->set_output(json_encode("Email tidak ditemukan di sistem"));
    }
    $token = base64_encode(json_encode(["id" => $merchant["id"]]));
    $base = "https://staging.izzibook.co.id/backend";
    $link = "/api-nuswapada/vendor/merchant/email_redirect/$token";
    $url = $base.$link;
    
    $mail = $this->mailer->load();

    $mail->isSMTP();                                   
    $mail->Host = "nuswapada.com";
    $mail->SMTPAuth = true;                            
    $mail->Username = "admin@nuswapada.com";                 
    $mail->Password = "X1vxrR8N?deT";                           
    $mail->SMTPSecure = "ssl";                           
    $mail->Port = 465;                                   

    $mail->From = "admin@nuswapada.com";
    $mail->FromName = "Nuswapada Admin";

    $mail->addAddress($merchant["email"], $merchant["owner_name"]);
    $mail->isHTML(true);

    $mail->Subject = "Nuswapada Password Reset";
    $mail->Body = '<a href="'.$url.'">reset password</a>';
    
    if(!$mail->send()) {
      echo "Mailer Error: " . $mail->ErrorInfo;
    } else {
      $this->output->set_status_header(200)->set_content_type('application/json')->set_output(json_encode(array(
        "status" => 1,
        "message" => "Successfully forget password. Please check your email!"
      )));
    }
  }

  public function email_redirect($token){
    $data["url"] = "nuswapada-icatalog://ResetPassword?token=$token";
    $this->load->view('redirect', $data);
  }
//==================================================================
  public function _get_user() {
    $login = $this->get_merchant();
    $merchant = $this->MerchantModel->getOne(["code" => $login["user_type"]]);
    unset($merchant["password"]);
    unset($merchant["date_inserted"]);
    unset($merchant["date_last_updated"]);
    unset($merchant["pic"]);

    return $merchant;
  }
  public function get_user() {
    $result = $this->FunctionWrapper(array($this, "_get_user"), []);

    return $result;
  }
//==================================================================
  protected function authorize($apps_name = "") {
    return true;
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
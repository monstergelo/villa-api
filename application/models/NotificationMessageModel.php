<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'third_party\google-api-php-client\vendor\autoload.php';

class NotificationMessageModel extends MY_Model {
  public $tablename = 'notification_message';
  public $field = [
    "user_id",
    "user_type",
    "token",
  ];

  public function pushMessage($data) {
    $insert = parent::insert($data);
    $this->sendMessage($data["user_id"], $data["user_type"]);

    return $insert;
  }

  public function sendMessage($user_id, $user_type){
    $this->load->model('NotificationTokenModel');
    $apiurl = 'https://fcm.googleapis.com/v1/projects/nuswapada-5eca2/messages:send';   //replace "your-project-id" with...your project ID
    $access_token = 'ya29.c.c0AY_VpZiBxs286GCjkayIT4IJ9g4z9BVteiPtLI-PKaK_9a-xUhoEfP8ybOtThJydJH81X79EaEsvJjhnHakcmy2235p7h9CtAWQ3aTSRByF6X538_gRvz6ezcWCeW_XPdxsJZhmXdrsKHrIwf9IJQWXnHfVc6UqSs9XFn-gDC8twLu0iM8IuEdtZSoqEk29TEvIZxGPWnkLCQNX325ywc-7dLLvMjo5iSGWHHhvy39gZSFFQC34GXxewwYoqiHrTO7_223yYqh3gVW9hUhfeFtbYKwKYwSvjZQBcyg6RTyhqOGnO6-45_sBa8PLR2AW3CuS1DsRgn0X6Z5zFpUj-VrE8pTfX04807VaveSEIlI5rkUSIxmcYaJQAG385K0dxy6l7niI2xWerXhv_J3I8olf_03b7g6ishJYk9l8xoWhzh4Z938JzY-oyBJYZylssz8j1ObV9SIQgv2iWtjM8io94x3Q77rWvmd2h0Vfcb8gqb2o-2U2h4n_4sMqnO5tnivFBF_mOpjuIaqM0pynh9IhMlrIft3a9dFORchsrJyZayat09V89kZuj5d206n81f1rl2Olz7UMUlfqSBZkh_h59gX_ldY4ig8tFadzedUVwq_W1tXdv1RO-ovRFZh7dofF00xaYZsq6dRrVBhgtkpX6Ii_MI6eqp08cUZaOOfmy8mkuUmJ_fW1S4pog3Oe84VWFl383arkJ0FfFcFQk6M9a1cQFw344kQ6X_aS005yambx5_j1yq3VYlow_0bm_pMwXmB5y3Y3Of5iMJ3sxUQkI18_-mukM5XdQYeqsIQQZZx7j29ew_f901ankpmYMb2FdQod7hW_c25RVmrXYaB3FUngO0dfsmu6bIbi1efsOk451oZVvd4ze_y0aun81M2BwWz0Xc6douMOJWsInfUtyWnZXSJOJFlhz4bRM3x-7kZ7ZZQMROXpmu1jUe0jhJn0zklpsOJIcsmb2no7n8SVM2Mimw8aRFwbtVfpVXuIbI2Ico39pqeF';

    $notification_token = $this->NotificationTokenModel->getOne(["user_id" => $user_id, "user_type" => $user_type]);
    $notification_messages = parent::getAll(["user_id" => $user_id, "user_type" => $user_type, "status" => 1]);

    if(empty($notification_token)) {
      return false;
    }

    foreach ($notification_messages as $key => $value) {
      $headers = [
        'Authorization: Bearer ' . $access_token,
        'Content-Type: application/json'
      ];
     
      //The $in_app_module array above can be empty - I use this to send variables in to my app when it is opened, so the user sees a popup module with the message additional to the generic task tray notification.
     
       $message = [
        'message' => [
          'token' => $notification_token["token"],
          'notification'  => [
            'title' => $value["title"],
            'body'  => $value["body"],
          ],
          'data'          => json_decode($value["data"])
        ],
      ];
     
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $apiurl);
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
    
      $result = curl_exec($ch);
     
      if ($result === FALSE) {
        //Failed
        die('Curl failed: ' . curl_error($ch));
      } else {
        parent::update(["status" => 0], $value["id"]);
      }
     
      curl_close($ch);
    }
    
    return true;
  }
}

/* End of file VillaModel.php */

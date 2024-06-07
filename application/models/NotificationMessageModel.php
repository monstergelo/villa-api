<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'third_party/google-api-php-client/vendor/autoload.php';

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
//=================================================================================
  public function chat_push($data) {
    $this->load->model('NotificationTokenModel');

    $apiurl = 'https://fcm.googleapis.com/v1/projects/nuswapada-5eca2/messages:send';   //replace "your-project-id" with...your project ID
    $access_token = $this->NotificationTokenModel->generate_token();
    $recipient = $this->NotificationTokenModel->get_chat_member($data);

    foreach ($recipient as $key => $r) {
      $device_token = $r["token"];

      $headers = [
        'Authorization: Bearer '. $access_token,
        'Content-Type: application/json'
      ];
      
      //The $in_app_module array above can be empty - I use this to send variables in to my app when it is opened, so the user sees a popup module with the message additional to the generic task tray notification.
      $groupchat = $data["department"];
      $username = $data["username"];
      $message_notes = $data["comment"];
      $message = [
        'message' => [
          'token' => $device_token,
          'notification'  => [
            'title' => "New message from $groupchat",
            'body'  => "$username: $message_notes",
          ],
        ],
      ];

      if($data["user_type"] == '1') {
        $message["message"]["data"] = [
          "type" => "chat",
          "department" => $data["department"],
          "villa_code" => $data["villa_code"],
          "maintenance_no" => $data["maintenance_no"],
        ];
      }

      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $apiurl);
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
    ;
    
      $result = curl_exec($ch);

      if ($result === FALSE) {
        //Failed
        die('Curl failed: ' . curl_error($ch));
      } 
      
      curl_close($ch);
    }
    
    return $result;
  }
//=================================================================================
  public function guest_chat_push($data) {
    $this->load->model('NotificationTokenModel');

    $apiurl = 'https://fcm.googleapis.com/v1/projects/nuswapada-5eca2/messages:send';   //replace "your-project-id" with...your project ID
    $access_token = $this->NotificationTokenModel->generate_token();
    $recipient = $this->NotificationTokenModel->get_guest_chat_member($data);

    foreach ($recipient as $key => $r) {
      $device_token = $r["token"];

      $headers = [
        'Authorization: Bearer '. $access_token,
        'Content-Type: application/json'
      ];
      
      //The $in_app_module array above can be empty - I use this to send variables in to my app when it is opened, so the user sees a popup module with the message additional to the generic task tray notification.
      $groupchat = $data["transaction_id"];
      $username = $data["username"];
      $message_notes = $data["comment"];
      $message = [
        'message' => [
          'token' => $device_token,
          'notification'  => [
            'title' => "New message from $groupchat",
            'body'  => "$username: $message_notes",
          ],
        ],
      ];

      $message["message"]["data"] = [
        "type" => "chat",
        "transaction_id" => $data["transaction_id"],
      ];

      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $apiurl);
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
    ;
    
      $result = curl_exec($ch);

      if ($result === FALSE) {
        //Failed
        die('Curl failed: ' . curl_error($ch));
      } 
      
      curl_close($ch);
    }
    
    return $result;
  }
}

/* End of file VillaModel.php */

// public function sendMessage($user_id, $user_type){
//   $this->load->model('NotificationTokenModel');
//   $apiurl = 'https://fcm.googleapis.com/v1/projects/nuswapada-5eca2/messages:send';   //replace "your-project-id" with...your project ID
//   $access_token = $this->NotificationTokenModel->generate_token();

//   $notification_token = $this->NotificationTokenModel->getOne(["user_id" => $user_id, "user_type" => $user_type]);
//   $notification_messages = parent::getAll(["user_id" => $user_id, "user_type" => $user_type, "status" => 1]);

//   if(empty($notification_token)) {
//     return false;
//   }

//   foreach ($notification_messages as $key => $value) {
//     $headers = [
//       'Authorization: Bearer ' . $access_token,
//       'Content-Type: application/json'
//     ];
   
//     //The $in_app_module array above can be empty - I use this to send variables in to my app when it is opened, so the user sees a popup module with the message additional to the generic task tray notification.
   
//      $message = [
//       'message' => [
//         'token' => $notification_token["token"],
//         'notification'  => [
//           'title' => $value["title"],
//           'body'  => $value["body"],
//         ],
//         'data'          => json_decode($value["data"])
//       ],
//     ];
   
//     $ch = curl_init();
//     curl_setopt($ch, CURLOPT_URL, $apiurl);
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
  
//     $result = curl_exec($ch);
   
//     if ($result === FALSE) {
//       //Failed
//       die('Curl failed: ' . curl_error($ch));
//     } else {
//       parent::update(["status" => 0], $value["id"]);
//     }
   
//     curl_close($ch);
//   }
  
//   return true;
// }
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'third_party/google-api-php-client/vendor/autoload.php';

class NotificationMessageModel extends MY_Model {
  public $tablename = 'notification_message';
  public $field = [
    "user_id",
    "user_type",
    "type",
    "title",
    "body",
    "data",
    "status",
  ];
//=================================================================================
	public function chat_notification($user_id) {
		$filter =  [
			"status" => '1', 
			"type" => '1', 
			"user_id" => $user_id
		];

		$this->db->select("id");
		$this->db->select("user_id");
		$this->db->select("pic AS username");
		$this->db->select("status");
		$this->db->select("data");
		$this->db->select("title");
		$this->db->select("body");
		$this->db->select("COUNT(id) AS message_count");
		$this->db->select("date_inserted");
		$this->db->from("notification_message");
		$this->db->where($filter);
		$this->db->group_by(["user_id", "title"]);
		$query = $this->db->get();

		return $query->result_array();
	}
//=================================================================================
  public function read_all($user_id) {
    $data =  [
      "status" => '0', 
      "user_id" => $user_id
    ];

    $this->db->where('user_id', $user_id);
    $query = $this->db->update($this->tablename, $data);
    return $query;
  }
//=================================================================================
  public function chat_push($data) {
    $this->load->model('NotificationTokenModel');

    $apiurl = 'https://fcm.googleapis.com/v1/projects/nuswapada-5eca2/messages:send';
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
      $username = ($data["username"]);
      $message_notes = $data["comment"];
      $title = "New message from $groupchat";
      $body = "$username: $message_notes";
      $message_data = [
        "type" => "chat",
        "department" => $data["department"],
        "villa_code" => $data["villa_code"],
        "maintenance_no" => $data["maintenance_no"],
      ];
      $message = [
        'message' => [
          'token' => $device_token,
          'notification'  => [
            'title' => $title,
            'body'  => $body,
          ],
          'data' => $message_data
        ],
      ];

      $this->insert([
        "user_id" => $r["user_id"],
        "user_type" => "1", //1: employee, 2: guest
        "type" => "1", //1: chat, 2: assigner, 3: overdue
        "title" => $title,
        "body" => $body,
        "data" => json_encode($message_data),
        "status" => "1",
      ]);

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
        // die('Curl failed: ' . curl_error($ch));

        return true;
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
    $result = null;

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
        // die('Curl failed: ' . curl_error($ch));

        return true;
      } 
      
      curl_close($ch);
    }
    
    return $result;
  }
//=================================================================================
	public function task_message_push($data) {
		$title = "";
		$status = !empty($data["status"]) ? $data["status"] : 0;
		if($status == 2) {
			$title = "Work Completed"; 
		} else {
			return false;
		}

		$result = $this->insert([
			"user_id" => $data["user_id"],
			"user_type" => "1", //1: employee, 2: guest
			"type" => "4", //1: chat, 2: assigner, 3: overdue
			"title" => $title,
			"body" => $data["description"],
			"data" => json_encode($data),
			"status" => "1",
			"pic" => $data["pic"],
		]);

		return $result;
	}
//=================================================================================
  public function task_assign_push($data) {
    $this->load->model('NotificationTokenModel');

    $apiurl = 'https://fcm.googleapis.com/v1/projects/nuswapada-5eca2/messages:send';   //replace "your-project-id" with...your project ID
    $access_token = $this->NotificationTokenModel->generate_token();
    $recipient = $this->NotificationTokenModel->getOne(["user_id" => $data["user_id"], "user_type" => '1']);
    if(empty($recipient)) {
      return true;
    }

		$this->insert([
			"user_id" => $recipient["user_id"],
			"user_type" => "1", //1: employee, 2: guest
			"type" => "2", //1: chat, 2: assigner, 3: overdue
			"title" => "Task Assigned to you",
			"body" => $data["description"],
			"data" => json_encode($data),
			"status" => "1",
			"pic" => $recipient["pic"],
		]);

    $device_token = $recipient["token"];

    $headers = [
      'Authorization: Bearer '. $access_token,
      'Content-Type: application/json'
    ];
    
    //The $in_app_module array above can be empty - I use this to send variables in to my app when it is opened, so the user sees a popup module with the message additional to the generic task tray notification.
    $title = "New Task Assigned";
    $description = $data["description"];
    $villa_name = $data["villa_name"];
    $body = "$description - $villa_name";
    $message_data = [
      "type" => "assigned_task",
      "task_id" => $data["task_id"],
    ];
    $message = [
      'message' => [
        'token' => $device_token,
        'notification'  => [
          'title' => $title,
          'body'  => $body,
        ],
        'data' => $message_data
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
      // die('Curl failed: ' . curl_error($ch));

      return true;
    } 
    
    curl_close($ch);
    
    return $result;

  }
//=================================================================================
  public function merchant_chat_push($data) {
    $this->load->model('NotificationTokenModel');

    $apiurl = 'https://fcm.googleapis.com/v1/projects/nuswapada-5eca2/messages:send';   //replace "your-project-id" with...your project ID
    $access_token = $this->NotificationTokenModel->generate_token();
    $recipient = $this->NotificationTokenModel->get_merchant_chat_member($data);
    $result = null;

    foreach ($recipient as $key => $r) {
      $device_token = $r["token"];

      $headers = [
        'Authorization: Bearer '. $access_token,
        'Content-Type: application/json'
      ];
      
      $username = $data["username"];
      $message_notes = $data["comment"];
      $message = [
        'message' => [
          'token' => $device_token,
          'notification'  => [
            'title' => "New message from Vendor Chat",
            'body'  => "$username: $message_notes",
          ],
        ],
      ];

      $message["message"]["data"] = [
        "type" => "merchant_chat",
        "merchant_id" => $data["merchant_id"],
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
        // die('Curl failed: ' . curl_error($ch));

        return true;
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

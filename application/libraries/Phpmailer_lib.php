<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class PHPMailer_lib {
	public function __construct(){
		log_message('Debug', 'PHPMailer class is loaded.');
	}
	
	public function load(){
	    // Include PHPMailer library files
	    require_once APPPATH.'third_party/phpmailer/Exception.php';
	    require_once APPPATH.'third_party/phpmailer/PHPMailer.php';
	    require_once APPPATH.'third_party/phpmailer/SMTP.php';
	
	    $mail = new PHPMailer(true);
	    return $mail;
	}
}
?>

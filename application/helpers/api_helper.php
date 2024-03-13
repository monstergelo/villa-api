<?php
	defined('BASEPATH') OR exit('No direct script access allowed');

	if (!function_exists('checkApiAuth'))
	{
		function checkApiAuth($apiUserAuthenticationModel, $username, $password) {
			$user = $apiUserAuthenticationModel->authenticate('delovely', $username, $password);
			return $user;
			if ($user) { return $user; }
			else { return false; }
		}
	}
    if (!function_exists('checkApiToken'))
	{
		function checkApiToken($apiTokenModel, $authorization) {
            // $authorization = $this->input->get_request_header('Authorization');
			// echo $authorization;
			return true;
	    }
	}
	
?>
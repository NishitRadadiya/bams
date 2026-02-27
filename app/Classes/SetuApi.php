<?php

namespace App\Classes;

class SetuApi {
  
  	/*
  	Use   : Generate Token 
  	Date  : 07 Nov 2023
  	Author  : Arun Baghel
  	*/
  	public static function generateToken() {
		$curl = curl_init();

		curl_setopt_array($curl, array(
		  	CURLOPT_URL => 'https://v2-api.letsrecycle.co.in/api/v1/gst/generate-token',
		  	CURLOPT_RETURNTRANSFER => true,
		  	CURLOPT_ENCODING => '',
		  	CURLOPT_MAXREDIRS => 10,
		  	CURLOPT_TIMEOUT => 0,
		  	CURLOPT_FOLLOWLOCATION => true,
		  	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  	CURLOPT_CUSTOMREQUEST => 'POST',
		  	CURLOPT_POSTFIELDS => array('client_id' => '6f9b907b08afe9ed399813c774bb57b8','client_secret' => '05f690a3ab81262043a49ae962708955'),
		));

		$response = curl_exec($curl);
		curl_close($curl);
		$resdata = json_decode($response,TRUE);
		$token = (isset($resdata['token']) && !empty($resdata['token']) ? $resdata['token'] : '');
		return $token;
  	}

  	/*
  	Use   : Get GST Detail 
  	Date  : 07 Nov 2023
  	Author  : Arun Baghel
  	*/
  	public static function getGSTData($gst_no = '') {
		$token = self::generateToken();

		if (!empty($token)) {
			$curl = curl_init();

			curl_setopt_array($curl, array(
			  	CURLOPT_URL => 'https://v2-api.letsrecycle.co.in/api/v1/gst/get-gst-detail',
			  	CURLOPT_RETURNTRANSFER => true,
			  	CURLOPT_ENCODING => '',
			  	CURLOPT_MAXREDIRS => 10,
			  	CURLOPT_TIMEOUT => 0,
			  	CURLOPT_FOLLOWLOCATION => true,
			  	CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  	CURLOPT_CUSTOMREQUEST => 'POST',
			  	CURLOPT_POSTFIELDS => array('gst_no' => $gst_no),
			  	CURLOPT_HTTPHEADER => array(
			    	'Authorization: Bearer '.$token
			  	),
			));

			$gstResponse = curl_exec($curl);
			curl_close($curl);
			$gstData = json_decode($gstResponse,TRUE);

			return $gstData;
		}
  	}
}
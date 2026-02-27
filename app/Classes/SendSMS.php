<?php

namespace App\Classes;
use App\Models\SendSMSLog;

class SendSMS {
 	
	/*
	Use  	: Send sms
	Date 	: 13 April 2022
	Author 	: Hasmukhi
	*/
	public static function sendMessage($userid, $smsactionid, $mobile, $user_type, $sms_template_id, $otp="", $reference_no="", $sms_text=""){
		if(SMS_ON) {
			if(SMS_ALLOW_ACTION_FLAG) {
				if(!empty($mobile) && !empty($sms_text)) {
					$mobile			= trim($mobile);
					$countrycode 	= substr($mobile,0,2);
					
					if ($countrycode != 91 && strlen($mobile) == 10) {
						// $mobile = "91".$mobile;
					} else {
						return false;
					}
					$SMS_CONTENT 	 	= '';
					$SMS_GATEWAY_URL 	= '';
					$SMS_TEXT_DATA  	= rawurlencode(trim($sms_text));
					$FIND_ARRAY 		= array("[SMS_AUTH_KEY]","[SMS_SENDER_ID]","[SMS_ROUTE_ID]","[SMS_CONTENT_TYPE]","[SMS_ENTITY_ID]","[SMS_TMID]","[MESSAGE]","[MOBILE]","[SMS_TEMPLATE_ID]");
					$REPL_ARRAY 	= array(SMS_AUTH_KEY,SMS_SENDER_ID,SMS_ROUTE_ID,SMS_CONTENT_TYPE,SMS_ENTITY_ID,SMS_TMID,$SMS_TEXT_DATA,$mobile,$sms_template_id);
					$SMS_GATEWAY_URL= str_replace($FIND_ARRAY,$REPL_ARRAY,SMS_GATWAY_URL_ICLOUD);
					$ch 			= curl_init($SMS_GATEWAY_URL);
					// curl_setopt($ch, CURLOPT_FOLLOWLOCATION ,1);
					curl_setopt($ch, CURLOPT_HEADER,0);             // DO NOT RETURN HTTP HEADERS
					curl_setopt($ch, CURLOPT_RETURNTRANSFER  ,1);   // RETURN THE CONTENTS
					curl_setopt($ch, CURLOPT_CONNECTTIMEOUT  ,0);
					$SMS_CONTENT 	= curl_exec($ch);
					SendSMSLog::writelog($userid, $smsactionid, $otp, $reference_no, $mobile, $user_type, $sms_text,$SMS_GATEWAY_URL,$SMS_CONTENT, $userid);
				}
			}
		}
	}

	/*
	Use  	: Send sms for otp
	Date 	: 13 April 2022
	Author 	: Hasmukhi
	*/
	public static function sendMessageOTP($userid, $smsactionid, $mobile, $user_type, $sms_template_id, $otp="", $reference_no="", $sms_text=""){
		if(SMS_ON) {
			if(SMS_ALLOW_ACTION_FLAG) {
				if(!empty($mobile) && !empty($sms_text)) {
					$mobile		= trim($mobile);
					$countrycode 	= substr($mobile,0,2);
					
					if ($countrycode != 91 && strlen($mobile) == 10) {
						// $mobile = "91".$mobile;
					} else {
						return false;
					}
					$SMS_CONTENT 	 	= '';
					$SMS_GATEWAY_URL 	= '';
					$SMS_TEXT_DATA  	= urlencode($sms_text);
					$FIND_ARRAY 		= array("[SMS_AUTH_KEY]","[SMS_SENDER_ID]","[SMS_ROUTE_ID]","[SMS_CONTENT_TYPE]","[SMS_ENTITY_ID]","[SMS_TMID]","[MESSAGE]","[MOBILE]","[SMS_TEMPLATE_ID]");
					$REPL_ARRAY 	= array(SMS_AUTH_KEY,SMS_SENDER_ID,SMS_ROUTE_ID,SMS_CONTENT_TYPE,SMS_ENTITY_ID,SMS_TMID,$SMS_TEXT_DATA,$mobile,$sms_template_id);
					$SMS_GATEWAY_URL= str_replace($FIND_ARRAY,$REPL_ARRAY,SMS_GATWAY_URL_ICLOUD);
					//prd($SMS_GATEWAY_URL);
					$ch 			= curl_init($SMS_GATEWAY_URL);
					// curl_setopt($ch, CURLOPT_FOLLOWLOCATION ,1);
					$client 		= new \GuzzleHttp\Client(['verify' => false]);
					$body 			= $client->request("get",$SMS_GATEWAY_URL);
					$ch 			= curl_init($SMS_GATEWAY_URL);
					$SMS_CONTENT 	= $body->getBody()->getContents();
					$SMS_CONTENT_data= json_decode($SMS_CONTENT,TRUE);
					SendSMSLog::writelog($userid, $smsactionid, $otp, $reference_no, $mobile, $user_type, $sms_text,$SMS_GATEWAY_URL, $SMS_CONTENT, $userid);
				}
			}
		}
	}
}
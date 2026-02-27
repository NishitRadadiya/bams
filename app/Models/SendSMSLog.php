<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SendSMSLog extends Model
{
	protected $table 	= "send_sms_log";
	protected $guarded 	= ['id'];

	/*
	Use 	: writelog
	Date 	: 13 April 2022
	Author 	: Hasmukhi
	*/
	public static function writelog($userid, $smsactionid, $otp, $reference_no, $mobile, $user_type, $sms_text="", $request_parameter="", $response="", $request_from=0)
	{
		$CustomerLog 	= array(
							"otp"					=> $otp,
							"reference_no"			=> $reference_no,
							"mobile"				=> $mobile,
							"log_date"				=> NOW(),
							"log_user_id"			=> $userid,
							"sms_action_id"			=> $smsactionid,
							"sms_text"				=> $sms_text,
							"request_parameter"		=> $request_parameter,
							"response"				=> $response,
							"user_type"				=> $user_type,
							"created_by"			=> $request_from,
							"updated_by" 			=> $request_from,
						);
		//dd($CustomerLog);
		$Log 		= self::create($CustomerLog);
		return $Log;
	}
}
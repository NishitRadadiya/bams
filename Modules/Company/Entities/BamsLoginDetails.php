<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;

class BamsLoginDetails extends Model
{
	protected $table = RD_BAMS_LOGIN_DETAILS;

	/*
	Use 	: log of compny user and vendor
	Date 	: 07 April 2022
	Author  : Kanaiya
	*/
	public static function bamsWritelog($token, $loginUsereId = '', $login_user_type=0, $remark = '', $deviceType, $appVersion, $access_token,$deviceToken, $deviceInfo = "")
	{
		try {
			$Franchiselogin 						= new self;
			$Franchiselogin->log_ip					= getUserIp();
			$Franchiselogin->login_user_id			= $loginUsereId;
			$Franchiselogin->token					= $token;
			$Franchiselogin->login_at				= NOW();
			$Franchiselogin->remark 				= (isset($remark) && !empty($remark)) ? $remark : '';
			$Franchiselogin->login_user_type 		= (isset($login_user_type) && !empty($login_user_type)) ? $login_user_type  : 0;
			$Franchiselogin->access_token 			= (isset($access_token) && !empty($access_token)) ? $access_token : '';
			$Franchiselogin->device_token 			= (isset($deviceToken)  && !empty($deviceToken)) ? $deviceToken : '';
			$Franchiselogin->version 				= (isset($appVersion) && !empty($appVersion)) ? $appVersion : '';
			$Franchiselogin->device_type			= (isset($deviceType) && !empty($deviceType)) ? $deviceType : '';
			$Franchiselogin->device_info			= (isset($deviceInfo) && !empty($deviceInfo)) ? $deviceInfo : '';
			if($Franchiselogin->save()){
				return $Franchiselogin;
			}
		} catch (\Exception $th) {
			return $th;
		}
	}
}

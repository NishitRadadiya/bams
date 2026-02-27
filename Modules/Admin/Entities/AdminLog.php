<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class AdminLog extends Model
{
    protected $table    					= "admin_log";
    protected $guarded 	    				= ['log_id'];

	public $actionCompanyCreate						    = 1;
	public $actionCompanyEdit							= 2;
	public $actionCompanyChangeStatus                   = 3;
    public $actionPerameterCreate                       = 4;
    public $actionPerameterEdit                         = 5;
    public $actionPerameterChangeStatus                 = 6;
	public $actionLogout 								= 15;


    /*
	Use     : Get Login USer id
	Date    : 08 March 2022
	Author  : Hasmukhi
	*/
	public static function GetLoginAdminUserID() {
        if (Auth::guard(ADMIN_GUARD_WEB)->check()) {
			return Auth::guard(ADMIN_GUARD_WEB)->user()->adminuserid;
		} else {
			return Auth::guard(ADMIN_GUARD_API)->user()->adminuserid;
		}
	}

	/*
	Use     : Get Login User name
	Date    : 08 March 2022
	Author  : Hasmukhi
	*/
	public static function GetLoginAdminUserName() {
		if (Auth::guard(ADMIN_GUARD_WEB)->check()) {
			$first_name = Auth::guard(ADMIN_GUARD_WEB)->user()->firstname;
			$last_name = Auth::guard(ADMIN_GUARD_WEB)->user()->lastname;
			return $first_name.' '.$last_name;

		} else {
			$first_name = Auth::guard(ADMIN_GUARD_API)->user()->firstname;
			$last_name = Auth::guard(ADMIN_GUARD_API)->user()->lastname;
            return $first_name.' '.$last_name;

		}
	}


	public static function writelog($userid, $actionid, $actionvalue="", $request_from="",$remark="", $action_value_table="")
	{
		// pr($actionvalue);exit();
		$Log 	= array("log_ip"			=> getUserIp(),
							"log_date"				=> NOW(),
							"log_user_id"			=> $userid,
							"request_from"			=> $request_from,
							"action_id"				=> $actionid,
							"action_value"			=> $actionvalue,
							"action_value_table"	=> $action_value_table,
							"remark"				=> $remark);
		$Log 		= self::create($Log);
		return $Log;
	}
}

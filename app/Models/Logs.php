<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logs extends Model
{
    protected $table    					= "log";
    protected $fillable 					= ['log_ip', 'log_dt', 'loguser_id', 'action_id', 'action_value', 'action_value_table','remark'];

	public static function writelog($userid, $actionid, $actionvalue="", $remark="", $action_value_table="",$isAdmin=1)
	{
		$AdminLog 	= array("log_ip"=>getUserIp(),
							"log_dt"=>NOW(),
							"loguser_id"=>$userid,
							"action_id"=>$actionid,
							"action_value"=>$actionvalue,
							"action_value_table"=>$action_value_table,
							"isAdmin"=>$isAdmin,
							"remark"=>$remark);
		$Log 		= self::create($AdminLog);
		return $Log;
	}
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminActionLog extends Model
{
    protected $table    					= "adminlog";
	protected $fillable 					= ['adminuserid', 'actionid', 'actionvalue', 'remark', 'ip'];

    public $actionLogin						= 1001;
	public $actionLogout					= 1002;

	public $actionAddAdminUser 				= 1003;
	public $actionViewAdvancedUserRights	= 1004;
	public $actionEditAdminUser				= 1005;
	public $actionDeleteAdminUser			= 1006;
	public $actionModifyUserRights 			= 1007;
	public $actionCopyUserRights			= 1008;

	public $actionAddIpaddress				= 1009;
	public $actionEditIpaddress				= 1010;
	public $actionDeleteIpaddress			= 1011;

	public $actionAddRole					= 1012;
	public $actionEditRole					= 1013;
	public $actionDeleteRole				= 1014;

	public $actionAddParameterType			= 1015;
	public $actionEditParameterType			= 1016;
	public $actionDeleteParameterType		= 1017;

	public $actionAddParameter				= 1018;
	public $actionEditParameter				= 1019;
	public $actionDeleteParameter			= 1020;

	public $actionAddDocument				= 1021;
	public $actionEditDocument				= 1022;
	public $actionDeleteDocument			= 1023;
	public $actionDocumentRemarks			= 1024;
	public $actionForwardDocument			= 1025;
	public $actionCloseDocument				= 1026;

	public static function writeadminlog($userid, $actionid, $actionvalue="", $remark="")
	{
		$AdminLog 	= array("adminuserid"=>$userid,
							"actionid"=>$actionid,
							"actionvalue"=>$actionvalue,
							"remark"=>$remark,
							"ip"=>getUserIp());
		$Log 		= self::create($AdminLog);
		return $Log;
	}
}
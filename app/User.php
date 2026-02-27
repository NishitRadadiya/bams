<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use DB;
use App\Models\AdminActionLog;

class User extends Authenticatable
{
	use Notifiable;

	/**
	 * The attributes that are guarded.
	 *
	 * @var array
	 */
	protected $table = 'adminuser';

	/**
	 * The attributes that are guarded.
	 *
	 * @var array
	 */
	protected $guarded = ['adminuserid'];

	/**
	 * The attributes that are primary key.
	 *
	 * @var array
	 */
	protected $primaryKey = 'adminuserid';

	/**
	 * The attributes that should be hidden for arrays.
	 *
	 * @var array
	 */
	protected $hidden = [
		'password', 'remember_token',
	];

	/**
	 * The attributes used for created / updated field value.
	 *
	 * @var array
	 */
	public $timestamp = false;

	public function getAuthPassword()
	{
		return bcrypt(passdecrypt($this->attributes['password']));
	}

	public function GetAccessRights($adminuserid=0)
	{
		$arrRights  = DB::table(RDADMIN_TBL_USERRIGHTS)->select('trnid')->where(RDADMIN_TBL_USERRIGHTS.".".RDADMIN_USERRIGHTS_USERID,$adminuserid)->pluck("trnid")->toArray();
		return $arrRights;
	}

	public function SetAccessRights($adminuserid=0,$permissions=array())
	{
		DB::table(RDADMIN_TBL_USERRIGHTS)->where(RDADMIN_TBL_USERRIGHTS.".".RDADMIN_USERRIGHTS_USERID,$adminuserid)->delete();
		$data = array();
		foreach ($permissions as $permission) {
			$data[] = ['adminuserid'=>$adminuserid,"trnid"=>$permission];
		}
		DB::table(RDADMIN_TBL_USERRIGHTS)->insert($data);
	}

	public static function GetLoginUserID() {
		if (\Auth::guard('admins')->check()) {
			return \Auth::guard('admins')->user()->adminuserid;
		} else {
			return 0;
		}
	}

	public static function GetLoginUserName() {
		if (\Auth::guard('admins')->check()) {
			return \Auth::guard('admins')->user()->display_name;
		} else {
			return "";
		}
	}

	public static function GetLoginUserDesignation() {
		if (\Auth::guard('admins')->check()) {
			return \Auth::guard('admins')->user()->para_designation_id;
		} else {
			return 0;
		}
	}

	public static function GetLoginUserType() {
		if (\Auth::guard('admins')->check()) {
			$user_type = \Auth::guard('admins')->user()->user_type;
			if ($user_type == "SA") {
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	public static function DoLogout() {
		SaveAdminActionLog((new AdminActionLog)->actionLogin,GetLoginUserID(),"Logout from Admin section");
		\Auth::guard('admins')->logout();
	}
}

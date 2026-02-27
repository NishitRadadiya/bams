<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class CompanyUserBranchMap extends Model
{

	protected $table 		= 'company_user_branch_map';
	protected $primaryKey 	= 'id';
	protected $guarded 		= ['id'];
	protected $timestemp 	= true;

	/*
	Use 	: add Compny User Branch
	Author 	: Hasmukhi
	Date 	: 17 Oct 2021
	*/
	public static function addCompnyUserBranch($company_user_id ,$branch_id,$is_default=1)
	{
		self::create([	"company_user_id"	=> $company_user_id,
						"branch_id"			=> $branch_id,
						"is_default"		=> $is_default,
						"created_by" 		=> $company_user_id,
						"updated_by" 		=> $company_user_id]);
	}

	/*
	Use 	: save Compny User Branch
	Author 	: Hasmukhi
	Date 	: 17 Oct 2021
	*/
	public static function saveCompnyUserBranch($request,$compny_user_id)
	{
		$primary_branch 	= (isset($request->primary_branch) && (!empty($request->primary_branch)) ? $request->primary_branch : '');
		$secondary_branch 	= (isset($request->secondary_branch) && (!empty($request->secondary_branch)) ? $request->secondary_branch : '');
		$data 				= 0;
		self::where('company_user_id',$compny_user_id)->delete();
		if(!empty($primary_branch)) {
			$data = self::addCompnyUserBranch($compny_user_id,$primary_branch,1);
		}
		if(!empty($secondary_branch)) {
			if(!is_array($secondary_branch)) {
				$secondary_branch = explode(",",$secondary_branch);
			}
			foreach($secondary_branch as $branch_value) {
				if(!empty($branch_value)) {
					$data = self::addCompnyUserBranch($compny_user_id,$branch_value,0);
				}
			}
		}
		return $data;
	}
}

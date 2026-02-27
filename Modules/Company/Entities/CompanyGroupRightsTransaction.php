<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;

class CompanyGroupRightsTransaction extends Model
{
    protected 	$table 		=	'company_group_rights_trn';
    protected 	$primaryKey =	'auto_id'; // or null
    protected 	$guarded 	=	['auto_id'];
    public 		$timestamps = 	false;

    /*
		Use 	:	Get user rights by group vise - 17 Aug,2018
		Author 	: 	Axay Shah
	*/
    public static function getTransectionIdByGroup($groupIds){
    	return self::whereIn('group_id',array($groupIds))->get();
    }

	public static function removeGroupRights($group_id){
		$query = self::where('group_id',$group_id)->delete();
	}

	/*
		Use     : Get user data for rights based on department
		Date    : 14 March 2023
		Author  : Arun
	*/
	public static function getHoApproverId($trnId,$department_id=0)
	{
		$Ho_approvar  = self::select('company_user.companyuserid',\DB::raw("CONCAT(company_user.firstname,' ',company_user.lastname) AS ho_approver_name"))
			->leftjoin('company_groupmaster','company_groupmaster.group_id','company_group_rights_trn.group_id')
			->leftjoin('company_user','company_user.user_type','company_groupmaster.group_id')
			->where('company_group_rights_trn.trnid',$trnId);
		if(!empty($department_id) && $department_id > 0) {
			$Ho_approvar->where('company_user.department_id',$department_id);
		}
		return $Ho_approvar->first();
	}
	
}

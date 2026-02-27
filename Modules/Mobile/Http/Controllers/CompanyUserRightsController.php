<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Company\Entities\CompanyGroupMaster;
use Modules\Company\Entities\CompanyGroupRightsTransaction;
use Modules\Company\Entities\CompanyTransaction;
use Modules\Company\Entities\CompanyTransactionGroups;
use Modules\Company\Entities\CompanyUserRights;

class CompanyUserRightsController extends Controller
{
	/*
	Use     : Company user right
	Date    : 25 feb 2022
	Author  : Hasmukhi
	*/
	public static function CompanyUserRights(Request $request){
		try {
			$user_type 	= Auth::guard(COMPANY_GUARD_API)->user()->user_type;
			$data 		= CompanyUserRights::CompanyUserRightsByRole(0,$user_type);
			return sendResponse($data,trans('mobile::message.USER_RIGHTS_FETCH_SUCCESSFULLY'));
		} catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}


}
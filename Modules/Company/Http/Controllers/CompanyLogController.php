<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Company\Entities\CompanyLogActions;
use Modules\Company\Entities\CompanyLog;
use Modules\Admin\Entities\CompanyUser;
use Illuminate\Support\Facades\DB;
use function PHPSTORM_META\type;
class CompanyLogController extends Controller
{
	/*
	Use 	: view of company log list
	Date 	: 17/01/2023
	Author 	: Hardik
	*/
	public function index(Request $request)
	{
		$actions = CompanyLogActions::orderBy('action_desc','ASC')->pluck('action_desc','id')->toArray();
		return view('company::logs.index', compact('actions'));
	}

	/*
	Use 	: get company log list
	Date 	: 17/01/2023
	Author 	: Hardik
	*/
	public function list(Request $request)
	{
		$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 		= COMPANY_USER_TYPE;
		$data 			= CompanyLog::getLogListWeb($request,$userid,$user_type);
		return $data;
	}

	/*
	Use 	: Audit Log List
	Date 	: 14-08-2024
	Author 	: Arun
	*/
	public function audits(Request $request)
	{
		$company_users = CompanyUser::where("is_active",1)->orderBy('firstname','ASC')->select(DB::raw("CONCAT(firstname,' ',lastname) AS user_name"),'companyuserid')->get()->toArray();
		return view('company::logs.auditList', compact('company_users'));
	}

	/*
	Use 	: Get Audit Log
	Date 	: 14-08-2024
	Author 	: Arun
	*/
	public function auditList(Request $request)
	{
		$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 		= COMPANY_USER_TYPE;
		$data 			= CompanyLog::getAuditListWeb($request,$userid,$user_type);
		return $data;
	}

		/*
	Use 	: Audit Log  Export Excel
	Date 	: 28-03-2025
	Author 	: Nishit
	*/
	public function getAuditLogExport(Request $request)
	{
		try {
			
			$request->request->add(['web' => 1]);
			$data 		= CompanyLog::getAuditList($request);
			$myFile 			= view('company::export.audit-log-export')->with('data', $data);
			
			$filename 			= 'Audit-log-'.date('Y-m-d').'.xls';
			$response =  array(
				'name' => $filename, //no extention needed
				'file' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($myFile) //mime type of used format
			 );
			return $response;
		
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}    	
	}

	/*
	Use 	:  Log  Export Excel
	Date 	: 28-03-2025
	Author 	: Nishit
	*/
	public function getLogExport(Request $request)
	{
		try {
			$request->request->add(['web' => 1]);
			$data 		= CompanyLog::getLogList($request,0,0,0,true);
			$myFile 			= view('company::export.log-export')->with('data', $data);
			$filename 			= 'log-'.date('Y-m-d').'.xls';
			$response =  array(
				'name' => $filename, //no extention needed
				'file' => "data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,".base64_encode($myFile) //mime type of used format
			 );
			return $response;
		
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}    	
	}
}
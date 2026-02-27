<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\CompanyGroupMaster;
use Modules\Company\Entities\CompanyTransaction;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use Modules\Company\Http\Requests\UserRoleRequest;

class UserRoleController extends Controller
{
	/*
	Use 	: view of list UserRole
	Date 	: 02 feb 2022
	Author 	: Hasmukhi
	*/
	public function index(Request $request)
	{
		$this->TRANSACTION_ID = (new CompanyTransaction)->TrnUserRoleList;
		CheckTransactionAccess($this->TRANSACTION_ID);
		$user 					= Auth::guard(COMPANY_GUARD_WEB)->user();
		$HTTP_CODE  			= ValidateTransactionAccess($this->TRANSACTION_ID,false,0,$user->user_type);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			return view('company::user_role.list',['CompanyTransaction'=>(new CompanyTransaction),"user_type" => $user->user_type]);
		} else {
			return view("errors.403");
		}
	}

	/*
	Use 	: ger list of UserRole
	Date 	: 02 feb 2022
	Author 	: Hasmukhi
	*/
	public function getUserRoleList(Request $request)
	{
		$this->TRANSACTION_ID 	= (new CompanyTransaction)->TrnUserRoleList;
		$user 					= Auth::guard(COMPANY_GUARD_WEB)->user();
		$HTTP_CODE  			= ValidateTransactionAccess($this->TRANSACTION_ID,false,0,$user->user_type);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			$data = CompanyGroupMaster::getUserRoleList($request);
			return $data;
		} else {
			return view("errors.403");
		}
	}

	/*
	Use 	: add/edit UserRole
	Date 	: 02 feb 2022
	Author 	: Hasmukhi
	*/
	public function addEditUserRole(Request $request,$role_id=""){
		$user 					= Auth::guard(COMPANY_GUARD_WEB)->user();
		if(!empty($role_id)){
			$this->TRANSACTION_ID = (new CompanyTransaction)->TrnUserRoleEdit;
		} else {
			$this->TRANSACTION_ID = (new CompanyTransaction)->TrnUserRoleCreate;
		}
		$HTTP_CODE  = ValidateTransactionAccess($this->TRANSACTION_ID,false,0,$user->user_type);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {

			$role_decode_id					= (isset($role_id) && (!empty($role_id)) ? decode($role_id) : "");
			$RoleInfo 						= new CompanyGroupMaster;
			if(!empty($role_id)){
				$RoleInfo 					= CompanyGroupMaster::find($role_decode_id);
			}
			return view('company::user_role.modify',["role_id"					=> $role_id,
													"RoleInfo" 					=> $RoleInfo,
												]);
		}  else {
			return view("errors.403");
		}
	}
	/*
	Use 	: saveUserRole
	Date 	: 02 feb 2022
	Author 	: Hasmukhi
	*/
	public function saveUserRole(UserRoleRequest $request){
		$role_decode_id		= (isset($request->role_id) && (!empty($request->role_id)) ? decode($request->role_id) : "");
		$data 				= CompanyGroupMaster::roleManage($request,$role_decode_id);
		return response()->json(['status' => SUCCESS_STATUS, 'message' => trans('company::locale.RECORD_INSERTED_SUCCESSFULLY'),'data'=>$data]);
	}

	/*
	Use 	: removeUserRole
	Date 	: 02 feb 2022
	Author 	: Hasmukhi
	*/
	public function removeUserRole(Request $request) 
	{
		$this->TRANSACTION_ID = (new CompanyTransaction)->TrnUserRoleDelete;
		$HTTP_CODE  = ValidateTransactionAccess($this->TRANSACTION_ID,false,0,$user->user_type);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			$UID 		= $request->get("id");
			$ID 		= decode($UID);
			$data 		= CompanyGroupMaster::removeUserRole($request,$ID);
			if ($data == "Inactive") {
				return response()->json(['status' => SUCCESS_STATUS, 'message' => trans('company::locale.RECORD_DELETED_SUCCESSFULLY'),'data'=>$data]);
			} 
			return response()->json(['status' => SUCCESS_STATUS, 'message' => trans('company::locale.RECORD_DELETED_SUCCESSFULLY'),'data'=>$data]);
		}  else {
			return view("errors.403");
		}
	}
}

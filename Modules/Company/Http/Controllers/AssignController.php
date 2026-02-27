<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\Company\Entities\CompanyDepartment;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Http\Requests\DepartmentRequest;
use Illuminate\Support\Facades\DB;
use function PHPSTORM_META\type;
class AssignController extends Controller
{
	/*
	Use 	: view of Assign to PO/Invoice form
	Date 	: 29/05/2023
	Author 	: Hardik
	*/
	public function index(Request $request)
	{
		return view('company::assign.create');
	}

	/*
	Use 	: Assign PO/Invoice to User
	Date 	: 31/05/2023
	Author 	: Hardik
	*/
	public function store(Request $request)
	{
		$data 		= 	$request->all();

		$user_id 	= 	Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user 		= 	Auth::guard(COMPANY_GUARD_WEB)->user();
		$user_type 	= 	COMPANY_USER_TYPE;

		if($data['type']==1) {
			if(isset($data['chk']) && !empty($data['chk'])) {
				VendorPO::assignUser($request,$user_type,$user_id,$data['chk']);
			} else {
				return redirect()->route('company.assign.index')->withErrors('message','There is no PO of this User.');
			}
		} else {
			if(isset($data['chk']) && !empty($data['chk'])) {
				VendorPOInvoiceMaster::assignUser($request,$user_type,$user_id,$data['chk']);
			} else {
				return redirect()->route('company.assign.index')->withErrors('message','There is no Invoice of this User.');
			}
		}
		return redirect()->route('company.assign.index')->with('message','Assigned Successfully.');
	}
}

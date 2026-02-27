<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\CityMaster;
use Modules\Admin\Entities\CountryMaster;
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorBanks;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Http\Requests\VendorBranchRequest;
use Yajra\DataTables\Facades\DataTables;
use App\Models\MediaMaster;
use Auth;

class VendorBranchController extends Controller
{
	/*
	Use 	: view of index branch list
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function index(Request $request)
	{
		if ($request->ajax()) {
			$user = $request->user();
			$user_type 	= COMPANY_USER_TYPE;
			$data = VendorBranches::branchListWeb($request,0,0);
			return $data;
		}
		return view('company::vendor.branch.index');
	}


	/*
	Use 	: create of index branch list
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function create()
	{
		$countrys 		= CountryMaster::getAll();
		$accountList 	= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		$banks 			= VendorBanks::get();
		return view('company::vendor.branch.create', compact('countrys','accountList','banks'));
	}

	/*
	Use 	: Get Bank
	Date 	: 14/09/23
	Author 	: Hardik
	*/
	public function bankDetail(Request $request)
	{
		$vendor_id 	= (isset($request->vendor_id) && !empty($request->vendor_id) ? $request->vendor_id : '');
		$bank_id 	= (isset($request->bank_id) && !empty($request->bank_id) ? $request->bank_id : '');

		if(!empty($vendor_id)) {
			$banks 		= VendorBanks::select('vendor_banks.*','vendor_master.regional_segment')->leftjoin('vendor_master','vendor_banks.vendor_id','=','vendor_master.id')->where('vendor_id',$vendor_id)->where('vendor_banks.status',BANK_ACTIVE)->get();
			return $banks;
		}

		$bank 				= VendorBanks::find($request->bank_id);
		$bank->bank_docs 	= (isset($bank->bank_docs) && (!empty($bank->bank_docs)) ? MediaMaster::getMediaFromStorageById($bank->bank_docs) : array());
		$data['banks'][0]   = $bank;
		return sendResponse($data, 'Fetch Bank Data');
	}

	/*
	Use 	: store vendor branch
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function store(VendorBranchRequest $request)
	{
		
		$route = "";
		$route = (Auth::guard(VENDOR_GUARD_WEB)->check()) ? route('vendor.branch.index') : route('company.vendor.branch.index');
		$request->request->add(['directBranch' => 1]);
		if(isset($request->id) && !empty($request->id)){
			$vendor = VendorBranches::StoreBranch($request, $request->id);
		}else{
			$vendor = VendorBranches::StoreBranch($request,'','',1);
		}
		if (isset($vendor) && !empty($vendor)) {
			if (isset($request->id) && !empty($request->id)) {
				// return sendResponse(['vendor' => $vendor, 'url' => $route], 'Vendor Branch Updated Sucessfully  :' . $vendor->vendor_code);
				return sendResponse(['vendor' => $vendor, 'url' => $route], 'Vendor Branch Updated Sucessfully');
			}
			return sendResponse(['vendor' => $vendor, 'url' => $route], 'Vendor Branch Registered Successfull');
		}
		return sendError('Error', []);
	}

	/**
	 * Show the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function show($id)
	{
		return view('vendor::show');
	}

	/*
	Use 	: edit vendor branch
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function edit(Request $request,$id)
	{
		$countrys 	= CountryMaster::getAll();
		$branch_id 	= decode($id);
		$vendor 	= VendorBranches::select('vendor_branches.*','vendor_master.regional_segment','vendor_banks.ifsc_code','vendor_banks.name_of_bank','vendor_banks.bank_branch','vendor_banks.branch_address','vendor_banks.branch_account_no','vendor_banks.account_type','vendor_banks.iban_no','vendor_banks.shift_code','vendor_banks.intermediatory_bank','vendor_banks.other_details','vendor_banks.bank_docs')
				->leftjoin('vendor_banks','vendor_banks.id','=','vendor_branches.bank_id')
				->leftjoin('vendor_master','vendor_master.id','=','vendor_branches.vendor_id')
				->find($branch_id);
		$bank_docs 	= (isset($vendor->bank_docs) && (!empty($vendor->bank_docs)) ? MediaMaster::getMediaFromStorageById($vendor->bank_docs) : array());
		$vendor->docs  = (!empty($bank_docs))?$bank_docs[0]['url']:[];
		$request->request->add(['edit' => 1]);
		$VendorData = VendorMaster::autoComplateVendor($request);
		$accountList= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		$gst_docs 	= (isset($vendor->gst_docs) && (!empty($vendor->gst_docs) && isset($vendor->regional_segment) && $vendor->regional_segment==1) ? MediaMaster::getMediaFromStorageById($vendor->gst_docs) : []);
		$vendor["gst_docs"] = $gst_docs;
		return view('company::vendor.branch.edit', compact('countrys','vendor','VendorData','accountList'));
	}

	/*
	Use 	: update vendor branch
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function update(VendorBranchRequest $request)
	{
		$country_id 	= (isset($request->country) && !empty($request->country) ? $request->country : '');
		$state_id 		= (isset($request->state) && !empty($request->state) ? $request->state : '');
		$city_id 		= (isset($request->city) && !empty($request->city) ? $request->city : '');
		$country_name	= CountryMaster::where('country_id', $country_id)->value('country_name');
		$state_name 	= StateMaster::where('state_id', $state_id)->value('state_name');
		$city_name 		= CityMaster::where('city_id', $city_id)->value('city');

		$request->request->add(['country_name' => $country_name]);
		$request->request->add(['state_name' => $state_name]);
		$request->request->add(['city_name' => $city_name]);
		$request->request->add(['company_id'=>auth(VENDOR_GUARD_WEB)->user()->company_id]);

		$auth_vendor = auth(VENDOR_GUARD_WEB)->user();
		$request->request->add(['created_by' => $auth_vendor->id]);
		$vendor_id = $auth_vendor->id;

		$request->request->add(['directBranch' => 1]);
		$vendor = VendorBranches::StoreBranch($request, $request->id, $vendor_id);
		if (isset($vendor) && !empty($vendor)) {
			if (isset($request->id) && !empty($request->id)) {
				return sendResponse(['vendor' => $vendor, 'url' => route('company.vendor.branch.index')], 'Vendor Branch Updated Sucessfully ');
			}
			return sendResponse(['vendor' => $vendor, 'url' => route('company.vendor.branch.index')], 'Vendor Branch Registered Successfully');
		}
		return sendError('Error', []);
	}

	/*
	Use 	: destory vendor branch
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	// public function destroy(Request $request)
	// {
	// 	$branch = VendorBranches::changestatus($request->id,0);
	// 	if ($branch) {
	// 		return sendResponse($branch, 'Successfully Change Status');
	// 	}
	// 	return sendError('Error', $branch);
	// }

	/*
		Use 	: change vendor branch
		Date 	: 09 Sep 2022
		Author 	: Shubham
	*/
	public function destroy(Request $request)
	{
		try {
			$decode_id 			= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
			$branch 			= VendorBranches::changestatus($request,$decode_id);
			if($branch==2) {
				return sendError(trans('message.BRANCH_NOT_ALLOW_INACTIVE'),[],ERROR_STATUS);
			}
			if ($branch == Active) {
				return sendResponse($branch,trans('message.BRANCH_ACTIVE'));
			} else {
				return sendResponse($branch,trans('message.BRANCH_INACTIVE'));
			}
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}
	/*
	Use 	: view vendor branch
	Date 	: 22 June 2022
	Author 	: Hasmukhi
	*/
	public function viewsVendorBranch(Request $request,$id)
	{
		$company_id		= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$group_id		= Auth::guard(COMPANY_GUARD_WEB)->user()->user_type;
		$user_type 		= COMPANY_USER_TYPE;
		$dec_branch_id 	= decode($id);
		$request->request->add(["web" => 1,"user_id" => $userid,"group_id" => $group_id]);
		$vendorBranchDetail = VendorBranches::getBranchById($request,0,$dec_branch_id);
		$vendorDetail 		= VendorMaster::getById($request,$vendorBranchDetail->vendor_id);
		$vendorBranchDetail->banks 	= $vendorDetail->banks;
		$vendorBranchDetail->regional_segment 	= $vendorDetail->regional_segment;
		$vendorBranchDetail->is_company 		= 1;
		return view('company::vendor.branch.vendor-branch-view',["data" => $vendorBranchDetail]);
	}

	/*
	Use 	: approve vendor branch
	Date 	: 01 July 2022
	Author 	: Hasmukhi
	*/
	public function approveVendorBranch(Request $request)
	{
		if (isset($request->branch_id) && !empty($request->branch_id)) {
			$branch_id 	= (isset($request->branch_id) && (!empty($request->branch_id)) ? decode($request->branch_id) : 0);
			$user_id 	= \Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;;
			$user_type 	= COMPANY_USER_TYPE;
			$request->request->add(['user_type' => $user_type,"user_id"=>$user_id]);
			$vendor 	=  VendorBranches::approveVendorBranch($request,$branch_id);
			$status 	= (isset($request->status)) ? $request->status : 0;
			if($status == 1 ) {
				return sendResponse(['vendor' => $vendor], trans('message.VENDOR_BRANCH_APPROVED'));
			} else if($status == 2 ) {
				return sendResponse(['vendor' => $vendor], trans('message.VENDOR_BRANCH_REJECTED'));
			} else {
				return sendResponse(['vendor' => $vendor], trans('message.VENDOR_BRANCH_PENDING_APPROVAL'));
			}
		}
	}
}
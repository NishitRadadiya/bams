<?php

namespace Modules\Vendor\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\CityMaster;
use Modules\Admin\Entities\CountryMaster;
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorBanks;
use Modules\Company\Entities\VendorMaster;
use Modules\Admin\Entities\CompanyBranch;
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
			$user=$request->user();
			$request->request->add(['vendor_id'=>$user->id]);
			$data 			= VendorBranches::getAll($request);
			$totalRecord 	= VendorBranches::getAll($request,0,1);
			$start 			= ($request->start) ? $request->start : 0;
			return  DataTables::of($data)
				->setOffset($start)
				->with([
					"recordsTotal" 		=> $totalRecord,
					"recordsFiltered" 	=> $totalRecord
				])
				->addIndexColumn('id')
				->editColumn('ho_name',function($row){
					if($row['is_head_qtr'] == 1){
						$linktext = '<a title="View Vendor Details" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('vendor.branch.view-vendor-branch',['id'=>encode($row['id'])]).'" data-title="'.__('company::vendor.vendor_code').'# '.$row['vendor_code'].' ('.$row['ho_name'].')"><b class="text-sm">'.'HO-'.$row['ho_name'].'</b></a>';
						return $linktext;
					} else {
						$linktext = '<a title="View Vendor Details" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('vendor.branch.view-vendor-branch',['id'=>encode($row['id'])]).'" data-title="'.__('company::vendor.vendor_code').'# '.$row['vendor_code'].' ('.$row['ho_name'].')"><b class="text-sm">'.$row['ho_name'].'</b></a>';
						return $linktext;
					}
				})
				->addColumn('state_country', function ($row) {
					return $row['state_name'] . '/' . $row['country_name'];
				})
				->addColumn('is_active', function ($row) {
					if($row['is_approved']==2) {
						return '<span class="badge badge-glow bg-danger"  title="Rejected">R</span>';
					}
					if ($row['is_active']==1) {
						return '<span class="badge badge-glow bg-success" title="Active">A</span>';
					}
					return '<span class="badge badge-glow bg-danger"  title="Inactive">I</span>';
				})
				->addColumn('action', function ($row) {
					$action = ['row' => $row];
					return view("vendor::branch.action", $action)->render();
				})
				->rawColumns(['state_country', 'is_active', 'action','ho_name'])
				->make(true);
		}

		return view('vendor::branch.index');
	}

	/*
	Use 	: view vendor branch
	Date 	: 22 June 2022
	Author 	: Hasmukhi
	*/
	public function viewsVendorBranch(Request $request,$id)
	{
		$userid			= Auth::guard(VENDOR_GUARD_WEB)->user()->companyuserid;
		$user_type 		= VENDOR_TYPE;
		$dec_branch_id 	= decode($id);
		$request->request->add(["web" => 1]);
		$vendorBranchDetail = VendorBranches::getBranchById($request,0,$dec_branch_id);
		$vendorDetail 		= VendorMaster::getById($request,$vendorBranchDetail->vendor_id);
		$vendorBranchDetail->banks 	= $vendorDetail->banks;
		$vendorBranchDetail->regional_segment 	= $vendorDetail->regional_segment;
		return view('company::vendor.branch.vendor-branch-view',["data" => $vendorBranchDetail]);
	}


	/*
	Use 	: create of index branch list
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function create()
	{
		$auth_vendor = auth(VENDOR_GUARD_WEB)->user();
		$vendor_id 	 = $auth_vendor->id;
		$regional_segment = $auth_vendor->regional_segment;
		$countrys 	 = CountryMaster::getAll();
		$accountList = CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		$banks 		 = VendorBanks::where('vendor_id',$vendor_id)->where('status',1)->get();
		return view('vendor::branch.create', compact('countrys','accountList','banks','vendor_id','regional_segment'));
	}

	/*
	Use 	: store vendor branch
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function store(VendorBranchRequest $request)
	{
		$country_id 	= (isset($request->country) && !empty($request->country) ? $request->country : '');
		$state_id		= (isset($request->state) && !empty($request->state) ? $request->state : '');
		$city_id 		= (isset($request->city) && !empty($request->city) ? $request->city : '');
		$country_name 	= CountryMaster::where('country_id', $country_id)->value('country_name');
		$state_name 	= StateMaster::where('state_id', $state_id)->value('state_name');
		$city_name 		= CityMaster::where('city_id', $city_id)->value('city');

		$request->request->add(['country_name' => $country_name]);
		$request->request->add(['state_name' => $state_name]);
		$request->request->add(['city_name' => $city_name]);

		$auth_vendor = auth(VENDOR_GUARD_WEB)->user();
		$request->request->add(['company_id' => $auth_vendor->company_id]);
		$request->request->add(['created_by' => $auth_vendor->id]);
		$vendor_id = $auth_vendor->id;
		$request->request->add(['directBranch' => 1]);
		if(isset($request->id) && !empty($request->id)){
			$vendor = VendorBranches::StoreBranch($request, $request->id, $vendor_id);
		}
		else{
			$vendor = VendorBranches::StoreBranch($request, 0, $vendor_id, 1);
		}
		if (isset($vendor) && !empty($vendor)) {
			if (isset($request->id) && !empty($request->id)) {
				return sendResponse(['vendor' => $vendor, 'url' => route('vendor.branch.index')], 'Vendor Branch Updated Sucessfully  :' . $vendor->vendor_code);
			}
			return sendResponse(['vendor' => $vendor, 'url' => route('vendor.branch.index')], 'Vendor Branch Registered Successfull');
		}
		return sendError('Error', []);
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

		$bank 		= VendorBanks::find($request->bank_id);
		$bank->bank_docs 	= (isset($bank->bank_docs) && (!empty($bank->bank_docs)) ? MediaMaster::getMediaFromStorageById($bank->bank_docs) : array());
		$data['banks'][0]   = $bank;
		return sendResponse($data, 'Fetch Bank Data');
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
	public function edit($id)
	{
		$user			= Auth::guard(VENDOR_GUARD_WEB)->user();
		$vendor_id 		= $user->id;
		$regional_segment = $user->regional_segment;
		$countrys 		= CountryMaster::getAll();
		$branch_id 		= decode($id);
		$vendor 		= VendorBranches::select('vendor_branches.*','vendor_master.regional_segment','vendor_banks.ifsc_code','vendor_banks.name_of_bank','vendor_banks.bank_branch','vendor_banks.branch_address','vendor_banks.branch_account_no','vendor_banks.account_type','vendor_banks.iban_no','vendor_banks.shift_code','vendor_banks.intermediatory_bank','vendor_banks.other_details','vendor_banks.bank_docs')
				->leftjoin('vendor_banks','vendor_banks.id','=','vendor_branches.bank_id')
				->leftjoin('vendor_master','vendor_master.id','=','vendor_branches.vendor_id')
				->find($branch_id);
		$bank_docs 	= (isset($vendor->bank_docs) && (!empty($vendor->bank_docs)) ? MediaMaster::getMediaFromStorageById($vendor->bank_docs) : array());
		$vendor->docs  = (!empty($bank_docs))?$bank_docs[0]['url']:[];
		$gst_docs 	= (isset($vendor->gst_docs) && (!empty($vendor->gst_docs)) ? MediaMaster::getMediaFromStorageById($vendor->gst_docs) : '');
		$vendor->gst_docs = $gst_docs;
		$accountList= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		return view('vendor::branch.edit', compact('countrys','vendor','accountList','regional_segment','vendor_id'));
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
				return sendResponse(['vendor' => $vendor, 'url' => route('vendor.branch.index')], 'Vendor Branch Updated Sucessfully ');
			}
			return sendResponse(['vendor' => $vendor, 'url' => route('vendor.branch.index')], 'Vendor Branch Registered Successfully');
		}
		return sendError('Error', []);
	}

	/*
	Use 	: destory vendor branch
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function destroy(Request $request)
	{
		$branch = VendorBranches::changestatus($request->id,0);
		if ($branch) {
			return sendResponse($branch, 'Successfully Change Status');
		}
		return sendError('Error', $branch);
	}

	/*
	Use 	: Check Branch Name Exist or Not
	Date 	: 18 july 2022
	Author 	: Arun
	*/
	public function checkBranchName(Request $request)
	{
		$ho_name 	= $request->input('ho_name');
		$auth_vendor = auth(VENDOR_GUARD_WEB)->user();
		$vendor_id = $auth_vendor->id;
		$branch 	= VendorBranches::where('vendor_id',$vendor_id)->where('ho_name',$ho_name)->value('id');
		if(!empty($branch)){
			$res = array('success' => false,'message'=>'Branch Name already exist! Try another.');
		} else {
			$res = array('success' => true,'message'=>'');
		}
		return json_encode($res);
	}
	/*
	Use 	: auto Complate Vendor
	Date 	: 14/02/23
	Author 	: Hardik
	*/
	public static function autoComplateCompanyBranch(Request $request) {
		$result = [];
		$data 	= CompanyBranch::autoComplateCompanyBranch($request);
		if(!empty($data)){
			$result = response()->json($data);		        	
		}
		return $result;
	}
}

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

class VendorBankController extends Controller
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
			$data = VendorBanks::bankListWeb($request,0,0);
			return $data;
		}
		return view('company::vendor.bank.index');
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
		return view('company::vendor.bank.create', compact('countrys','accountList','banks'));
	}

	/*
	Use 	: Store vendor Bank
	Date 	: 22/09/23
	Author 	: Hardik
	*/
	public function store(Request $request)
	{
		$route = "";
		$route = (Auth::guard(VENDOR_GUARD_WEB)->check()) ? route('vendor.bank.index') : route('company.vendor.bank.index');
		$bank 	= VendorBanks::StoreVendorBank($request);
		if (isset($bank) && !empty($bank)) {
			if (isset($request->id) && !empty($request->id)) {
				return sendResponse(['bank' => $bank, 'url' => $route], 'Vendor Bank Updated Sucessfully');
			}
			return sendResponse(['bank' => $bank, 'url' => $route], 'Vendor Bank Registered Successfully');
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
		$bank_id 	 = decode($id);
		$request->request->add(['bank_id' => $bank_id]);
		$bank 		 = VendorBanks::getBanksData($request,false);
		$bank 		 = $bank[0];
		$bank->docs  = (!empty($bank->bank_docs))?$bank->bank_docs[0]['url']:[];
		$request->request->add(['edit' => 1]);
		$VendorData  = VendorMaster::autoComplateVendor($request);
		$accountList = CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		return view('company::vendor.bank.edit', compact('bank','VendorData','accountList'));
	}

	/*
	Use 	: Change status
	Date 	: 22/09/23
	Author 	: Hardik
	*/
	public function bankStatus(Request $request)
	{
		$company_id	= Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$userid		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 	= COMPANY_USER_TYPE;
		$bank_id 	= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		$request->request->add(['bank_id' => $bank_id, 'user_type' => $user_type]);
		$bankStatus = VendorBanks::bankStatus($request);
		if($bankStatus==BANK_ACTIVE) {
			return sendResponse([],trans('message.BANK_ACTIVE'));
		} else if($bankStatus==BANK_DEACTIVE) {
			return sendResponse([],trans('message.BANK_DEACTIVE'));
		} else {
			return sendError(trans('message.BANK_NO_DEACTIVE'));
		}
		return sendError('Error while changing vendor status.',$vendor);
	}

	/*
		Use 	: change vendor branch
		Date 	: 09 Sep 2022
		Author 	: Shubham
	*/
	public function destroy(Request $request)
	{
		try {
			$decode_id 			= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
			$branch = VendorBranches::changestatus($decode_id);
			return sendResponse($branch,"Status Change successfully");
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}
}
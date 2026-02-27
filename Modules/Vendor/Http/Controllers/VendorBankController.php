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
			$user_type 	= VENDOR_TYPE;
			$userid		= Auth::guard(VENDOR_GUARD_WEB)->user()->id;
			$data = self::bankListWeb($request,$user_type,$userid,0,0);
			return $data;
		}
		return view('vendor::bank.index');
	}

	/*
	Use 	: Bank list on web
	Author 	: Hardik
	Date 	: 25/09/23
	*/
	public static function bankListWeb($request,$user_type,$userid,$paginate=false) {
		$data 			= VendorBanks::getAll($request,$user_type,$userid,$paginate);
		$totalRecord 	= VendorBanks::getAll($request,$user_type,$userid,$paginate,1);
		$start 			= ($request->start) ? $request->start : 0;
		$accountList 	= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		return  DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord
			])
			->addIndexColumn('id')
			->editColumn('docs', function ($row) {
				$link = '';
				if (!empty($row['docs'])) {
					$link = '<a href="'.$row['docs'].'" target="_blank"><i class="fa fa-file" aria-hidden="true" ></i></a>';
				}
				return $link;
			})
			->editColumn('account_type', function ($row) use ($accountList) {
				foreach($accountList as $key=>$val) {
					if ($val['para_id'] == $row['account_type']) {
						return $val['para_value'];
					}
				}
			})
			->editColumn('status', function ($row) {
				if ($row['status']==1) {
					return '<span class="badge badge-glow bg-success" title="Active">A</span>';
				}
				return '<span class="badge badge-glow bg-danger"  title="Inactive">I</span>';
			})
			->addColumn('action', function ($row) {
				$action = ['row' => $row];
				return view("vendor::bank.action", $action)->render();
			})
			->rawColumns(['vendor_code','status','regional_segment','account_type','docs','action'])
			->make(true);
	}


	/*
	Use 	: create of index branch list
	Date 	: 10 March 2022
	Author 	: Kanaiya
	*/
	public function create()
	{
		$user			= Auth::guard(VENDOR_GUARD_WEB)->user();
		$vendor_id 		= $user->id;
		$regional_segment = $user->regional_segment;
		$countrys 		= CountryMaster::getAll();
		$accountList 	= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		$banks 			= VendorBanks::get();
		return view('vendor::bank.create', compact('countrys','accountList','banks','regional_segment','vendor_id'));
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
		$user			= Auth::guard(VENDOR_GUARD_WEB)->user();
		$vendor_id 		= $user->id;
		$regional_segment = $user->regional_segment;
		$bank_id 	 = decode($id);
		$request->request->add(['bank_id' => $bank_id]);
		$bank 		 = VendorBanks::getBanksData($request,false);
		$bank 		 = $bank[0];
		$bank->docs  = (!empty($bank->bank_docs))?$bank->bank_docs[0]['url']:[];
		$request->request->add(['edit' => 1]);
		$accountList = CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		return view('vendor::bank.edit', compact('bank','accountList','regional_segment','vendor_id'));
	}

	/*
	Use 	: Change status
	Date 	: 22/09/23
	Author 	: Hardik
	*/
	public function bankStatus(Request $request)
	{
		$company_id	= Auth::guard(VENDOR_GUARD_WEB)->user()->company_id;
		$userid		= Auth::guard(VENDOR_GUARD_WEB)->user()->companyuserid;
		$user_type 	= VENDOR_TYPE;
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
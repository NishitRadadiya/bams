<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\VendorMaster;
use DataTables;
use App\Facades\LiveServices;

class CompanyBranch extends Model
{
	use SoftDeletes;

	protected $table		= 'company_branches';
	protected $guarded		= ['id'];
	protected $dates		= ['deleted_at'];
	protected $timestemp 	= true;

	/*
	use 	: Store Or Company Branch
	Author 	: KANAIYALAL CHENVA
	date	: 20-01-2022
	*/

	public static function getBranch($id = null)
	{
		$branch = self::where(['company_id' => 1])->get();
		if (isset($id) && !empty($id)) {
			$branch = self::find($id);
		}
		return $branch;
	}

	/*
	use 	: list query of branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/

	public static function getBranchListQuery($request)
	{
		$branch_ids = (isset($request->branch_ids) && (!empty($request->branch_ids)) ? $request->branch_ids : "");
		$is_shipping= (isset($request->is_shipping) && (!empty($request->is_shipping)) ? $request->is_shipping : 0);
		$table		= new self;
		$table		= $table->getTable();
		$company_id = (isset($request->company_id) && (!empty($request->company_id)) ?$request->company_id : 1);
		$query		= self::select(
								"$table.*",
								DB::raw("state_master.state_name as state_name_data"),
								DB::raw("state_master.gst_state_code_id as gst_state_code"),
								DB::raw("city_master.city as city_name_data"),
								DB::raw("country_master.country_name  as country_name_data"),
								DB::raw("CONCAT($table.address1,' ,', $table.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',$table.zipcode) as full_address"),
								DB::raw("0 as vendor_id"))
						->leftJoin("country_master", "$table.country", "=", "country_master.country_id")
						->leftJoin("state_master", "$table.state", "=", "state_master.state_id")
						->leftJoin("city_master", "$table.city", "=", "city_master.city_id")
						->where(DB::raw("$table.company_id"), '=', $company_id);
		if (isset($request->ho_name) && !empty($request->ho_name)) {
			$query->where(DB::raw("$table.ho_name"), 'like', "%{$request->ho_name}%");
		}
		if (isset($request->address) && !empty($request->address)) {
			$query->where(function($q) use($request,$table){
				$q->where("$table.address1","like","%".$request->address."%")
				->orWhere("$table.address2","like","%".$request->address."%");
			});
		}
		if (isset($request->is_head_qtr) && !empty($request->is_head_qtr)) {
			$query->where(DB::raw("$table.is_head_qtr"), '=', "{$request->is_head_qtr}");
		}
		
		if (isset($request->city) && !empty($request->city)) {
			$query->where(DB::raw("$table.city"), '=', "{$request->city}");
		}
		if (isset($request->state) && !empty($request->state)) {
			$query->where(DB::raw("$table.state"), '=', "{$request->state}");
		}
		if (isset($request->gst_no) && !empty($request->gst_no)) {
			$query->where(DB::raw("$table.gst_no"), 'LIKE', "%{$request->gst_no}%");
		}
		if (isset($request->status) && !empty($request->status)) {
			$query->where(DB::raw("$table.is_active"), '=', "{$request->status}");
		}
		if (isset($request->branch_ids) && !empty($request->branch_ids)) {
			$query->whereIn(DB::raw("$table.id"),$request->branch_ids);
		}
		// is is_billing 0 than display all the address of billinng & billling
		if (isset($request->is_billing) && (!empty($request->is_billing))) {
			$query->where("$table.is_billing",$request->is_billing);
		}
		
		return $query;
	}

	/*
	use 	: list of branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function getAll($request)
	{
		$data = self::getBranchListQuery($request);
		$data = $data->orderBy('company_branches.id')->get();
		return $data;
	}

	/*
	use 	: list of branch Web
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function getAllBranchWeb($request)
	{
		$data = self::getBranchListQuery($request);
		$data = $data->orderBy('company_branches.id')->get();
		return DataTables::of($data)
				->addColumn('state_country', function ($row) {
					if (!empty($row['state_name_data']) && !empty($row['country_name_data'])) {
						return $row['state_name_data']." / ".$row['country_name_data'];
					} else if (!empty($row['state_name_data'])) {
						return $row['state_name_data'];
					} else if (!empty($row['country_name_data'])) {
						return $row['country_name_data'];
					} else {
						return "-";
					}
				})
				->editColumn('is_head_qtr', function ($row) {
					if ($row['is_head_qtr']) {
						return '<span class="badge badge-glow bg-success"  data-toggle="tooltip" title="Yes">Y</span>';
					} else {
						return '<span class="badge badge-glow bg-danger"  data-toggle="tooltip"  title="No">N</span>';
					}
				})
				->editColumn('is_active', function ($row) {
					if ($row['is_active']) {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Active">A</span>';
					} else {
						return '<span class="badge badge-glow bg-danger" data-toggle="tooltip" title="Inactive">I</span>';
					}
				})
				->addColumn('action', function ($row) {
					// $row->encid = encode($row['id']);
					$action = ['row' => $row];
					return view("company::branch.action", $action)->render();
				})
				->rawColumns(['state_country','is_head_qtr','is_active','action'])
				->make(true);
	}

	/*
	use 	: list of branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function getBranchListData($request, $user_id = 0)
	{
		$page 		= (isset($request->page) && !empty($request->page) ? $request->page : 1);
		$branch_id 	= (isset($request->branch_id) && !empty($request->branch_id) ? $request->branch_id : 0);
		$data 		= self::getBranchListQuery($request);
		if(isset($request->limit) && !empty($request->limit)){
			$data 	= $data->paginate($request->limit);
		}
		else{
			$data 	= $data->orderBy('id','desc')->get();
		}
		foreach ($data as $key => $value) {
			$company_state_id				= self::where('id', $value->id)->value('state');
			$com_state_code					= StateMaster::where('state_id', $company_state_id)->value('gst_state_code_id');
			$state_name_data 				= (isset($value->state_name_data) && !empty($value->state_name_data) ? $value->state_name_data : "");
			$city_name_data 				= (isset($value->city_name_data) && !empty($value->city_name_data) ? $value->city_name_data : "");
			$country_name_data 				= (isset($value->country_name_data) && !empty($value->country_name_data) ? $value->country_name_data : "");

			$data[$key]['state_code']		= $com_state_code;
			$data[$key]['state_name']		= $state_name_data;
			$data[$key]['city_name']		= $city_name_data;
			$data[$key]['country_name']		= $country_name_data;
		}
		return $data;
	}

	/*
	use 	: Creatre Or branch
	Author 	: Kanaiyalal Chenva
	date	: 28 March 2022
	*/
	public static function StoreCompanyBranch($request, $id = null)
	{
		try {
			$branch 						= new self;
			if (Auth::guard(COMPANY_GUARD_API)->check()) {
				$auth_companyuser 			= Auth::guard(COMPANY_GUARD_API)->user();
			} elseif (Auth::guard(COMPANY_GUARD_WEB)->check()) {
				$auth_companyuser 			= Auth::guard(COMPANY_GUARD_API)->user();
			}
			if (isset($id) && !empty($id)) {
				$branch 					= self::find($id);
				if ($branch) {
					$branch->updated_by 	= (isset($auth_companyuser) && !empty($auth_companyuser)) ? $auth_companyuser->companyuserid : 0;
				}
			} else {
				$branch->created_by 		= (isset($auth_companyuser) && !empty($auth_companyuser)) ? $auth_companyuser->companyuserid : 0;
			}
			if (!empty($branch)) {
				$branch->company_id         = (isset($request['company_id'])         && !empty($request['company_id']))          ? $request['company_id']            : "";
				$branch->is_head_qtr        = (isset($request['is_head_qtr'])        && !empty($request['is_head_qtr']))         ? $request['is_head_qtr']           : false;
				$branch->ho_name            = (isset($request['ho_name'])            && !empty($request['ho_name']))             ? $request['ho_name']               : "";
				$branch->address1           = (isset($request['address1'])           && !empty($request['address1']))            ? $request['address1']              : "";
				$branch->address2           = (isset($request['address2'])           && !empty($request['address2']))            ? $request['address2']              : "";
				$branch->city               = (isset($request['city_id'])            && !empty($request['city_id']))             ? $request['city_id']               : "";
				$branch->city_name          = (isset($request['city'])               && !empty($request['city']))                ? $request['city']                  : "";
				$branch->state              = (isset($request['state_id'])           && !empty($request['state_id']))            ? $request['state_id']              : "";
				$branch->state_name			= (isset($request['state'])              && !empty($request['state']))               ? $request['state']                 : "";
				$branch->country            = (isset($request['country_id'])         && !empty($request['country_id']))          ? $request['country_id']            : "";
				$branch->country_name       = (isset($request['country'])		 	 && !empty($request['country']))             ? $request['country']               : "";
				$branch->zipcode            = (isset($request['zipcode'])            && !empty($request['zipcode']))             ? $request['zipcode']               : "";
				$branch->nearest_landmark	= (isset($request['nearest_landmark'])	 && !empty($request['nearest_landmark']))	? $request['nearest_landmark']               : "";
				$branch->lat 				= (isset($request['lat'])            	 && !empty($request['lat']))				? $request['lat']              			 : "";
				$branch->lon 				= (isset($request['lon'])                && !empty($request['lon']))             ? $request['lon']               : "";
				$branch->phone_office       = (isset($request['phone_office'])       && !empty($request['phone_office']))        ? $request['phone_office']          : "";
				$branch->mobile             = (isset($request['mobile'])             && !empty($request['mobile']))              ? $request['mobile']                : "";
				$branch->fax                = (isset($request['fax'])                && !empty($request['fax']))                 ? $request['fax']                   : "";
				$branch->gst_no             = (isset($request['gst_no'])             && !empty($request['gst_no']))              ? $request['gst_no']                : "";
				$branch->cin_no             = (isset($request['cin_no'])             && !empty($request['cin_no']))              ? $request['cin_no']                : "";
				$branch->is_active          = (isset($request['is_active '])         && !empty($request['is_active']))           ? $request['is_active ']            : true;
				$branch->type               = (isset($request['type'])               && !empty($request['type']))                ? $request['type']                  : false;

				if ($branch->save()) {
					return $branch;
				} else {
					return false;
				}
			}
			return false;
		} catch (\Exception $e) {
			return $e;
		}
	}

	/*
		use 	: Delete Company Branch
		Author 	: KANAIYALAL CHENVA
		date	: 20-01-2022
	*/

	public static function CompnayBranchDestroy($id, $status)
	{
		if (isset($id) && !empty($id)) {
			$data = self::find($id);
			if ($data) {
				$data->is_active    =   $status;
				return ($data->save()) ? true : false;
			}
			return false;
		}
	}

    /*
	Use 	: Autocomplate Company Branch
	Date 	: 12 May 2022
	Author 	: Hasmukhi
	*/
	public static function autoComplateCompanyBranch($request){

		$user_id = 0;
		if (Auth::guard(COMPANY_GUARD_API)->check()) {
			$user_id 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
		} elseif (Auth::guard(COMPANY_GUARD_WEB)->check()) {
			$user_id 	= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		}
		$result 	= [];
		$terms 		= (isset($request->terms) && (!empty($request->terms)) ) ?  $request->terms : "";
		$is_billing	= (isset($request->is_billing) && (!empty($request->is_billing)) ) ?  $request->is_billing : "";
		$data 		= self::select('company_branches.*',
									DB::raw("CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',company_branches.zipcode) as full_address"),
									DB::raw("state_master.state_name as state_name"),
									DB::raw("state_master.gst_state_code_id as gst_state_code"),
									DB::raw("state_master.gst_state_code_id as state_code"),
									DB::raw("city_master.city as city_name"),
									DB::raw("country_master.country_name  as country_name"))
								->leftJoin("country_master","company_branches.country","=","country_master.country_id")
								->leftJoin("state_master","company_branches.state","=","state_master.state_id")
								->leftJoin("city_master","company_branches.city","=","city_master.city_id")
								->where('is_active',1);
		if(!empty($is_billing) && $is_billing == 1) {
			if(!empty($terms)) {
				$data->where(function($query) use ($terms) {
					$query->where("ho_name","like","%".trim($terms)."%");
					$query->orWhere("address1","like","%".trim($terms)."%");
					$query->orWhere("address2","like","%".trim($terms)."%");
				});
				$data->where('is_billing',1);
			}	
		} else {
			if(!empty($terms)) {
				$data->where(function($query) use ($terms) {
					$query->where("ho_name","like","%".trim($terms)."%");
					$query->orWhere("address1","like","%".trim($terms)."%");
					$query->orWhere("address2","like","%".trim($terms)."%");
				});
			}
			$allowed_locations = getAllowedLocations($user_id);
			if(!empty($allowed_locations)){
				$data->where(function($query) use ($allowed_locations) {
					$query->whereIn('id',array_unique($allowed_locations));
				});
			}
		}
		$result = $data->get();
		return $result;
	}

	/*
	Use 	: Get GST display code for company Branch
	Author 	: Axay Shah 
	Date 	: 30 July 2022
	*/
	public static function GetGSTDisplayCodeForBranch($branch_id=0){
		$stateID 	= CompanyBranch::where('id',$branch_id)->value('state');
		$stateID 	= ($stateID > 0) ? $stateID : 0;
		$stateCode 	= StateMaster::where('state_id',$stateID)->value('gst_state_code_id');
		return $stateCode;
	}
	/*
	Use 	: Get GST display code for company Branch
	Author 	: Axay Shah 
	Date 	: 30 July 2022
	*/
	public static function GetCompanyRegisterOffice($company_id=0,$branch_id=0,$is_ho=0){
		$data = CompanyBranch::select(DB::raw(
				"CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',zipcode) as com_register_office"),
			'company_branches.gst_no as com_register_gst_no')
			->leftJoin("country_master", "company_branches.country", "=", "country_master.country_id")
			->leftJoin("state_master", "company_branches.state", "=", "state_master.state_id")
			->leftJoin("city_master", "company_branches.city", "=", "city_master.city_id");
			if($company_id > 0){
				$data->where('company_id',$company_id);
			}
			if($branch_id > 0){
				$data->where("id",$branch_id);
			}
			if($is_ho > 0){
				$data->where("is_head_qtr",1);
			}
		$result = $data->first();
	}

	/*
	Use 	: Get Company Branch Details by id
	Author 	: Axay Shah 
	Date 	: 18 Aug 2022
	*/
	public static function GetCompanyBranchFullAddress($branch_id=0){
		$full_address = '';
		$data 	= CompanyBranch::select(DB::raw(
				"CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',zipcode) as full_address"),
			'company_branches.gst_no as com_register_gst_no')
			->leftJoin("country_master", "company_branches.country", "=", "country_master.country_id")
			->leftJoin("state_master", "company_branches.state", "=", "state_master.state_id")
			->leftJoin("city_master", "company_branches.city", "=", "city_master.city_id")
			->where("company_branches.id",$branch_id)->first();
			if($data){
				$full_address = $data->full_address;
			}

		return $full_address;
	}

	/*
	Use 	: Get DropDown For Location
	Author 	: Axay Shah 
	Date 	: 02 Dec 2022
	*/
	public static function GetLocationList($company_id=1){
		$data 	= CompanyBranch::select("ho_name","id")->where("is_active",1);
		if($company_id > 0){
			$data->where("company_id",$company_id);
		}
		$result = $data->get()->toArray();
		return $result;
	}

}

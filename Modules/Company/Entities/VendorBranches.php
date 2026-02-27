<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\Entities\StateMaster;
use App\Models\MediaMaster;
use App\Models\PushNotification;
use App\Models\PushNotificationAction;
use Modules\Company\Entities\VendorMaster;
use Modules\Admin\Entities\CityMaster;
use Modules\Admin\Entities\CountryMaster;
use Modules\Admin\Entities\CompanyUser;
use App\Facades\LiveServices;
use Modules\Company\Entities\CompanyLog;
use DataTables;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class VendorBranches extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'vendor_branches';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;

	/*
	use 	: list query of branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function getBranchListQuery($request,$vendor_id=0) {
		$table			= new self;
		$table			= $table->getTable();
		$branch_check 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$keyword 		= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");
		$branch_status = (isset($request->branch_status) && !empty($request->branch_status)) ? $request->branch_status : "";
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)): "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$query			= self::select("$table.*",
								DB::raw("state_master.state_name as state_name"),
								DB::raw("vendor_master.name as vendor_name"),
								DB::raw("vendor_master.vendor_code as vendor_code"),
								DB::raw("vendor_master.ons_code as ons_code"),
								'vendor_master.regional_segment',
								DB::raw("state_master.gst_state_code_id as ven_state_code"),
								DB::raw("city_master.city as city_name"),
								DB::raw("country_master.country_name  as country_name"),
								DB::raw("CONCAT($table.address,',',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',$table.zipcode) as full_address"),
								DB::raw("vendor_banks.name_of_bank as name_of_bank"),
								DB::raw("vendor_banks.bank_branch as bank_branch"),
								DB::raw("vendor_banks.branch_address as branch_address"),
								DB::raw("vendor_banks.account_type as account_type"),
								DB::raw("vendor_banks.branch_account_no as branch_account_no"),
								DB::raw("vendor_banks.ifsc_code as ifsc_code"),
								DB::raw("vendor_banks.bank_docs as bank_docs"),
								DB::raw("vendor_banks.id as bank_id")
							)
						->leftJoin("vendor_master","$table.vendor_id","=","vendor_master.id")
						->leftJoin("country_master","$table.country","=","country_master.country_id")
						->leftJoin("state_master","$table.state","=","state_master.state_id")
						->leftJoin("city_master","$table.city","=","city_master.city_id")
						->leftJoin("vendor_banks","$table.bank_id","=","vendor_banks.id")
						->orderBy("$table.id",'desc');
						
		if(!empty($vendor_id)){
			$query->where(DB::raw("$table.vendor_id"), $vendor_id);
		}
		if (!empty($keyword)) {
			$query->where(function($query) use ($keyword,$table) {
				$query->where(DB::raw("$table.address"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("$table.ho_name"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("state_master.state_name"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("city_master.city"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("country_master.country_name"),"like","%".trim($keyword)."%");
			});
		}
		if(isset($request->ho_name) && !empty($request->ho_name)){
			$query->where(DB::raw("$table.ho_name"), 'like', "%{$request->ho_name}%");
		}
		if(isset($request->is_head_qtr)){
			if($request->is_head_qtr == 0){
				$query->where(DB::raw("$table.is_head_qtr"), '!=', "1");
			} else if($request->is_head_qtr == '1'){
				$query->where(DB::raw("$table.is_head_qtr"), '=', "1");
			}
		}
		if(isset($request->address) && !empty($request->address)){
			$query->where(DB::raw("$table.address"), 'LIKE', "%{$request->address}%");
		}
		if(isset($request->city) && !empty($request->city)){
			$query->where(DB::raw("$table.city"), '=', "{$request->city}");
		}
		if(isset($request->state) && !empty($request->state)){
			$query->where(DB::raw("$table.state"), '=', "{$request->state}");
		}
		if(isset($request->gst_no) && !empty($request->gst_no)){
			$query->where(DB::raw("$table.gst_no"), 'LIKE', "%{$request->gst_no}%");
		}
		if(isset($request->ons_code) && !empty($request->ons_code)){
			$query->where(DB::raw("vendor_master.ons_code"), 'LIKE', "%{$request->ons_code}%");
		}
		if(isset($request->vendor_code) && !empty($request->vendor_code)){
			$query->where(DB::raw("vendor_master.vendor_code"), 'LIKE', "%{$request->vendor_code}%");
		}
		if(isset($request->vendor_name) && !empty($request->vendor_name)){
			$query->where(DB::raw("vendor_master.name"), 'LIKE', "%{$request->vendor_name}%");
		}
		if($branch_check == '1'){
			$query->where(DB::raw("$table.is_active"), '!=', "0");
		}
		if(isset($request->status) ){
			if($request->status == '0'){
				$query->where(DB::raw("$table.is_active"), '!=', "1");
			} else if($request->status == '1'){
				$query->where(DB::raw("$table.is_active"), '=', "{$request->status}");
			}
		}
		if(isset($request->company_id) && !empty($request->company_id)){
			$query->where("$table.company_id",$request->company_id);
		}
		if (!empty($start_date) && !empty($end_date)) {
			$query->whereBetween("$table.created_at", [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$query->where("$table.created_at", ">=", $start_date." 00:00:00")
				->where("$table.created_at", "<=", $start_date." 23:59:59");
		} elseif (!empty($end_date)) {
			$query->where("$table.created_at", ">=", $end_date." 00:00:00")
					->where("$table.created_at", "<=", $end_date." 23:59:59");
		}
		return $query;
	}

	/*
	use 	: list of branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function getAll($request,$paginate=false,$count=0) {
		$page 	= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 	= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$data = self::getBranchListQuery($request);

		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->get()->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if($count == 0) {
				$data 	= $data->skip($start)->take($length);
			}
			if($paginate){
				$result = $data->paginate($limit);
			} else {
				$result = $data->get();
			}
		}
		return $result;
	}

	/*
	Use 	: bracnh list on web
	Author 	: Hamsukhi
	Date 	: 30 June 2022
	*/
	public static function branchListWeb($request,$paginate=false) {
		$data 			= self::getAll($request,$paginate);
		$totalRecord 	= self::getAll($request,$paginate,1);
		$start 			= ($request->start) ? $request->start : 0;
		return  DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord
			])
			->addIndexColumn('id')
			->addColumn('state_country', function ($row) {
				return $row['state_name'] . '/' . $row['country_name'];
			})
			->editColumn('vendor_code',function($row) {
				$linktext = '<a title="View Vendor Details" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row->vendor_id)]).'" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.'"><b class="text-sm">'.$row->vendor_code.'</b></a>';
				return $linktext;
			})
			->editColumn('ons_code',function($row) {
				$linktext = '<a title="View Vendor Details" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row->vendor_id)]).'" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.'"><b class="text-sm">'.$row->ons_code.'</b></a>';
				return $linktext;
			})
			->editColumn('ho_name',function($row) {
				$linktext = '<a title="View Branch Details" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.branch.view-vendor-branch',['id'=>encode($row->id)]).'" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.' ('.$row->ho_name.')"><b class="text-sm">'.$row->ho_name.'</b></a>';
				return $linktext;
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
				return view("company::vendor.branch.action", $action)->render();
			})
			->rawColumns(['state_country', 'is_active', 'vendor_code','ons_code','action','ho_name'])
			->make(true);
	}

	/*
	use 	: list of branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function getBranchListData($request,$vendor_id=0) {
		$page 		= (isset($request->page) && !empty($request->page) ? $request->page : 1);
		$limit 		= (isset($request->limit) && !empty($request->limit) ? $request->limit : LIMIT_PAGE);
		$branch_id 	= (isset($request->branch_id) && !empty($request->branch_id) ? $request->branch_id : 0);
		$data 		= self::getBranchListQuery($request);
		$data 		= $data->paginate($limit);
		foreach($data as $key=>$value){
			$company_state_id				= self::where('id',$value->id)->value('state');
			$com_state_code					= StateMaster::where('state_id',$company_state_id)->value('gst_state_code_id');
			$data[$key]['state_code']		= $com_state_code;
		}
		return $data;
	}

	/*
	use 	: store vendor branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function StoreBranch($request,$branch_id=0,$vendor_id=0,$branchFlag=false)
	{
		try{
			$company_id = 0;
			$created_by = 0;
			$user_type 	= 0;
			if(Auth::guard(VENDOR_GUARD_WEB)->check()){
				$company_id 	= auth(VENDOR_GUARD_WEB)->user()->company_id;
				$created_by 	= auth(VENDOR_GUARD_WEB)->user()->id;
				$user_type 		= VENDOR_TYPE;
			}else if(Auth::guard(COMPANY_GUARD_WEB)->check()){
				$company_id 	= auth(COMPANY_GUARD_WEB)->user()->company_id;
				$created_by 	= auth(COMPANY_GUARD_WEB)->user()->companyuserid;
				$user_type 		= COMPANY_USER_TYPE;
			}else if(Auth::guard(VENDOR_GUARD_API)->check()){
				$company_id 	= auth(VENDOR_GUARD_API)->user()->company_id;
				$created_by 	= auth(VENDOR_GUARD_API)->user()->id;
				$user_type 		= VENDOR_TYPE;
			}else if(Auth::guard(COMPANY_GUARD_API)->check()){
				$company_id 	= auth(COMPANY_GUARD_API)->user()->company_id;
				$created_by 	= auth(COMPANY_GUARD_API)->user()->companyuserid;
				$user_type 		= COMPANY_USER_TYPE;
			}
			$company_id         = (isset($request->company_id) && !empty($request->company_id)) ? $request->company_id: $company_id;
			$vendor_id         	= (isset($request->vendor_id) && !empty($request->vendor_id)) ? $request->vendor_id: $vendor_id;
			$regional_segment   = (isset($request->regional_segment) && !empty($request->regional_segment)) ? $request->regional_segment : VendorMaster::where('id', $vendor_id)->value('regional_segment');

			$is_head_qtr_count  = self::where('vendor_id',$vendor_id)->where('company_id',$company_id)->count();
			$request_head_qtr 	= (isset($request->is_head_qtr) && (!empty($request->is_head_qtr))) ? $request->is_head_qtr : 0;
			$ho_name            = (isset($request->ho_name) && !empty($request->ho_name)) ? $request->ho_name : "Other Branch";
			$address          	= (isset($request->address) && !empty($request->address)) ? $request->address : "";
			$nearest_landmark  	= (isset($request->nearest_landmark) && !empty($request->nearest_landmark)) ? $request->nearest_landmark : "";
			$zipcode            = (isset($request->zipcode) && !empty($request->zipcode)) ? $request->zipcode : "";
			$phone_office       = (isset($request->phone_office) && !empty($request->phone_office)) ? $request->phone_office : "";
			$mobile             = (isset($request->mobile) && !empty($request->mobile)) ? $request->mobile : "";
			$fax                = (isset($request->fax) && !empty($request->fax)) ? $request->fax : "";
			$gst_no             = (isset($request->gst_no) && !empty($request->gst_no) && $regional_segment==1) ? $request->gst_no : "";
			$lat             	= (isset($request->lat) && !empty($request->lat)) ? $request->lat : "";
			$lon             	= (isset($request->lon) && !empty($request->lon)) ? $request->lon : "";
			$cin_no             = (isset($request->cin_no) && !empty($request->cin_no) && $regional_segment==1) ? $request->cin_no : "";

			$directBranch       = (isset($request->directBranch) && !empty($request->directBranch)) ? $request->directBranch : "";

			$banks 				= (isset($request->banks) && !empty($request->banks)) ? $request->banks : "";

			$is_active          = (isset($request->is_active) && !empty($request->is_active)) ? $request->is_active : 0;
			$type               = (isset($request->type) && !empty($request->type)) ? $request->type : false;
			$gst_registered 	= (isset($request->gst_registered) && (!empty($request->gst_registered)) ? $request->gst_registered : 0);

			$gst_registered 	= ($regional_segment==2)?0:$gst_registered;

			$country_id 		= (isset($request->country_id) && !empty($request->country_id) ? $request->country_id : 0);
			$state_id			= (isset($request->state_id) && !empty($request->state_id) ? $request->state_id : 0);
			$city_id 			= (isset($request->city_id) && !empty($request->city_id) ? $request->city_id : 0);
			$country_name 		= CountryMaster::where('country_id', $country_id)->value('country_name');
			$state_name 		= StateMaster::where('state_id', $state_id)->value('state_name');
			$city_name 			= CityMaster::where('city_id', $city_id)->value('city');
			$city               = (isset($request->city) && !empty($request->city)) ? $request->city : $city_name;
			$state              = (isset($request->state) && !empty($request->state)) ? $request->state : $state_name;
			$country            = (isset($request->country) && !empty($request->country)) ? $request->country : $country_name;
			$bank_id			= (isset($request->bank_id) && !empty($request->bank_id) ? $request->bank_id : 0);
			$user_id_data 		= UserIdByUserType($user_type);
			$user_name_data		= UserNameByUserType($user_type);
			$branch_gst_no 		= "";
			$flag 				= false;

			if(empty($user_id_data)){
				$user_id_data 	= $vendor_id;
			}
			if(empty($user_name_data)){
				$user_name_data = VendorMaster::where('id',$vendor_id)->value('name');
			}
			if (empty($country_id)) {
				$country_id = CountryMaster::SaveCountry($country);
			}
			if (empty($state_id)) {
				$state_id 	= StateMaster::AddStateData($state);
			}
			if (empty($city_id) && !empty($state_id)) {
				$city_id 	= CityMaster::AddLocationData($city, $state_id);
			}
			$branch_data_id 	= 0;
			$branch 			= new self;
			$branch_address 	= '';
			$currentStatus      = '';
			$is_approved 		= '';
			if (isset($branch_id) && !empty($branch_id)) {
				$branch 					= self::find($branch_id);
				$currentStatus 				= (isset($branch->is_approved) && (!empty($branch->is_approved)) ? $branch->is_approved : "");
				$is_head_qtr_count        	= self::where('vendor_id',$vendor_id)->where('id','!=',$branch_id)->where('company_id',$company_id)->count();
				$branch_gst_no 				= (isset($branch->gst_no) && (!empty($branch->gst_no)) ? $branch->gst_no : "");
				$branch_address 			= (isset($branch->address) && (!empty($branch->address)) ? $branch->address  : "");
				$branch->ho_name			= ($is_head_qtr_count > 0) ? $ho_name : "Head Office";
				$is_active 					= ($currentStatus==REJECT_BRANCH_STATUS) ? Inactive : $is_active;
				$is_approved 				= ($currentStatus==REJECT_BRANCH_STATUS && $is_active == 0) ? 0 : $is_approved;
				if($is_active==0) {
					$count 					= self::where('vendor_id',$vendor_id)->where('id','!=',$branch_id)->where('is_active',1)->count();
					if($count == 0) {
						$flag = true;
					}
				}
			} else {
				$branch->is_head_qtr 		= ($is_head_qtr_count > 0) ? 0 : 1;
				$branch->ho_name			= ($is_head_qtr_count > 0) ? $ho_name : "Head Office";
			}
			if (!empty($branch)) {
				$branch->company_id 		= $company_id;
				$branch->vendor_id 			= $vendor_id;
				$branch->bank_id 			= $bank_id;
				$branch->address 			= $address;
				$branch->nearest_landmark 	= $nearest_landmark;
				$branch->city 				= $city_id;
				$branch->city_name			= $city_name;
				$branch->state 				= $state_id;
				$branch->state_name			= $state_name;
				$branch->country 			= $country_id;
				$branch->country_name		= $country;
				$branch->zipcode 			= $zipcode;			
				$branch->lat 				= $lat;
				$branch->lon 				= $lon;
				$branch->phone_office 		= $phone_office;
				$branch->mobile 			= $mobile;
				$branch->fax 				= $fax;
				$branch->gst_registered 	= $gst_registered;
				$branch->gst_no 			= $gst_no;
				$branch->cin_no 			= $cin_no;
				$branch->is_active 			= $is_active;
				$branch->is_approved 		= $is_approved;
				if($request_head_qtr && !empty($branch->zipcode) && $branch->zipcode != $zipcode){
					$flag 					= true;
				}
				if($request_head_qtr && !empty($branch_gst_no) && $branch_gst_no != $gst_no){
					$flag 					= true;
				}
				if($request_head_qtr && !empty($branch_address) && $branch_address != $address){
					$flag 					= true;
				}
				$branch->type 				= $type;
				$branch->created_by 		= $user_id_data;
				$branch->created_by_type	= $user_type;
				if (isset($branch_id) && !empty($branch_id)) {
					$branch->updated_by 		= $user_id_data;
					$branch->updated_by_type	= $user_type;
				}
				if ($branch->save()) {
					$branch_data_id = $branch->id;
					//$storage_path 	= 'vendor/branch/' . $branch_id;
					if(empty($bank_id) && $directBranch==1) {
						if(!empty($banks)) {
							$bank_id 	= VendorBanks::StoreVendorBank($request->merge(['vendor_id' => $vendor_id, 'branch_id' => $branch_data_id, 'request_head_qtr' => $request_head_qtr, 'directBranch' => $directBranch]));
							self::where('id',$branch_data_id)->update(["bank_id" => $bank_id]);
						}
					}
					$storage_path 	= 'vendor/' . $vendor_id;
					if(!VENDOR_BRANCH_VERIFY_FLAG){
						if($request_head_qtr) {
							self::where('vendor_id',$vendor_id)->where('id','!=',$branch_data_id)->update(["is_head_qtr" => 0]);
							self::where('vendor_id',$vendor_id)->where('id',$branch_data_id)->update(["is_head_qtr" => $request_head_qtr]);
						}
					}
					if($request->hasFile('gst_docs') && $regional_segment==1) {
						$flag 				= ($request_head_qtr) ? true : false;
						$company_id			= VendorMaster::where('id', $vendor_id)->value('company_id');
						$image				= $request->file('gst_docs');
						$mediaObj			= new MediaMaster();
						$media_array_data 	= array('filename' => $request->file('gst_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
					
						$media_business_img	= $mediaObj->UploadMedia($request,"gst_docs",$storage_path,$vendor_id=0,$company_id);

						self::where('id',$branch_data_id)->update(['gst_docs'=>$media_business_img->id]);
					}
					if($flag){
						if(!$branchFlag) {
							VendorMaster::where('id',$vendor_id)->update(['is_approved' => IS_NOT_APPROVE]);
						}
					}
				}
				if (isset($branch_id) && !empty($branch_id)) {
					SaveCompanyActionLog((new CompanyLog)->actionVendorBranchUpdate,$branch_data_id,"Branch Updated","vendor_branches",$user_id_data,$user_name_data,'',$user_type);

					if($is_head_qtr_count > 0) {
						$title 						= trans('message.VENDOR_BRANCH_UPDATED_TITLE',["NAME" => $user_name_data]);
						$message 					= trans('message.VENDOR_BRANCH_UPDATED_MESSAGE',["BRANCH" => $ho_name,"NAME" => $user_name_data]);
						$notification_action_id 	= (new PushNotificationAction)->actionBranchUpdate;
						$customeData 				= array("id" => $branch_id,"status"=>$notification_action_id);
						
						$TrnVendorApprove 			= (new CompanyTransaction)->TrnVendorApprove;
						$companyusers     			= CompanyUser::select('companyuserid')->join('company_group_rights_trn','company_user.user_type','=','company_group_rights_trn.group_id')->where('company_user.is_active',Active)->where('company_user.companyuserid','!=',$user_id_data)->where('company_group_rights_trn.trnid',$TrnVendorApprove)->get()->toArray();
						if(!empty($companyusers)) {
							foreach($companyusers as $value) {
								PushNotification::sendPushNotificationToUser($user_id_data,$value['companyuserid'],$user_type,COMPANY_USER_TYPE,$vendor_id,$notification_action_id,"vendor_branches",$title,$message,$customeData,'','',true);
							}
						}
					}
				} else {
					SaveCompanyActionLog((new CompanyLog)->actionVendorBranchStore,$branch_data_id,"Branch Created","vendor_branches",$user_id_data,$user_name_data,'',$user_type);

					if($is_head_qtr_count > 0) {
						$title 						= trans('message.VENDOR_BRANCH_CREATED_TITLE',["NAME" => $user_name_data]);
						$message 					= trans('message.VENDOR_BRANCH_CREATED_MESSAGE',["BRANCH" => $ho_name,"NAME" => $user_name_data]);
						$notification_action_id 	= (new PushNotificationAction)->actionBranchCreate;
						$customeData 				= array("id" => $branch_data_id,"status"=>$notification_action_id);
						$TrnVendorApprove = (new CompanyTransaction)->TrnVendorApprove;
						$companyusers     = CompanyUser::select('companyuserid')->join('company_group_rights_trn','company_user.user_type','=','company_group_rights_trn.group_id')->where('company_user.is_active',Active)->where('company_user.companyuserid','!=',$user_id_data)->where('company_group_rights_trn.trnid',$TrnVendorApprove)->get()->toArray();
						if(!empty($companyusers)) {
							foreach($companyusers as $value) {
								PushNotification::sendPushNotificationToUser($user_id_data,$value['companyuserid'],$user_type,COMPANY_USER_TYPE,$vendor_id,$notification_action_id,"vendor_branches",$title,$message,$customeData);
							}
						}
					}
				}
			}
			return $branch_data_id;
		}catch(\Exception $e){
			prd($e->getMessage()." ".$e->getFile());
		}
	}

	/*
	use 	: branch data by id
	Author 	: Hasmukhi
	date	: 20 April 2022
	*/
	public static function getBranchById($request,$vendor_id=0,$branch_id=0) {
		$user_id 			= (isset($request->user_id) && !empty($request->user_id) ? $request->user_id : 0);
		$group_id 			= (isset($request->group_id) && (!empty($request->group_id)) ? $request->group_id : "");
		$created_by_name 	= "";
		$data = self::select('vendor_branches.*',

								DB::raw("vendor_branches.mobile as branch_mobile_no"),
								DB::raw("vendor_master.name as vendor_name"),
								DB::raw("vendor_master.vendor_code as vendor_code"),
								DB::raw("vendor_master.email as email"),
								DB::raw("vendor_master.mobile as mobile"),
								DB::raw("state_master.state_name as state_name"),
								DB::raw("state_master.gst_state_code_id as ven_state_code"),
								DB::raw("city_master.city as city_name"),
								DB::raw("vendor_banks.name_of_bank as name_of_bank"),
								DB::raw("vendor_banks.bank_branch as bank_branch"),
								DB::raw("vendor_banks.branch_address as branch_address"),
								DB::raw("vendor_banks.account_type as account_type"),
								DB::raw("vendor_banks.branch_account_no as branch_account_no"),
								DB::raw("vendor_banks.ifsc_code as ifsc_code"),
								DB::raw("vendor_banks.bank_docs as bank_docs"),
								DB::raw("vendor_banks.id as bank_id"),
								DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
								DB::raw("country_master.country_name  as country_name"))								
						->leftJoin("vendor_master","vendor_branches.vendor_id","=","vendor_master.id")
						->leftJoin("vendor_banks","vendor_banks.id","=","vendor_branches.bank_id")
						->leftJoin("country_master","vendor_branches.country","=","country_master.country_id")
						->leftJoin("state_master","vendor_branches.state","=","state_master.state_id")
						->leftJoin("city_master","vendor_branches.city","=","city_master.city_id")
						->leftJoin("company_user as APPROVER","APPROVER.companyuserid","=","vendor_branches.approved_by")
						->where('vendor_branches.id',$branch_id);
		$result = $data->first();
		$gst_docs			= (isset($result->gst_docs) && !empty($result->gst_docs) ? MediaMaster::getMediaFromStorageById($result->gst_docs) : []);
		$bank_docs			= (isset($result->bank_docs) && !empty($result->bank_docs) ? MediaMaster::getMediaFromStorageById($result->bank_docs) : []);
		$created_by_type	= (isset($result->created_by_type) && !empty($result->created_by_type) ? $result->created_by_type : "");
		$created_by			= (isset($result->created_by) && !empty($result->created_by) ? $result->created_by : "");
		$approved_by_name	= (isset($result->approved_by_name) && !empty($result->approved_by_name) ? $result->approved_by_name : "");
		if($created_by_type == VENDOR_TYPE){
			$created_by_name= VendorMaster::where('id',$created_by)->value('name');
		} else {
			$created_by_name= CompanyUser::where('companyuserid',$created_by)->value(DB::raw("CONCAT(firstname,' ',lastname)"));
		}
		$result["gst_docs"] 		= $gst_docs;
		$result["bank_docs"] 		= $bank_docs;
		$result["created_by_name"] 	= $created_by_name;
		$result["approved_by_name"] = $approved_by_name;

		$isVendorApprove		    = (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		$result["can_approve"]		= ($isVendorApprove==1 && $created_by!=$user_id)?1:0;

		return $result;
	}

	/*
	Use 	: Autocomplate vendor Branch
	Date 	: 17 May 2022
	Author 	: Hasmukhi
	*/
	public static function autoComplateVendorBranch($request) {
		$result 	= [];
		$terms 		= (isset($request->terms) && (!empty($request->terms)) ) ?  $request->terms : "";
		$vendor_id 	= (isset($request->vendor_id) && (!empty($request->vendor_id)) ) ?  $request->vendor_id : "";
		$domestic 	= (isset($request->domestic) && (!empty($request->domestic)) ) ?  $request->domestic : "";
		$data 		= self::select('vendor_branches.*',
								DB::raw("state_master.state_name as state_name"),
								DB::raw("state_master.gst_state_code_id as ven_state_code"),
								DB::raw("city_master.city as city_name"),
								DB::raw("country_master.country_name  as country_name"),
								'vendor_master.regional_segment')
						->leftJoin("country_master","vendor_branches.country","=","country_master.country_id")
						->leftJoin("state_master","vendor_branches.state","=","state_master.state_id")
						->leftJoin("city_master","vendor_branches.city","=","city_master.city_id")
						->leftJoin("vendor_master","vendor_branches.vendor_id","=","vendor_master.id");
		if(!empty($vendor_id)){
			$data->where('vendor_id',$vendor_id);
			$data->where('is_active',1);
		}
		if(!empty($domestic)){
			$data->where('regional_segment',1);
		}
		if(!empty($terms)) {
			$data->where(function($query) use ($terms) {
				$query->where("ho_name","like","%".trim($terms)."%");
				$query->orWhere("address","like","%".trim($terms)."%");
			});
		}
		$result = $data->get();
		return $result;
	}

	/*
	Use 	: Change Status
	Date 	: 29 June 2022
	Author 	: Hasmukhi
	*/
	// public static function ChangeStatus($request,$branch_id) {
	// 	$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
	// 	$user_id_data 	= UserIdByUserType($user_type);
	// 	$user_name_data	= UserNameByUserType($user_type);
	// 	$VendorBranch 	= self::find($branch_id);
	// 	$change_by 		= UserNameByUserType($user_type);
	// 	if (!empty($VendorBranch)) {
	// 		if ($VendorBranch->is_active == 0) {
	// 			$VendorBranch->is_active = 1;
	// 			$VendorBranch->save();
	// 			return $VendorBranch->is_active;
	// 		} else {
	// 			$VendorBranch->is_active = 0;
	// 			$VendorBranch->save();
	// 			return $VendorBranch->is_active;
	// 		}
	// 	}
	// }

	/*
	Use 	: Change Status
	Date 	: 09 Sep 2022
	Author 	: Shubham
	*/
	public static function ChangeStatus($request,$decode_id) {
		$decode_id 			= (isset($decode_id) && (!empty($decode_id)) ? $decode_id : 0);
		$user_type 			= COMPANY_USER_TYPE;
		$user_id_data 		= UserIdByUserType($user_type);
		$user_name_data		= UserNameByUserType($user_type);
		$VendorBranch 		= self::find($decode_id);
		$vendor_id 			= $VendorBranch->vendor_id;

		if (!empty($VendorBranch)) {
			if ($VendorBranch->is_active == 0) {
				$VendorBranch->is_active = 1;
				$VendorBranch->save();
				SaveCompanyActionLog((new CompanyLog)->actionVendorBranchChangeStatus,$decode_id,"Branch Status Changed","vendor_branches",$user_id_data,$user_name_data);
				return $VendorBranch->is_active;
			} else if ($VendorBranch->is_active == 1){
				$count 		= self::where('vendor_id',$vendor_id)->where('id','!=',$decode_id)->where('is_active',1)->count();
				if($count == 0) {
					return 2;
				}
				$VendorBranch->is_active = 0;
				$VendorBranch->save();
				SaveCompanyActionLog((new CompanyLog)->actionVendorBranchChangeStatus,$decode_id,"Branch Status Changed","vendor_branches",$user_id_data,$user_name_data);
				return $VendorBranch->is_active;
			}
		}
	}

	/*
	Use 	: Vendor Branch Approval
	Date 	: 01 July 2022
	Author 	: Hasmukhi
	*/
	public static function approveVendorBranch($request,$branch_id)
	{
		$remark 			= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$user_type 			= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
		$user_id 			= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : "");
		$status 			= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		$VendorBranchData 	= self::find($branch_id);
		$user_id_data 		= UserIdByUserType($user_type);
		$user_name_data		= UserNameByUserType($user_type);
		$vendor_branch_id 	= 0;
		if(!empty($VendorBranchData))
		{
			$VendorBranchData->is_approved 		= $status;
			$VendorBranchData->is_active		= $status;
			$VendorBranchData->approved_by 		= $user_id;
			$VendorBranchData->approved_at 		= CURRENTDATETIME();
			if($VendorBranchData->save())
			{
				$vendor_branch_id 		= $VendorBranchData->id;
				if(isset($request->status) && !empty($request->status) && ($request->status == 1)){
					SaveCompanyActionLog((new CompanyLog)->actionVendorBranchApprove,$branch_id,"Vendor Branch approved","vendor_branches",$user_id_data,$user_name_data);
				} else {
					SaveCompanyActionLog((new CompanyLog)->actionVendorBranchApprove,$branch_id,"Vendor Branch reject","vendor_branches",$user_id_data,$user_name_data);
				}
			}
		}
		return $vendor_branch_id;
	}

	/*
	Use 	: Get GST display code for vendor Branch
	Author 	: Axay Shah 
	Date 	: 30 July 2022
	*/
	public static function GetGSTDisplayCodeForVendorBranch($branch_id=0){
		$stateID 	= self::where('id',$branch_id)->value('state');
		$stateID 	= ($stateID > 0) ? $stateID : 0;
		$stateCode 	= StateMaster::where('state_id',$stateID)->value('gst_state_code_id');
		return $stateCode;
	}
	/*
	use 	: branch data by id
	Author 	: Hasmukhi
	date	: 20 April 2022
	*/
	public static function GetVendorBranchByID($branch_id=0) {
		$created_by_name 	= "";
		$data = self::select('vendor_branches.*',
								DB::raw("vendor_master.name as vendor_name"),
								DB::raw("vendor_master.vendor_code as vendor_code"),
								DB::raw("vendor_master.email as email"),
								DB::raw("vendor_master.mobile as mobile"),
								DB::raw("state_master.state_name as state_name"),
								DB::raw("state_master.gst_state_code_id as ven_state_code"),
								DB::raw("city_master.city as city_name"),
								DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
								DB::raw("country_master.country_name  as country_name"))								
						->leftJoin("vendor_master","vendor_branches.vendor_id","=","vendor_master.id")
						->leftJoin("country_master","vendor_branches.country","=","country_master.country_id")
						->leftJoin("state_master","vendor_branches.state","=","state_master.state_id")
						->leftJoin("city_master","vendor_branches.city","=","city_master.city_id")
						->leftJoin("company_user as APPROVER","APPROVER.companyuserid","=","vendor_branches.approved_by")
						->where('vendor_branches.id',$branch_id);
		$result = $data->first();
		$gst_docs			= (isset($result->gst_docs) && !empty($result->gst_docs) ? MediaMaster::getMediaFromStorageById($result->gst_docs) : []);
		$created_by_type	= (isset($result->created_by_type) && !empty($result->created_by_type) ? $result->created_by_type : "");
		$created_by			= (isset($result->created_by) && !empty($result->created_by) ? $result->created_by : "");
		$approved_by_name	= (isset($result->approved_by_name) && !empty($result->approved_by_name) ? $result->approved_by_name : "");
		if($created_by_type == VENDOR_TYPE){
			$created_by_name= VendorMaster::where('id',$created_by)->value('name');
		} else {
			$created_by_name= CompanyUser::where('companyuserid',$created_by)->value(DB::raw("CONCAT(firstname,' ',lastname)"));
		}
		$result["gst_docs"] 		= $gst_docs;
		$result["created_by_name"] 	= $created_by_name;
		$result["approved_by_name"] = $approved_by_name;
		return $result;
	}
}
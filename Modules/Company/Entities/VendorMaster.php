<?php

namespace Modules\Company\Entities;

use App\Models\MasterCodes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\Admin\Entities\CityMaster;
use Modules\Admin\Entities\CountryMaster;
use Modules\Admin\Entities\StateMaster;
use Modules\Admin\Entities\Company;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Models\MediaMaster;
use SoareCostin\FileVault\Facades\FileVault;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Facades\LiveServices;
use Modules\Company\Entities\CompanyLog;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\BamsLoginDetails;
use Modules\Company\Entities\VendorDisclosureOfRelPartyMaster;
use Modules\Company\Entities\VendorServices;
use Modules\Company\Entities\VendorBanks;
use Modules\Admin\Entities\CompanyUser;
use App\Models\PushNotification;
use App\Models\ReferenceVerificationMaster;
use App\Models\SendSMSAction;
use App\Models\PushNotificationAction;
use App\Classes\SendSMS;
use DataTables;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class VendorMaster extends Authenticatable implements JWTSubject, Auditable
{
	use SoftDeletes;
	use AuditableTrait;
	protected $table 		= 'vendor_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	protected $dates 		= ['deleted_at'];
	protected $timestemp 	= true;

	protected $hidden 		= [ 'password'];

	public function getJWTIdentifier()
	{
		return $this->getKey();
	}

	public function getJWTCustomClaims()
	{
		return [];
	}

	public function persons()
	{

		return $this->hasMany(VendorContactPerson::class, 'vendor_id', 'id');
	}

	public function banks()
	{
		return $this->hasMany(VendorBanks::class, 'vendor_id', 'id');
	}

	public function CountryData()
	{
		return $this->belongsTo(CountryMaster::class, 'country', 'country_id');
	}

	public function StateData()
	{
		return $this->belongsTo(StateMaster::class, 'state', 'state_id');
	}

	public function cityData()
	{
		return $this->belongsTo(CityMaster::class, 'city', 'city_id');
	}

	public function getNameAttribute($value)
	{
		if(!empty($value)){
			return html_entity_decode($value);
		} 
	}
	public function getVendorNameAttribute($value)
	{
		if(!empty($value)){
			return htmlspecialchars($value);
		} 
	}
	public function vendorBrancheData()
    {
        return $this->hasMany(VendorBranches::class,'vendor_id');
    }
	/*
	use 	: Single Vendor List
	Author 	: KANAIYALAL CHENVA
	date	: 09-01-2022
	*/
	public static function getVendor(Request $request, $id = null)
	{
		$vendor 	= self::where(['company_id' => $request->user()->company_id])->with('persons', 'banks')->get();
		if (isset($id) && !empty($id)) {
			$vendor = self::with('persons', 'banks')->find($id);
		}
		return $vendor;
	}

	/*
	use 	: Vendor List
	Author 	: KANAIYALAL CHENVA
	date	: 09-01-2022
	*/
	public static function getAll($request, $vendor_list = 0, $count=0)
	{
		$table 				= new self;
		$table 				= $table->getTable();
		$result 			= [];
		$is_approval 		= (isset($request->is_approval)) ?  $request->is_approval : -1;
		$status 			= (isset($request->status)) ?  $request->status : -1;
		$kyc_status 		= (isset($request->kyc_status)) ?  $request->kyc_status : -1;
		$gst_registered 	= (isset($request->gst_registered)) ?  $request->gst_registered : -1;
		$msme_act 			= (isset($request->msme_act)) ?  $request->msme_act : -1;
		$related_party 		= (isset($request->related_party)) ?  $request->related_party : -1;
		$msme_type 			= (isset($request->msme_type)) ?  $request->msme_type : 0;
		$keyword 			= (isset($request->keyword)) ?  $request->keyword : 0;
		$terms 				= (isset($request->terms) && (!empty($request->terms)) ) ?  $request->terms : 0;
		$page 				= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 				= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$companyuserid 		= (isset($request->user()->companyuserid) && (!empty($request->user()->companyuserid)) ? $request->user()->companyuserid : "");
		$group_id 			= (!empty($companyuserid) ? CompanyUser::where('companyuserid',$companyuserid)->value('user_type') : 0);
		$user_type 			= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
		$VendorBanks 		= [];
		$company_id 		= (isset($request->user()->company_id) && (!empty($request->user()->company_id)) ? $request->user()->company_id : 0);
		$com_id 			= (isset($request->company_id) && (!empty($request->company_id)) ? $request->company_id : 0);
		$start_date 		= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d", strtotime($request->start_date)) : "";
		$end_date 			= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d", strtotime($request->end_date)) : "";
		$vendor_company_id	=(!empty($company_id) ? $company_id : $com_id);
		$releted_party 		= (isset($request->releted_party) && (!empty($request->releted_party)) ) ?  $request->releted_party : '';
		$ons_code 			= (isset($request->ons_code) && (!empty($request->ons_code)) ) ?  $request->ons_code : '';
		$ons_category 		= (isset($request->ons_category) && (!empty($request->ons_category)) ) ?  $request->ons_category : '';
		$service_name 		= (isset($request->service_name) && (!empty($request->service_name)) ) ?  $request->service_name : '';
		$direct_invoice 	= (isset($request->direct_invoice) && (!empty($request->direct_invoice)) ) ?  $request->direct_invoice : '';
		$query 				= self::where(DB::raw("$table.company_id"), '=', $vendor_company_id)
								->leftJoin("vendor_banks", "vendor_banks.vendor_id", "=", "$table.id")
								->leftJoin("vendor_branches" ,function($SqlQuery) use($table){
									$SqlQuery->on("$table.id","vendor_branches.vendor_id");
									$SqlQuery->where("vendor_branches.is_head_qtr",'=',1);
									//$SqlQuery->where('vendor_branches.is_active',1);
								})
								->leftJoin("reference_verification_master as rvm", "rvm.vendor_id", "=", "$table.id")
								->leftJoin("country_master", "vendor_branches.country", "=", "country_master.country_id")
								->leftJoin("state_master", "vendor_branches.state", "=", "state_master.state_id")
								->leftJoin("city_master", "vendor_branches.city", "=", "city_master.city_id")
								->leftjoin("company_parameter", "company_parameter.para_id", "=", "$table.msme_type")
								->leftjoin("organization_type_master", "$table.organization_type", "=", "organization_type_master.id")
								->leftjoin('company_parameter as CP','CP.para_id',"$table.payment_terms")
								->leftjoin('company_parameter as CPO','CPO.para_id',"$table.ons_category")
								->leftjoin('company_user as APPROVER',"$table.approved_by",'APPROVER.companyuserid')
								->leftjoin('company_user as CREATER','CREATER.companyuserid',"$table.created_by")
								->leftjoin('company_user as EDITOR','EDITOR.companyuserid',"$table.updated_by")
								->leftjoin('vendor_disclosure_of_rel_party_mapping as related','related.vendor_id',"$table.id")
								->leftjoin('vendor_service_map as servicemap','servicemap.vendor_id',"$table.id")
								->leftjoin('vendor_service_master as servicetbl','servicetbl.id',"servicemap.service_id")
								->select("$table.*",
										"rvm.created_by as reference_no_creater",
										"vendor_branches.lat",
										"vendor_branches.id as branch_id",
										"vendor_branches.lon",
										"vendor_branches.gst_docs as gst_document",
										"vendor_branches.gst_no as vendor_gst_no",
										"vendor_branches.address as full_address",
										"vendor_branches.gst_registered",
										"CREATER.designation_id as creater_designation_id",
										"CREATER.department_id  as creater_department_id",
										"APPROVER.department_id  as approver_department_id",
										"vendor_banks.branch_account_no",
										"vendor_banks.bank_docs",
										DB::raw("(
													CASE WHEN $table.is_approved = 1 THEN 'Approved'
														WHEN $table.is_approved = 2 THEN 'Rejected'
													ELSE 'Pending'
												END) AS approve_status_name"),
										DB::raw("(
													CASE WHEN $table.status = 1 THEN 'Active'
													ELSE 'Inactive'
												END) AS status_name"),
										DB::raw("state_master.state_name as state_name"),
										DB::raw("company_parameter.para_value as msme_type_name"),
										DB::raw("state_master.gst_state_code_id as gst_state_code"),
										DB::raw("city_master.city as city_name"),
										DB::raw("CP.para_value as payment_terms_name"),
										DB::raw("CPO.para_value as ons_category_name"),
										DB::raw("country_master.country_name  as country_name"),
										DB::raw("CONCAT($table.address,',',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',$table.zipcode) as vendor_address"),
										DB::raw("organization_type_master.organization_type  as organization_type_title"),
										DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
										DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS create_by_name"),
										DB::raw("CONCAT(EDITOR.firstname,' ',EDITOR.lastname) AS update_by_name"),
										DB::raw("(
											CASE WHEN $table.pan_no = '' OR $table.pan_docs = '' OR $table.pan_docs IS NULL OR vendor_banks.branch_account_no = '' OR vendor_banks.bank_docs = '' OR vendor_banks.bank_docs IS NULL THEN 0
											ELSE 1
										END) AS kyc_status")
									);
		if(isset($is_approval)) {
			if($is_approval == 1) {
				$query->where(DB::raw("$table.is_approved"), '=', $is_approval);
			} else if($is_approval == 0) {
				$query->where(DB::raw("$table.is_approved"), '=', '0');
			} else if($is_approval == 2) {
				$query->where(DB::raw("$table.is_approved"), '=', $is_approval);
			}
		}
		if(isset($kyc_status)) {
			$query->where(function($query) use ($kyc_status,$table) {
				if($kyc_status == '1') {
					$query->where(DB::raw("$table.pan_no"), '=', '');
					$query->orwhere(DB::raw("$table.pan_no"), '=', NULL);
					$query->orwhere(DB::raw("$table.pan_docs"), '=', '');
					$query->orwhere(DB::raw("$table.pan_docs"), '=', NULL);
					$query->orwhere('vendor_banks.branch_account_no', '=', '');
					$query->orwhere('vendor_banks.branch_account_no', '=', NULL);
					$query->orwhere('vendor_banks.bank_docs', '=', '');
					$query->orwhere('vendor_banks.bank_docs', '=', NULL);
				} else if($kyc_status == '2') {
					$query->whereNotNull("$table.pan_no");
					$query->whereNotNull("$table.pan_docs");
					$query->whereNotNull('vendor_banks.branch_account_no');
					$query->whereNotNull('vendor_banks.bank_docs');
				}
			});
		}
		if(isset($gst_registered)) {
			if($gst_registered == 1) {
				$query->where(DB::raw("vendor_branches.gst_registered"), '=', $gst_registered);
			} else if($gst_registered == 0) {
				$query->where(DB::raw("vendor_branches.gst_registered"), '=', '0');
			}
		}
		if(isset($msme_act)) {
			if($msme_act == 1) {
				$query->where(DB::raw("$table.is_msme_act"), '=', $msme_act);
			} else if($msme_act == 0) {
				$query->where(DB::raw("$table.is_msme_act"), '=', '0');
			}
		}
		if(isset($direct_invoice)) {
			if($direct_invoice == 1) {
				$query->where(DB::raw("$table.can_invoice_generate"), '=', 1);
			} else if($direct_invoice == 0) {
				$query->where(DB::raw("$table.can_invoice_generate"), '<>',1);
			}
		}
		if (isset($msme_type) && !empty($msme_type)) {
			$query->where("$table.msme_type", '=', $msme_type);
		}
		if (isset($ons_category) && !empty($ons_category)) {
			$query->where("$table.ons_category", '=', $ons_category);
		}
		if (isset($request->vendor_code) && !empty($request->vendor_code)) {
			$query->where(DB::raw("$table.vendor_code"), 'like', "%{$request->vendor_code}%");
		}
		if (isset($request->name) && !empty($request->name)) {
			$query->where(DB::raw("$table.name"), 'like', "%{$request->name}%");
		}
		/*-------------Helpdesk Ticket T-01048 --------------------------*/
		if (isset($request->mobile) && !empty($request->mobile)) {
			$query->where(DB::raw("$table.mobile"), 'like', "%{$request->mobile}%");
		}
		if (isset($request->email) && !empty($request->email)) {
			$query->where(DB::raw("$table.email"), 'like', "%{$request->email}%");
		}
		/*---------------------------------------------------------------*/
		if (isset($request->relative_name) && !empty($request->relative_name)) {
			$query->where(DB::raw("related.disclosure_id"), '=', '3');
			$query->where(DB::raw("related.disclosure_value"), 'like', "%{$request->relative_name}%");
		}
		if (!empty($releted_party)) {
			$releted_party = ($releted_party == 1) ? 1 : 0;
			$query->where("related.disclosure_value", "=",$releted_party);
			
		}
		if (!empty($ons_code)) {
			$query->where("$table.ons_code", 'like', "%$ons_code%");
		}
		if (isset($request->regional_segment) && !empty($request->regional_segment)) {
			$query->where(DB::raw("$table.regional_segment"), '=', $request->regional_segment);
		}
		if (!empty($start_date) && !empty($end_date)) {
			$start_date = $start_date.GLOBAL_SEARCH_START_TIME;
			$end_date 	= $end_date.GLOBAL_SEARCH_END_TIME;
			$query->whereBetween("$table.created_at", [$start_date,$end_date]);
		} elseif (!empty($start_date) ) {
			$start_date_set	= $start_date.GLOBAL_SEARCH_START_TIME;
			$end_date 		= $start_date.GLOBAL_SEARCH_END_TIME;
			$query->whereBetween("$table.created_at", [$start_date_set,$end_date]);
		 } elseif (!empty($end_date) ) {
			$start_date 	= $end_date.GLOBAL_SEARCH_START_TIME;
			$end_date_set 	= $end_date.GLOBAL_SEARCH_END_TIME;
			$query->whereBetween("$table.created_at", [$start_date,$end_date_set]);
		}

		if (isset($request->city) && !empty($request->city)) {
			$query->where(DB::raw("$table.city"), '=', "{$request->city}");
		}
		if (isset($request->state) && !empty($request->state)) {
			$query->where(DB::raw("$table.state"), '=', "{$request->state}");
		}
		if (isset($request->address) && !empty($request->address)) {
			$query->where(DB::raw("$table.address"), 'like', "%{$request->address}%");
		}
		if (isset($request->gst_no) && !empty($request->gst_no)) {
			$query->where(DB::raw("vendor_branches.gst_no"), 'LIKE', "%{$request->gst_no}%");
		}
		if (isset($request->pan_no) && !empty($request->pan_no)) {
			$query->where(DB::raw("$table.pan_no"), 'LIKE', "%{$request->pan_no}%");
		}
		if (isset($request->service_name) && !empty($request->service_name)) {
			$query->where(DB::raw("servicetbl.service_name"), 'LIKE', "%{$request->service_name}%");
		}
		if (isset($status)) {
			if($status == 1){
				$query->where(DB::raw("$table.status"), '=', "{$status}");
			} else if($status == 0){ 
				$query->where(DB::raw("$table.status"), '=', "{$status}");
			}
		}
		/*if($vendor_list == 1){
			$query->where(function($query) use ($companyuserid,$table) {
				$query->orWhere(DB::raw("$table.created_by"),$companyuserid);
				$query->orWhere(DB::raw("$table.step_no"),6);
			});
		}*/
		if($user_type == VENDOR_TYPE) {
			$query->where(DB::raw("$table.created_by_type"),VENDOR_TYPE);
		} else {
			$query->where(function($query) use ($user_type,$table) {
				$query->orWhere(DB::raw("$table.created_by_type"),VENDOR_TYPE);
				$query->orWhere(DB::raw("$table.created_by_type"),COMPANY_USER_TYPE);
			});
		}
		if (isset($keyword) && !empty($keyword)) {
			$query->where(function($query) use ($keyword,$table) {
				$query->where(DB::raw("$table.vendor_code"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("$table.name"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("$table.address"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("$table.gst_no"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("$table.mobile"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("$table.email"),"like","%".trim($keyword)."%");
			});
		}
		if (isset($terms) && !empty($terms)) {
			$query->where(function($query) use ($terms,$table) {
				$query->where(DB::raw("$table.name"),"like","%".trim($terms)."%");
			});
		}
		if (isset($request->vendor_ids) && !empty($request->vendor_ids)) {
			$query->whereIn('vendor_master.id',$request->vendor_ids);
		}
		if (isset($request->vendor_id) && !empty($request->vendor_id)) {
			$query->where('vendor_master.id',$request->vendor_id);
		}
		$query->groupBy("$table.id");
		
		if (isset($request->limit) && !empty($request->limit)) {
			$data 					= $query->groupBy("$table.id")->orderBy('id','desc')->paginate($limit)->toArray();
			foreach($data['result'] as $key=>$value) {
				$aadhar_docs			= (isset($value["aadhar_docs"]) && !empty($value["aadhar_docs"]) ? MediaMaster::getMediaFromStorageById($value["aadhar_docs"]) : []);
				$gst_docs			= (isset($value["gst_document"]) && !empty($value["gst_document"]) ? MediaMaster::getMediaFromStorageById($value["gst_document"]) : []);
				$pan_docs			= (isset($value["pan_docs"]) && !empty($value["pan_docs"]) ? MediaMaster::getMediaFromStorageById($value["pan_docs"]) : []);
				$msme_docs			= (isset($value["msme_docs"]) && !empty($value["msme_docs"]) ? MediaMaster::getMediaFromStorageById($value["msme_docs"]) : []);
				$cin_docs			= (isset($value["cin_docs"]) && !empty($value["cin_docs"]) ? MediaMaster::getMediaFromStorageById($value["cin_docs"]) : []);
				$cin_docs			= (isset($value["cin_docs"]) && !empty($value["cin_docs"]) ? MediaMaster::getMediaFromStorageById($value["cin_docs"]) : []);
				$certificate_docs	= (isset($value["certificate_docs"]) && !empty($value["certificate_docs"]) ? MediaMaster::getMediaFromStorageById($value["certificate_docs"]) : []);
				$full_address		= (isset($value["full_address"]) && !empty($value["full_address"]) ? $value["full_address"] : "");
				$deleted_at 		= (isset($value["deleted_at"]) && (!empty($value["deleted_at"])) ? $value["deleted_at"] : "");
				$created_by 		= (isset($value["created_by"]) && (!empty($value["created_by"])) ? $value["created_by"] : "");
				$is_approved 		= (isset($value["is_approved"]) ? $value["is_approved"] : "");
				$approved_at 		= (isset($value["approved_at"]) && (!empty($value["approved_at"])) ? $value["approved_at"] : "");
				// $created_by_type 	= ($value['created_by_type']))
				$VendorBanks 		= VendorBanks::select('vendor_banks.*','CP.para_value as account_type_name')
									->leftjoin('company_parameter as CP','CP.para_id','vendor_banks.account_type')
									->where('vendor_banks.vendor_id',$value["id"])
									->get();
				foreach($VendorBanks as $b_key=>$b_value) {
					$bank_docs 									= (isset($b_value['bank_docs']) && (!empty($b_value['bank_docs'])) ? MediaMaster::getMediaFromStorageById($b_value['bank_docs']) : array());
					$account_type 								= (isset($b_value['account_type_name']) && (!empty($b_value['account_type_name'])) ? $b_value['account_type_name'] : "");
					$VendorBanks[$b_key]['bank_docs'] 			= $bank_docs;
					$VendorBanks[$b_key]['account_type_name'] 	= $account_type;
				}
				$vendorEditRights 	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorEdit,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				$vendorDetailEditRights 	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorDetailEdit,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				$data['result'][$key]['banks'] 					= $VendorBanks;
				$data['result'][$key]['aadhar_docs'] 			= $aadhar_docs;
				$data['result'][$key]['gst_docs'] 				= $gst_docs;
				$data['result'][$key]['pan_docs'] 				= $pan_docs;
				$data['result'][$key]['msme_docs'] 				= $msme_docs;
				$data['result'][$key]['cin_docs'] 				= $cin_docs;
				$data['result'][$key]['certificate_docs'] 		= $certificate_docs;
				$data['result'][$key]['address'] 				= $full_address;
				$data['result'][$key]['deleted_at'] 			= $deleted_at;
				$data['result'][$key]['approved_at']			= $approved_at;
				$data['result'][$key]['send_link']				= (empty($value["email"]) || empty($value["mobile"])) ? 1 : 0;
				$data['result'][$key]['isEdit']					= ((!empty($companyuserid)) && ($vendorEditRights) && ($created_by == $companyuserid) && ($is_approved == 2 || $is_approved== 0) ? true : false);
				if((!empty($companyuserid)) && ($vendorDetailEditRights && $is_approved == 1)) {
					$data['result'][$key]['isVendorDetailEdit']	= true;
				}
			}
			$result 				= $data;
			$result['isDetail']		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorList,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$result['isAdd'] 		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorCreate,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$result['isApprove']	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$result['isDelete'] 	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorDelete,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		} else {
			if(isset($count) && $count == 1){
				$data = $query->get();
				$result = $data->count();
			} else {
				$start 		= ($request->start) ? $request->start : 0;

				if(isset($request->export) && $request->export==1){
					$length = $query->get()->count();
				} else {
					$length = ($request->length) ? $request->length : 10;
				}
				$result 	= $query->orderBy('id','desc')->skip($start)->take($length)->get();
				foreach($result as $key=>$value) {
					$create_by_name		= (isset($value->create_by_name) && !empty($value->create_by_name) ? $value->create_by_name : "");
					$approved_by_name	= (isset($value->approved_by_name) && !empty($value->approved_by_name) ? $value->approved_by_name : "");
					$vendor_gst_no		= (isset($value->vendor_gst_no) && !empty($value->vendor_gst_no) ? $value->vendor_gst_no : "");
					$aadhar_docs		= (isset($value->aadhar_docs) && !empty($value->aadhar_docs) ? MediaMaster::getMediaFromStorageById($value->aadhar_docs) : []);
					$gst_docs			= (isset($value->gst_document) && !empty($value->gst_document) ? MediaMaster::getMediaFromStorageById($value->gst_document) : []);
					$pan_docs			= (isset($value->pan_docs) && !empty($value->pan_docs) ? MediaMaster::getMediaFromStorageById($value->pan_docs) : []);
					$msme_docs			= (isset($value->msme_docs) && !empty($value->msme_docs) ? MediaMaster::getMediaFromStorageById($value->msme_docs) : []);
					$is_approved 		= (isset($value->is_approved) ? $value->is_approved : "");
					$cin_docs			= (isset($value->cin_docs) && !empty($value->cin_docs) ? MediaMaster::getMediaFromStorageById($value->cin_docs) : []);
					$certificate_docs	= (isset($value->certificate_docs) && !empty($value->certificate_docs) ? MediaMaster::getMediaFromStorageById($value->certificate_docs) : []);
					$vendorEditRights 	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorEdit,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
					$vendorDetailEditRights 	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorDetailEdit,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
					$created_by 		= (isset($value->created_by) && (!empty($value->created_by)) ? $value->created_by : "");
					$VendorBanks 		= VendorBanks::select('vendor_banks.*','CP.para_value as account_type_name')
													->leftjoin('company_parameter as CP','CP.para_id','vendor_banks.account_type')
													->where('vendor_banks.vendor_id',$value["id"])
													->get();
					$VendorBranches		= VendorBranches::select('vendor_branches.*')
														->where('vendor_branches.vendor_id',$value["id"])->get();
					foreach($VendorBanks as $b_key=>$b_value) {
						$bank_docs 		= (isset($b_value['bank_docs']) && (!empty($b_value['bank_docs'])) ? MediaMaster::getMediaFromStorageById($b_value['bank_docs']) : array());
						$account_type 	= (isset($b_value['account_type_name']) && (!empty($b_value['account_type_name'])) ? $b_value['account_type_name'] : "");
						$VendorBanks[$b_key]['bank_docs'] 			= $bank_docs;
						$VendorBanks[$b_key]['account_type_name'] 	= $account_type;
					}
					$result[$key]['banks'] 							= $VendorBanks;
					$result[$key]['aadhar_docs'] 					= $aadhar_docs;
					$result[$key]['gst_docs'] 						= $gst_docs;
					$result[$key]['pan_docs'] 						= $pan_docs;
					$result[$key]['msme_docs'] 						= $msme_docs;
					$result[$key]['cin_docs'] 						= $cin_docs;
					$result[$key]['certificate_docs'] 				= $certificate_docs;
					$result[$key]['gst_no'] 						= $vendor_gst_no;
					$result[$key]['create_by_name'] 				= $create_by_name;
					$result[$key]['approved_by_name'] 				= $approved_by_name;
					$data['result'][$key]['send_link']				= (empty($value["email"]) || empty($value["mobile"])) ? 1 : 0;
					$result[$key]['isEdit']							= ((!empty($companyuserid)) && ($vendorEditRights) && ($created_by == $companyuserid) && ($is_approved == 2 || $is_approved== 0) ? true : false);
					if(((!empty($companyuserid)) && ($vendorDetailEditRights && ($created_by == $companyuserid) && $is_approved == 0)) || ($vendorDetailEditRights)) {
						$result[$key]['isVendorDetailEdit']			= true;
					}
				}
			}
		}
		return $result;
	}

	/*
	Use 	: Vendor list on web side
	Author 	: Hasmukhi 
	Date 	: 20 May 2022
	*/
	public static function getVendorListWeb($request) {
		$data 			= self::getAll($request,1);
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : "");
		$totalRecord 		= self::getAll($request,1,$count=1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
				->setOffset($start)
				->with([
					"recordsTotal" 		=> $totalRecord,
					"recordsFiltered" 	=> $totalRecord,
				])
				->addIndexColumn()
				->editColumn('vendor_code',function($row) use ($user_type){
					$routeQuotationDetail 	= (($user_type == COMPANY_USER_TYPE) ? route('company.vendor.view-vendor',['id'=>encode($row->id)]) : "");
					$linktext = '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeQuotationDetail.'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.'"><b class="text-sm">'.$row->vendor_code.'</b></a>';
					return $linktext;
				})
				->addColumn('state_country', function ($row) {
					if (!empty($row['state_name']) && !empty($row['country_name'])) {
						return $row['state_name']." / ".$row['country_name'];
					} else if (!empty($row['state_name'])) {
						return $row['state_name'];
					} else if (!empty($row['country_name'])) {
						return $row['country_name'];
					} else {
						return "-";
					}
				})
				->addColumn('kyc_status', function ($row) {
					if ($row['kyc_status'] == APPROVE_VENDOR_STATUS) {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Yes">Yes</span>';
					}else {
						return '<span class="badge badge-glow bg-danger" data-toggle="tooltip"  title="No">No</span>';
					}
				})
				->addColumn('regional_segment', function ($row) {
					if ($row['regional_segment'] == 1) {
						return '<span class="badge badge-glow bg-primary" data-toggle="tooltip" title="Domestic">Domestic</span>';
					}else {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip"  title="International">International</span>';
					}
				})
				->addColumn('gst_registered_label', function ($row) {
					if ($row['gst_registered'] == APPROVE_VENDOR_STATUS) {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Yes">Yes</span>';
					}else {
						return '<span class="badge badge-glow bg-danger" data-toggle="tooltip"  title="No">No</span>';
					}
				})
				->editColumn('name',function($row) use ($user_type) {
					if ($row['is_msme_act'] == 1) {
						$text 	= $row['name'].' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
					} else {
						$text = $row['name'];
					}
					return $text;
				})
				->addColumn('is_approved', function ($row) {
					if ($row['is_approved']== APPROVE_VENDOR_STATUS) {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Approved">A</span>';
					} elseif($row['is_approved'] == REJECT_VENDOR_STATUS) {
						return '<span class="badge badge-glow bg-danger" data-toggle="tooltip"  title="Reject">R</span>';
					} elseif($row['is_approved'] == VERIFY_VENDOR_STATUS) {
						return '<span class="badge badge-glow bg-warning" data-toggle="tooltip"  title="Verified">V</span>';
					}else {
						return '<span class="badge badge-glow bg-primary" data-toggle="tooltip"  title="Pending">P</span>';
					}
				})
				->addColumn('created_date',function($row){
					return date(LIST_DATE_FORMAT,strtotime($row['created_at']));
				})
				->addColumn('status', function ($row) {
					if ($row['status']) {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Active">A</span>';
					} else {
						return '<span class="badge badge-glow bg-danger" data-toggle="tooltip"  title="Inactive">I</span>';
					}
				})

				->addColumn('action', function ($row) use ($user_type,$user_id) {
					$reference_no_creater 	= (isset($row->reference_no_creater) && (!empty($row->reference_no_creater)) ? $row->reference_no_creater : "");
					$vendor_created_by		= (isset($row->created_by) && (!empty($row->created_by)) ? $row->created_by : "");
					$created_by 			= ($user_type == COMPANY_USER_TYPE) ? $vendor_created_by : $reference_no_creater;
					$action = ['row' => $row,"created_by" => $created_by , "user_id" => $user_id];
					return view("company::vendor.action", $action)->render();
				})
				->rawColumns(['vendor_code','state_country','kyc_status','gst_registered_label','regional_segment','name','is_approved', 'status', 'action'])
				->make(true);
	}

	/*
	Use 	: Store Vendor List
	Author 	: KANAIYALAL CHENVA
	date	: 09-01-2022
	*/

	public static function StoreVendorV2($request)
	{
		try {
			$user_type 					= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
			$payment_terms 				= (isset($request->payment_terms) && (!empty($request->payment_terms)) ? $request->payment_terms : 0);
			$msme_no 					= (isset($request->msme_no) && (!empty($request->msme_no)) ? $request->msme_no : '');
			$user_id_data 				= UserIdByUserType($user_type);
			$user_name_data				= UserNameByUserType($user_type);
			$vendor_name 				= (isset($request->name) && !empty($request->name)) ? $request->name : "";
			$vendor 					= new self;
			if (isset($request->id) && !empty($request->id)) {
				$vendor 				= self::find($request->id);
			} else {
				$code_data 				= MasterCodes::getMasterCode(MASTER_CODES_VENDOR);
				$vendor_code			= $code_data->prefix . LeadingZero($code_data->code_value + 1);
				$vendor->vendor_code 	= (isset($vendor_code) && !empty($vendor_code)) ? $vendor_code : "";
				MasterCodes::updateMasterCode(MASTER_CODES_VENDOR, $code_data->code_value + 1);
				$company_id 			= $request->user()->company_id;
				$vendor->company_id 	= (isset($company_id) && !empty($company_id)) ? $company_id : "";
				$vendor->created_by 	= $user_id_data;
				$vendor->created_by_type= $user_type;
				$vendor->updated_by 	= $user_id_data;
			}
			$vendor->name 				= $vendor_name;
			$vendor->payment_terms 		= $payment_terms;
			$vendor->organization_type  = (isset($request->organization_type) && !empty($request->organization_type)) ? $request->organization_type : "";
			$vendor->address 			= (isset($request->address) && !empty($request->address)) ? $request->address : "";
			$country 					= (isset($request->country) && !empty($request->country) ? $request->country : '');
			$state   					= (isset($request->state) && !empty($request->state)	? $request->state   : '');
			$city    					= (isset($request->city) && !empty($request->city)	? $request->city    : '');
			if (!empty($country)) {
				$country_id 			= CountryMaster::SaveCountry($country);
			}
			if (!empty($state)) {
				$state_id 				= StateMaster::AddStateData($state);
			}
			if (!empty($city) && !empty($state_id)) {
				$city_id 				= CityMaster::AddLocationData($city, $state_id,$city);
			}
			$vendor->country 			= (isset($country_id) && !empty($country_id)) ? $country_id : "";
			$vendor->state 				= (isset($state_id) &&  !empty($state_id)) ? $state_id : "";
			$vendor->city 				= (isset($city_id) && !empty($city_id)) ? $city_id : 0;
			$vendor->zipcode			= (isset($request->zipcode) && !empty($request->zipcode)) ? $request->zipcode : "";
			$vendor->long_lat 			= (isset($request->long_lat) && !empty($request->long_lat)) ? $request->long_lat : "";
			$vendor->nearest_landmark 	= (isset($request->nearest_landmark)  &&    !empty($request->nearest_landmark)) ? $request->nearest_landmark  : "";
			$vendor->mobile 			= (isset($request->mobile) && !empty($request->mobile)) ? $request->mobile : "";
			$vendor->email				= (isset($request->email) && !empty($request->email)) ? $request->email : "";
			$vendor->username			= (isset($request->username) && !empty($request->username)) ? $request->username : "";
			$vendor->updated_by			= $user_id_data;
			$vendor->updated_by_type	= $user_type;
			if (isset($request->password) && !empty($request->password)) {
				$vendor->password 		= Hash::make($request->password);
			}
			$vendor->gst_no             = (isset($request->gst_no) && !empty($request->gst_no)) ? $request->gst_no : "";
			$vendor->pan_no             = (isset($request->pan_no) && !empty($request->pan_no)) ? $request->pan_no : "";
			$vendor->cin_no             = (isset($request->cin_no) && !empty($request->cin_no)) ? $request->cin_no : "";
			$vendor->is_msme_act        = (isset($request->is_msme_act) && !empty($request->is_msme_act)) ? $request->is_msme_act      	: false;
			if($vendor->is_msme_act){
				$vendor->msme_type      = (isset($request->msme_type) && !empty($request->msme_type)) ? $request->msme_type      	: 0;
				$vendor->msme_no      	= $msme_no;
			}else{
				$vendor->msme_type      =  0;
			}
			$vendor->gst_registerd		= (isset($request->gst_registerd) && !empty($request->gst_registerd)) ? $request->gst_registerd : 0;
			$vendor->status 			= true;
			if ($vendor->save()) {
				$vendor_id 		= $vendor->id;
				$request->request->add(['company_id' => $request->user()->company_id]);
				$storage_path 	= 'vendor/' . $vendor_id;
				if($request->hasFile('pan_docs')) {
					$company_id			= VendorMaster::where('id', $vendor_id)->value('company_id');
					$image				= $request->file('pan_docs');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('pan_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$vendor_id)->update(['pan_docs'=>$media_business_img->id]);
				}
				if($request->hasFile('msme_docs')) {
					$company_id			= VendorMaster::where('id', $vendor_id)->value('company_id');
					$image				= $request->file('msme_docs');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('msme_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$vendor_id)->update(['msme_docs'=>$media_business_img->id]);
				}
				if($request->hasFile('cin_docs')) {
					$company_id			= VendorMaster::where('id', $vendor_id)->value('company_id');
					$image				= $request->file('cin_docs');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('cin_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$vendor_id)->update(['cin_docs'=>$media_business_img->id]);
				}
				if(isset($request->id) && !empty($request->id)){
					SaveCompanyActionLog((new CompanyLog)->actionVendorRegister,$vendor_id,"Vendor registred","vendor_master",$user_id_data,$user_name_data);
				} else {
					SaveCompanyActionLog((new CompanyLog)->actionVendorEdit,$vendor_id,"Vendor edit","vendor_master",$user_id_data,$user_name_data);
				}
				return $vendor;
			}
			return null;
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return $e;
		}
	}

	public static function StoreVendor($request)
	{
		try {
			$notification_action_id = (new PushNotificationAction)->actionVendorCreated;
			$reference_no 		= (isset($request->reference_no) && (!empty($request->reference_no)) ? $request->reference_no : "");
			$mobile 			= (isset($request->mobile) && (!empty($request->mobile)) ? $request->mobile : "");
			$username 			= (isset($request->username) && (!empty($request->username)) ? $request->username : "");
			$user 				= (isset($request->user) && (!empty($request->user)) ? $request->user : "");
			$user_type 			= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
			$password 			= (isset($request->password) && (!empty($request->password)) ? Hash::make($request->password) : "");
			$vendor_id 			= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$payment_terms 		= (isset($request->payment_terms) && (!empty($request->payment_terms)) ? $request->payment_terms : 0);
			$regional_segment 	= (isset($request->regional_segment) && !empty($request->regional_segment)) ? $request->regional_segment : "";
			$aadhar_no 			= (isset($request->aadhar_no) && (!empty($request->aadhar_no) && $regional_segment==1) ? $request->aadhar_no : "");
			$msme_no 			= (isset($request->msme_no) && (!empty($request->msme_no) && $regional_segment==1) ? $request->msme_no : '');
			$vendor_name 		= (isset($request->name) && !empty($request->name)) ? $request->name : "";
			
			$step 				= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
			if(isset($request->web) && $request->web == 1){
				$step 		= 6;
			} 
			
			$vendor_data_id  = 0;
			$vendorData 	 = [];
			$company_data_id = 0;
			$data_password 	 = '';
			$data_email 	 = '';
			$ref_data 	 	 = '';
			$flag 			 = false;
			$user_id_data 	 = UserIdByUserType($user_type);
			$user_name_data	 = UserNameByUserType($user_type);
			$title 			 = "Vendor Register";
			$message 		 = trans('message.VENDOR_WAITFOR_APPROVAL');
			$vendor 		 = new self;
			if(!empty($reference_no)) {
				$ven_ref_data 				= self::where('reference_no',$reference_no)->first();
				$ref_data 					= ReferenceVerificationMaster::where('reference_no',$reference_no)->first();
				$company_data_id 			= (isset($ref_data->company_id) && (!empty($ref_data->company_id)) ? $ref_data->company_id : 0);
				if(!$ven_ref_data){
					// $code_data 				= MasterCodes::getMasterCode(MASTER_CODES_VENDOR);
					// $vendor_code 			= $code_data->prefix . LeadingZero($code_data->code_value + 1);
					$vendor->reference_no	= $reference_no;
					// $vendor->vendor_code	= $vendor_code;
					$payment_terms 			= (isset($ref_data->payment_terms)) ? $ref_data->payment_terms : 0;
				} else {
					$vendor 				= $ven_ref_data;
					$payment_terms 			= (isset($ref_data->payment_terms)) ? $ref_data->payment_terms : 0;
				}
			} else if(!empty($vendor_id)) {
				$vendor 				= self::where('id',$vendor_id)->first();
				$company_data_id 		= (isset($vendor->company_id) && (!empty($vendor->company_id)) ? $vendor->company_id : 0);
				$data_password 			= (isset($vendor->password) && (!empty($vendor->password)) ? $vendor->password : "");
				$data_email 			= (isset($vendor->email) && (!empty($vendor->email)) ? $vendor->email : "");
				//$ons_code 			= (isset($vendor->ons_code) && (!empty($vendor->ons_code)) ? $vendor->ons_code : "");
				$payment_terms 			= (isset($vendor->payment_terms) && (!empty($vendor->payment_terms)) ? $vendor->payment_terms : "");
			}

			$company_id 				= (isset($request->company_id) && (!empty($request->company_id)) ? $request->company_id : $company_data_id);
			if (isset($request->id) && !empty($request->id)) {
				$vendor 				= self::find($request->id);
			} else {
				$vendor->reference_no 	= $reference_no;
				$vendor->company_id 	= $company_id;
				$code_data 				= MasterCodes::getMasterCode(MASTER_CODES_VENDOR);
				$vendor_code			= $code_data->prefix . LeadingZero($code_data->code_value + 1);
				$vendor->vendor_code 	= (isset($vendor_code) && !empty($vendor_code)) ? $vendor_code : "";
				MasterCodes::updateMasterCode(MASTER_CODES_VENDOR, $code_data->code_value + 1);
			}
			$vendor->regional_segment 	= $regional_segment;
			$vendor->name 				= $vendor_name;
			$vendor->payment_terms 		= $payment_terms;
			$vendor->step_no 			= $step;
			$vendor->organization_type  = (isset($request->organization_type) && !empty($request->organization_type)) ? $request->organization_type : "";
			$vendor->address 			= (isset($request->address) && !empty($request->address)) ? $request->address : "";
			$country 					= (isset($request->country) && !empty($request->country) ? $request->country : '');
			$state   					= (isset($request->state) && !empty($request->state)	? $request->state   : '');
			$city    					= (isset($request->city) && !empty($request->city)	? $request->city    : '');
			$vendor->country 			= (isset($request->country_id) && !empty($request->country_id)) ? $request->country_id : "";
			$vendor->state 				= (isset($request->state_id) && !empty($request->state_id)) ? $request->state_id : "";
			$vendor->city 				= (isset($request->city_id) && !empty($request->city_id)) ? $request->city_id : 0;
			$vendor->zipcode			= (isset($request->zipcode) && !empty($request->zipcode)) ? $request->zipcode : "";
			$vendor->long_lat 			= (isset($request->long_lat) && !empty($request->long_lat)) ? $request->long_lat : "";
			$vendor->nearest_landmark 	= (isset($request->nearest_landmark)  &&    !empty($request->nearest_landmark)) ? $request->nearest_landmark  : "";
			$vendor->mobile 			= (isset($request->mobile) && !empty($request->mobile)) ? $request->mobile : "";
			$vendor->email				= (isset($request->email) && !empty($request->email)) ? $request->email : "";
			$vendor->username			= (isset($request->username) && !empty($request->username)) ? $request->username : "";
			$vendor->updated_by			= $user_id_data;
			$vendor->updated_by_type	= $user_type;
			if (isset($request->password) && !empty($request->password)) {
				$vendor->password 		= Hash::make($request->password);
			}

			$vendor->gst_no             = (isset($request->gst_no) && !empty($request->gst_no) && $regional_segment==1) ? $request->gst_no : "";
			$vendor_pan_no 				= (isset($vendor->pan_no) && (!empty($vendor->pan_no) && $regional_segment==1) ? $vendor->pan_no : "");
			$vendor->pan_no             = (isset($request->pan_no) && !empty($request->pan_no) && $regional_segment==1) ? $request->pan_no : "";
			if($vendor_pan_no != $vendor->pan_no) {
					$flag = true;
			}
			$vendor->cin_no             = (isset($request->cin_no) && !empty($request->cin_no) && $regional_segment==1) ? $request->cin_no : "";
			$vendor_msme_act 			= (isset($vendor->is_msme_act) && (!empty($vendor->is_msme_act) && $regional_segment==1) ? $vendor->is_msme_act : "");
			$vendor->is_msme_act        = (isset($request->is_msme_act) && !empty($request->is_msme_act) && $regional_segment==1) ? $request->is_msme_act      	: false;
			$vendor_certificate_number        = (isset($vendor->certificate_number) && !empty($vendor->certificate_number) && $regional_segment==1) ? $vendor->certificate_number : "";
			$vendor->certificate_number       = (isset($request->certificate_number) && !empty($request->certificate_number) && $regional_segment==1) ? $request->certificate_number      	: "";
			if($vendor_certificate_number != $vendor->certificate_number) {
				$flag = true;
			}
			$vendor_certificate_expiry  = (isset($vendor->certificate_expiry) && !empty($vendor->certificate_expiry) && $regional_segment==1) ? $vendor->certificate_expiry      	: "";
			$vendor->certificate_expiry = (isset($request->certificate_expiry) && !empty($request->certificate_expiry) && $regional_segment==1) ? $request->certificate_expiry : "";
			if($vendor_certificate_expiry != $vendor->certificate_expiry) {
				$flag = true;
			}
			if($vendor_msme_act != $vendor->is_msme_act) {
				$flag = true;
			}
			if($vendor->is_msme_act){
				$vendor_msme_type 		= (isset($vendor->msme_type) && (!empty($vendor->msme_type) && $regional_segment==1) ? $vendor->msme_type : 0);
				$vendor->msme_type      = (isset($request->msme_type) && !empty($request->msme_type) && $regional_segment==1) ? $request->msme_type : 0;
				$vendor->msme_no      	= $msme_no;
				if($vendor_msme_type != $vendor->msme_type) {
					$flag = true;
				}
			}else{
				$vendor->msme_type =  0;
			}
			if($vendor->is_approved == 2){
				$vendor->is_approved 	= 0;
				$vendor->status 		= 0;
			}
			$vendor->gst_registerd		= (isset($request->gst_registered) && !empty($request->gst_registered) && $regional_segment==1) ? $request->gst_registered : 0;
			$vendor->aadhar_no			= $aadhar_no;

			$vendor->past_supplier 			= (isset($request->past_supplier) && !empty($request->past_supplier) && $regional_segment==2) ? $request->past_supplier : 0;
			$vendor->supplier_details 		= (isset($request->past_supplier) && !empty($request->past_supplier) && $regional_segment==2) ? $request->supplier_details : '';

			if ($vendor->save()) {
				$vendor_data_id 		= $vendor->id;
				if(isset($request->id) && empty($request->id)){
					if($user_type == VENDOR_TYPE) {
						$ref_created_by 	= (isset($ref_data->created_by) && (!empty($ref_data->created_by)) ? $ref_data->created_by : 0);
							self::where('id',$vendor_data_id)->update(['created_by' 		=> $ref_created_by,
																	"created_by_type" 	=> COMPANY_USER_TYPE,
																	'updated_by' 		=> $ref_created_by,
																	'updated_by_type'	=> COMPANY_USER_TYPE]);
					} else {
						self::where('id',$vendor_data_id)->update([	'created_by' 		=> $user_id_data,
																	"created_by_type" 	=> COMPANY_USER_TYPE,
																	"updated_by" 		=> $user_id_data]);
					}
				}
				$request->request->add(['company_id' => $company_id]);
				$storage_path 	= 'vendor/' . $vendor_data_id;

				if($regional_segment==1) {
					if($request->hasFile('aadhar_docs')) {
						$flag 				= true;
						$company_id			= VendorMaster::where('id', $vendor_data_id)->value('company_id');
						$image				= $request->file('aadhar_docs');
						$mediaObj			= new MediaMaster();
						$media_array_data 	= array('filename' => $request->file('aadhar_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_data_id);
						$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
						self::where('id',$vendor_data_id)->update(['aadhar_docs'=>$media_business_img->id]);
					}
					if($request->hasFile('pan_docs')) {
						$flag 				= true;
						$company_id			= VendorMaster::where('id', $vendor_data_id)->value('company_id');
						$image				= $request->file('pan_docs');
						$mediaObj			= new MediaMaster();
						$media_array_data 	= array('filename' => $request->file('pan_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_data_id);
						$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
						self::where('id',$vendor_data_id)->update(['pan_docs'=>$media_business_img->id]);
					}
					if($request->hasFile('msme_docs')) {
						$flag 				= true;
						$company_id			= VendorMaster::where('id', $vendor_data_id)->value('company_id');
						$image				= $request->file('msme_docs');
						$mediaObj			= new MediaMaster();
						$media_array_data 	= array('filename' => $request->file('msme_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_data_id);
						$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
						self::where('id',$vendor_data_id)->update(['msme_docs'=>$media_business_img->id]);
					}
					if($request->hasFile('cin_docs')) {
						$company_id			= VendorMaster::where('id', $vendor_data_id)->value('company_id');
						$image				= $request->file('cin_docs');
						$mediaObj			= new MediaMaster();
						$media_array_data 	= array('filename' => $request->file('cin_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_data_id);
						$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
						self::where('id',$vendor_data_id)->update(['cin_docs'=>$media_business_img->id]);
					}
					if($request->hasFile('certificate_docs')) {
						$flag 				= true;
						$company_id			= VendorMaster::where('id', $vendor_data_id)->value('company_id');
						$image				= $request->file('certificate_docs');
						$mediaObj			= new MediaMaster();
						$media_array_data 	= array('filename' => $request->file('certificate_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_data_id);
						$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
						self::where('id',$vendor_data_id)->update(['certificate_docs'=>$media_business_img->id]);
					}
				}

				if(isset($request->id) && !empty($request->id)){
					if($regional_segment==2) {
						self::where('id',$vendor_data_id)->update(['aadhar_docs'=>null,'pan_docs'=>null,'msme_docs'=>null,'cin_docs'=>null,'certificate_docs'=>null]);
					}
					ReferenceVerificationMaster::where('reference_no',$reference_no)->update(['is_used'=>1,'vendor_id' =>  $vendor_data_id]);
					//SaveCompanyActionLog((new CompanyLog)->actionVendorEdit,$vendor_data_id,"Vendor edit","vendor_master",$user_id_data,$user_name_data);
				} else {
					SaveCompanyActionLog((new CompanyLog)->actionVendorRegister,$vendor_data_id,"Vendor registred","vendor_master",$user_id_data,$user_name_data);
				}
				if($flag) {
					self::where('id',$vendor_data_id)->update(['is_approved' => IS_NOT_APPROVE,'status' => IS_NOT_APPROVE]);
				}
				if(isset($request->web) && $request->web == 1){
					/*----------------Send email to accounts ----------------------*/
					if(!empty(VENDOR_APPROVERS_EMAIL)){
						$emails = VENDOR_APPROVERS_EMAIL;
						$content 				= "<p>A new vendor <b>" . $vendor_name . "</b> is registered in BAMS. Kindly Please verify for approval. </p>";
						$from_address       	= env("MAIL_FROM_ADDRESS");
						$emailArray['subject'] 	= env('APP_NAME').": New Vendor Registered";
						$subject 				= env('APP_NAME').": New Vendor Registered";
						$emailArray['body'] 	= $content;
						$sendEmail 				= \Mail::send("company::emails.vendor_approval_notify",['data' => $emailArray], function($message) use ($from_address,$subject,$emails) {
											$message->from($from_address);
											$message->to($emails);
											$message->bcc('raj.brahmbhatt@nrmpl.com');
											$message->subject($subject);
						});
					}
					/*-------------------------------------------------------------*/
				}
				$customeData= array("id" => $vendor_id,"status"=>$notification_action_id);
				if(isset($request->id) && empty($request->id)){
					if($user_type == VENDOR_TYPE) {
						PushNotification::sendPushNotificationToUser($user_id_data,$ref_created_by,VENDOR_TYPE,COMPANY_USER_TYPE,$vendor_data_id,$notification_action_id,"vendor_master",$title,$message,$customeData);
					}
				}
				return $vendor;
			}
			return null;
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return $e;
		}
	}

	/*
	use 	: Store Vendor With Item  Details
	Author 	: KANAIYALAL CHENVA
	date	: 09-02-2022
	*/
	public static function VendorDestroy($request, $status=0)
	{
		if (isset($request->id) && !empty($request->id)) {

			$vendor = self::find($request->id);
			if($vendor){

				$status = ($vendor->status == 1) ? 0 : 1;
				$vendor->status = $status;
				if($vendor->save()){
					return true;
				}
			}
			return false;
		}
	}

	/*
	use 	: Store Company With Branch and Company User  Details
	Author 	: KANAIYALAL CHENVA
	date	: 02-02-2022
	*/
	public static function StoreVendorDetailV2($request)
	{
		DB::beginTransaction();
		try {
			$vendor     = self::StoreVendor($request);
			if (isset($vendor->id) && !empty($vendor->id)) {
				$branch_id 		= (isset($request->branch_id) && (!empty($request->branch_id)) ? $request->branch_id : 0);
				$branches 		= VendorBranches::StoreBranch($request,$branch_id,$vendor->id);
				$contactPerson 	= VendorContactPerson::StoreVendorContact($request->merge(['vendor_id' => $vendor->id]));
				$VendorBank 	= VendorBanks::StoreVendorBank($request->merge(['vendor_id' => $vendor->id, 'vendor_code' => $vendor->vendor_code]));
				DB::commit();
				return $vendor;
			}
			return false;
		} catch (\Exception $e) {
			DB::rollback();
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return $e;
		}
	}

	public static function StoreVendorDetail($request)
	{
		DB::beginTransaction();
		try {
			$vendor     = self::StoreVendor($request);
			if (isset($vendor->id) && !empty($vendor->id)) {
				$branch_id 		= (isset($request->branch_id) && (!empty($request->branch_id)) ? $request->branch_id : 0);
				$branches 		= VendorBranches::StoreBranch($request,$branch_id,$vendor->id);
				$contactPerson 	= VendorContactPerson::StoreVendorContact($request->merge(['vendor_id' => $vendor->id]));
				$VendorBank 	= VendorBanks::StoreVendorBank($request->merge(['vendor_id' => $vendor->id, 'vendor_code' => $vendor->vendor_code, 'branch_id' => $branches]));
				if(isset($request->service_data) && !empty($request->service_data)){
					$servicearray = [];
					foreach ($request->service_data as $key => $servicevalue) {
						$serviceCount = VendorServices::where('id',$servicevalue)->count();
						if(isset($serviceCount) && $serviceCount > 0){
							$servicearray[] = array('id'=>$servicevalue, 'service_name' => '');
						} else {
							$servicearray[] = array('id'=>0, 'service_name' => $servicevalue);
						}
					}
					if(!empty($servicearray) && count($servicearray) > 0){
						$request->request->add(['service' => json_encode($servicearray)]);
						$VendorService 	= VendorServices::StoreVendorServices($request);
					}
				}
				DB::commit();
				return $vendor;
			}
			return false;
		} catch (\Exception $e) {
			DB::rollback();
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return $e;
		}
	}

	/*
	Use 	: Vendor Approval
	Date 	: 24 Feb 2022
	Author 	: Hasmukhi
	*/
	public static function approveVendor($request,$vendor_id,$user_id,$user_type)
	{
		$remark 		= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$gst_verify 	= (isset($request->gst_verify) && (!empty($request->gst_verify)) ? $request->gst_verify : 0);
		$pan_verify 	= (isset($request->pan_verify) && (!empty($request->pan_verify)) ? $request->pan_verify : 0);
		$bank_verify 	= (isset($request->bank_verify) && (!empty($request->bank_verify)) ? $request->bank_verify : 0);
		$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		$payment_terms 	= (isset($request->payment_terms) && (!empty($request->payment_terms)) ? $request->payment_terms : 0);
		$ons_category 	= (isset($request->ons_category) && (!empty($request->ons_category)) ? $request->ons_category : 0);
		$expense_type 	= (isset($request->expense_type) && (!empty($request->expense_type)) ? $request->expense_type : 0);
		$msme_type 		= (isset($request->msme_type) && (!empty($request->msme_type)) ? $request->msme_type : 0);
		//$ons_code 		= (isset($request->ons_code) && (!empty($request->ons_code)) ? $request->ons_code : "");
		$VendorData 		= self::find($vendor_id);
		$regional_segment   = $VendorData['regional_segment'];
		$user_id_data 		= UserIdByUserType($user_type);
		$user_name_data		= UserNameByUserType($user_type);
		$vendor_data_id 	= 0;
		$send_link_date		= CURRENTDATETIME();
		if(!empty($VendorData))
		{
			$VendorData->is_approved 		= $status;
			$VendorData->approved_by 		= $user_id;
			if($status == VERIFY_VENDOR_STATUS){
				$VendorData->verify_date 	= date("Y-m-d H:i:s");
				$VendorData->verify_by 		= $user_id;
				$VendorData->is_verify 		= APPROVE_VENDOR_STATUS;
			} elseif ($status == APPROVE_VENDOR_STATUS) {
				if(empty($VendorData->ons_code)){
					$code_data 				= MasterCodes::getMasterCode(MASTER_CODES_ONS);
					$ons_code 			= $code_data->prefix . LeadingZero($code_data->code_value + 1,5);
					MasterCodes::updateMasterCode(MASTER_CODES_ONS, $code_data->code_value + 1);
					$VendorData->ons_code 	= $ons_code;
				}
				$netsuitId = NetSuitDataProcessMaster::where("record_id",$vendor_id)->where("table_name",'vendor_master')->value('id');
				if(!empty($netsuitId) && $netsuitId > 0){
					NetSuitDataProcessMaster::where('id',$netsuitId)->update(['process' => 0, 'updated_at'=> CURRENTDATETIME()]);
				} else {
					$netSuitMaster = new NetSuitDataProcessMaster;
					$netSuitMaster->table_name 	= 'vendor_master';
					$netSuitMaster->record_id 	= $vendor_id;
					$netSuitMaster->company_id 	= 1;
					$netSuitMaster->process 	= 0;
					$netSuitMaster->created_at 	= 0;
					$netSuitMaster->updated_at 	= 0;
					if($netSuitMaster->save()){
						$netSuitMasterId = $netSuitMaster->id;
					}
				}
			}
			$VendorData->approved_at 		= CURRENTDATETIME();
			$VendorData->remark 			= (!empty($remark)) ? $remark : '';
			$VendorData->gst_verify 		= (($VendorData->status == 0 && $status != REJECT_VENDOR_STATUS) || ($VendorData->status == 2)) ? $gst_verify 	: $VendorData->gst_verify;
			$VendorData->pan_verify 		= (($VendorData->status == 0 && $status != REJECT_VENDOR_STATUS) || ($VendorData->status == 2)) ? $pan_verify 	: $VendorData->pan_verify;
			//$VendorData->ons_code 			= (($VendorData->status == 0 && $status != REJECT_VENDOR_STATUS) || ($VendorData->status == 2)) ? $ons_code 	: $VendorData->ons_code;
			$VendorData->payment_terms 		= (($VendorData->status == 0 && $status != REJECT_VENDOR_STATUS) || ($VendorData->status == 2)) ? $payment_terms 	: $VendorData->payment_terms;
			$VendorData->ons_category 		= (($VendorData->status == 0 && $status != REJECT_VENDOR_STATUS) || ($VendorData->status == 2)) ? $ons_category 	: $VendorData->ons_category;
			$VendorData->expense_type 		= (($VendorData->status == 0 && $status != REJECT_VENDOR_STATUS) || ($VendorData->status == 2)) ? $expense_type 	: $VendorData->expense_type;
			$VendorData->msme_type 			= (($VendorData->status == 0 && $status != REJECT_VENDOR_STATUS) || ($VendorData->status == 2)) ? $msme_type 	: $VendorData->msme_type;
			$VendorData->status 			= $status;
			if($status == REJECT_VENDOR_STATUS) {
				$VendorData->send_link_at 	= $send_link_date;
			}
			if($VendorData->save())
			{
				$vendor_data_id 		= $VendorData->id;
				$mobile 				= $VendorData->mobile;
				$name 					= $VendorData->name;
				$username 				= $VendorData->username;
				$email 					= $VendorData->email;
				$created_by 			= $VendorData->created_by;
				$company_user_email 	= CompanyUser::where('companyuserid',$created_by)->value('email');
				VendorBanks::where('id',$vendor_data_id)->update(['bank_verify' => $bank_verify]);
				VendorBranches::where('vendor_id',$vendor_id)->where('is_head_qtr',VENDOR_BRANCH_IS_HEAD_QTR)->update(['is_approved'=>VENDOR_BRANCH_IS_VERIFIED, 'is_active'=>VENDOR_BRANCH_IS_VERIFIED, "approved_at" => CURRENTDATETIME(), "approved_by" => $user_id]);
				$title 					= trans('message.APPROVE_VENDOR_TITLE');
				$message 				= trans('message.APPROVE_VENDOR_MESSAGE');
				if($status == 1 && $regional_segment==1){
					$notification_action_id	= (new PushNotificationAction)->actionVendorApprove;
					$smsactionid 			= (new SendSMSAction)->vendorApprove;
					$sms_text 				= trans('message.REGISTRATION_AND_APPROVAL',['NAME'=>$name]);
					SendSMS::sendMessage($vendor_id, $smsactionid, $mobile, VENDOR_TYPE, REGISTRATION_AND_APPROVAL,NULL, NULL, $sms_text);
				}
				$emailArray['to'] 			= $email;
				$emailArray['vendor_name'] 	= $name;
				$emailArray['username'] 	= $username;
				$emailArray['link'] 		= route('vendor');
				$emailArray['status'] 		= $status;
				$emailArray['content'] 		= $remark;
				if($status == 2) {
					$emailArray['content'] 	= $remark;
					$emailArray['link'] 	= url(route('vendor.register', ['id' => encode($vendor_id)]));
				}
				$subject 					= ($status == 2)?"Vendor Reject in BAMS":"Vendor Registration in BAMS";
				if(($status == 1 || $status == 2) && $regional_segment==1){
					if(!empty($email)){
						Mail::send("company::emails.vendor_register", ['data' => $emailArray], function ($message) use($email,$subject,$company_user_email) {
							$bcc = (isset($company_user_email) && (!empty($company_user_email)) ? $company_user_email : '');
							$message->to($email)
							->bcc($bcc)
							->subject($subject);
							
						});
					}
				}
				if($status == VERIFY_VENDOR_STATUS && $regional_segment==1){
					$message 				= trans('message.VENDOR_WAITFOR_APPROVAL');
					$notification_action_id	= (new PushNotificationAction)->actionVendorApprove;
					$customeData 	= array("id" => $vendor_id,"status"=>$notification_action_id);
					foreach (TWO_LEVEL_VENDOR_CAN_APPROVED_BY_ID as $approver) {
						PushNotification::sendPushNotificationToUser($user_id_data,$approver,VENDOR_TYPE,COMPANY_USER_TYPE,$vendor_id,$notification_action_id,"vendor_master",$title,$message,$customeData);
					}
				}
				if(isset($request->status) && !empty($request->status) && ($request->status == APPROVE_VENDOR_STATUS)){
					SaveCompanyActionLog((new CompanyLog)->actionVendorApprove,$vendor_id,"Vendor approved","vendor_master",$user_id_data,$user_name_data);
				}elseif(isset($request->status) && !empty($request->status) && ($request->status == VERIFY_VENDOR_STATUS)){
					SaveCompanyActionLog((new CompanyLog)->actionVendorApprove,$vendor_id,"Vendor verifed successfully","vendor_master",$user_id_data,$user_name_data);
				}else {
					SaveCompanyActionLog((new CompanyLog)->actionVendorApprove,$vendor_id,"Vendor reject","vendor_master",$user_id_data,$user_name_data);
				}
			}
		}
		return $vendor_data_id;
	}
	
	/*
	Use 	: getById vendor
	Date 	: 24 Feb 2022
	Author 	: Hasmukhi
	*/
	public static function getById($request,$vendor_id=0)
	{
		try{
			$company_id 		= (isset($request->user()->company_id) && (!empty($request->user()->company_id)) ? $request->user()->company_id : 0);
			$LoginUserID 		= (isset($request->user()->companyuserid) && (!empty($request->user()->companyuserid)) ? $request->user()->companyuserid : 0);
			$com_id 			= (isset($request->company_id) && (!empty($request->company_id)) ? $request->company_id : 0);
			$companyuserid 		= (isset($request->user()->companyuserid) && (!empty($request->user()->companyuserid)) ? $request->user()->companyuserid : "");
			$group_id 			= (!empty($companyuserid) ? CompanyUser::where('companyuserid',$companyuserid)->value('user_type') : 0);
			$user_type 			= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
			$vendor_company_id	= (!empty($company_id) ? $company_id : $com_id);
			$table 				= new self;
			$table 				= $table->getTable();
			$data 				= self::with('banks', 'persons')->leftJoin("vendor_branches" ,function($SqlQuery) use($table){
					$SqlQuery->on("$table.id","vendor_branches.vendor_id");
					$SqlQuery->where("vendor_branches.is_head_qtr",'=',1);
					$SqlQuery->where('vendor_branches.is_active',1);
				})
			->leftJoin("reference_verification_master as rvm", "rvm.vendor_id", "=", "$table.id")
			->leftJoin("country_master", "vendor_branches.country", "=", "country_master.country_id")
			->leftJoin("state_master", "vendor_branches.state", "=", "state_master.state_id")
			->leftJoin("city_master", "vendor_branches.city", "=", "city_master.city_id")
			->leftjoin("company_parameter", "company_parameter.para_id", "=", "$table.msme_type")
			->leftjoin("organization_type_master", "$table.organization_type", "=", "organization_type_master.id")
			->leftjoin('company_parameter as CP','CP.para_id',"$table.payment_terms")
			->leftjoin('company_parameter as OC','OC.para_id',"$table.ons_category")
			->leftjoin('company_parameter as ET','ET.para_id',"$table.expense_type")
			->leftjoin('company_user as APPROVER',"$table.approved_by",'APPROVER.companyuserid')
			->leftjoin('company_user as CREATER','CREATER.companyuserid',"$table.created_by")
			->leftjoin('department','department.id','CREATER.department_id')
			->leftjoin('designation','designation.id','CREATER.designation_id')
			->leftjoin('city_master as CREATERCITY','CREATERCITY.city_id','CREATER.city')
			->leftjoin('company_user as CU','CU.companyuserid',"$table.created_by")
			->leftjoin('company_user as VU','VU.companyuserid',"$table.verify_by")
			->select("$table.*",
					"rvm.created_by as reference_no_creater",
					"CU.department_id as department_id",
					"CU.designation_id as designation_id",
					"department.name as department_name",
					"designation.name as designation_name",
					"CREATER.mobile as creater_mobile",
					"CREATERCITY.city as creater_location",
					DB::raw("state_master.state_name as state_name"),
					DB::raw("company_parameter.para_value as msme_type_name"),
					DB::raw("state_master.gst_state_code_id as gst_state_code"),
					DB::raw("city_master.city as city_name"),
					DB::raw("country_master.country_name  as country_name"),
					DB::raw("CP.para_value as payment_terms_name"),
					DB::raw("OC.para_value as ons_category_name"),
					DB::raw("ET.para_value as expense_type_name"),
					DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
					DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS create_by_name"),
					DB::raw("CONCAT(VU.firstname,' ',VU.lastname) AS verify_by_name"),
					DB::raw("organization_type_master.organization_type  as organization_type_title"))
			->where("$table.id",$vendor_id)
			->first();
			if($data)
			{
				$lat 						= "";
				$branch_id 					= "";
				$lon 						= "";
				$gst_no 					= "";
				$gst_document 				= "";
				$full_address 				= "";
				$branch_zipcode 			= "";
				$branch_city_id 			= "";
				$branch_city 				= "";
				$branch_state_id 			= "";
				$branch_state 				= "";
				$branch_country_id 			= "";
				$branch_country 			= "";
				$branch_nearest_landmark 	= "";
				$branch_gst_registered 		= "";
				$vendorBranch = VendorBranches::select(
					"vendor_branches.lat",
					"vendor_branches.id as branch_id",
					"vendor_branches.lon",
					"vendor_branches.gst_no",
					"vendor_branches.gst_docs as gst_document",
					"vendor_branches.address as full_address",
					"vendor_branches.zipcode as branch_zipcode",
					"vendor_branches.city as branch_city_id",
					"vendor_branches.city_name as branch_city",
					"vendor_branches.state as branch_state_id",
					"vendor_branches.state_name as branch_state",
					"vendor_branches.country as branch_country_id",
					"vendor_branches.country_name as branch_country",
					"vendor_branches.nearest_landmark as branch_nearest_landmark",
					"vendor_branches.gst_registered as branch_gst_registered")
				->where("vendor_id",$vendor_id)
				->where("is_head_qtr",1)
				//->where("is_active",1)
				->first();
				if(!empty($vendorBranch)){
					$vendorBranch->gst_document = (!empty($vendorBranch->gst_document)) ? MediaMaster::getMediaFromStorageById($vendorBranch->gst_document) : "";
					$lat 						= $vendorBranch->lat;
					$branch_id 					= $vendorBranch->branch_id;
					$lon 						= $vendorBranch->lon;
					$gst_no 					= $vendorBranch->gst_no;
					$gst_document  				= $vendorBranch->gst_document;
					$full_address  				= $vendorBranch->full_address;
					$branch_zipcode  			= $vendorBranch->branch_zipcode;
					$branch_city_id  			= $vendorBranch->branch_city_id;
					$branch_city  				= $vendorBranch->branch_city;
					$branch_state_id  			= $vendorBranch->branch_state_id;
					$branch_state  				= $vendorBranch->branch_state;
					$branch_country_id  		= $vendorBranch->branch_country_id;
					$branch_country  			= $vendorBranch->branch_country;
					$branch_nearest_landmark  	= $vendorBranch->branch_nearest_landmark;
					$branch_gst_registered  	= $vendorBranch->branch_gst_registered;
				}
				$data->lat 						= $lat;
				$data->branch_id 				= $branch_id;
				$data->lon 						= $lon;
				$data->gst_no 					= $gst_no;
				$data->gst_document  			= $gst_document;
				$data->full_address  			= $full_address;
				$data->branch_zipcode  			= $branch_zipcode;
				$data->branch_city_id  			= $branch_city_id;
				$data->branch_city  			= $branch_city;
				$data->branch_state_id  		= $branch_state_id;
				$data->branch_state  			= $branch_state;
				$data->branch_country_id  		= $branch_country_id;
				$data->branch_country  			= $branch_country;
				$data->branch_nearest_landmark  = $branch_nearest_landmark;
				$data->branch_gst_registered  	= $branch_gst_registered;
				$data->vendorBranches 			= VendorBranches::select(
					"vendor_branches.id",
					"vendor_branches.ho_name",
					"vendor_branches.address as full_address",
					"vendor_branches.city_name as branch_city_name")
				->where("vendor_id",$vendor_id)
				->get();
				if(!empty($data->banks))
				{
					foreach($data->banks as $b_key=>$b_value)
					{
						$bank_docs 						= (isset($b_value->bank_docs) && (!empty($b_value->bank_docs))?MediaMaster::getMediaFromStorageById($b_value->bank_docs):array());
						$account_type 					= (isset($b_value->account_type) && (!empty($b_value->account_type)) ? $b_value->account_type : "");
						$b_value['bank_docs'] 			= $bank_docs;
						$b_value['account_type_name'] 	= (!empty($account_type) ? CompanyParameter::where('para_id',$account_type)->value('para_value') : "");
					}
				}
				if(!empty($data->persons) && isset($data->persons[0]))
				{
					foreach($data->persons as $p_key=>$p_value)
					{
						$contact_type_id 				= (isset($p_value->contact_type_id) && (!empty($p_value->contact_type_id)) ? $p_value->contact_type_id : "");
						$p_value['contact_type_name'] 	= (!empty($contact_type_id) ? CompanyParameter::where('para_id',$contact_type_id)->value('para_value') : "");
					}
				}
				$aadhar_docs				= (isset($data["aadhar_docs"]) && !empty($data["aadhar_docs"]) ? MediaMaster::getMediaFromStorageById($data["aadhar_docs"]) : []);
				$gst_docs					= (isset($data->gst_document) && !empty($data->gst_document) ?$data->gst_document  : []);
				$pan_docs					= (isset($data["pan_docs"]) && !empty($data["pan_docs"]) ? MediaMaster::getMediaFromStorageById($data["pan_docs"]) : []);
				$msme_docs					= (isset($data["msme_docs"]) && !empty($data["msme_docs"]) ? MediaMaster::getMediaFromStorageById($data["msme_docs"]) : []);
				$cin_docs					= (isset($data["cin_docs"]) && !empty($data["cin_docs"]) ? MediaMaster::getMediaFromStorageById($data["cin_docs"]) : []);
				$certificate_docs			= (isset($data["certificate_docs"]) && !empty($data["certificate_docs"]) ? MediaMaster::getMediaFromStorageById($data["certificate_docs"]) : []);
				$full_address				= (isset($data["full_address"]) && !empty($data["full_address"]) ? $data["full_address"] : "");
				$create_by_name				= (isset($data["create_by_name"]) && !empty($data["create_by_name"]) ? $data["create_by_name"] : "");
				$cin_no						= (isset($data["cin_no"]) && !empty($data["cin_no"]) ? $data["cin_no"] : "");
				$aadhar_no					= (isset($data["aadhar_no"]) && !empty($data["aadhar_no"]) ? $data["aadhar_no"] : "");
				$reference_no_creater		= (isset($data["reference_no_creater"]) && !empty($data["reference_no_creater"]) ? $data["reference_no_creater"] : "");
				$branch_zipcode				= (isset($data["branch_zipcode"]) && !empty($data["branch_zipcode"]) ? $data["branch_zipcode"] : "");
				$branch_city				= (isset($data["branch_city"]) && !empty($data["branch_city"]) ? $data["branch_city"] : "");
				$branch_state				= (isset($data["branch_state"]) && !empty($data["branch_state"]) ? $data["branch_state"] : "");
				$branch_country				= (isset($data["branch_country"]) && !empty($data["branch_country"]) ? $data["branch_country"] : "");
				$branch_nearest_landmark	= (isset($data["branch_nearest_landmark"]) && !empty($data["branch_nearest_landmark"]) ? $data["branch_nearest_landmark"] : "");
				$is_approved 				= (isset($data["is_approved"]) ? $data["is_approved"] : 0);
				$approved_by_name			= (isset($data["approved_by_name"]) && !empty($data["approved_by_name"]) ? $data["approved_by_name"] : "");
				$create_by_type				= (isset($data["create_by_type"]) && !empty($data["create_by_type"]) ? $data["create_by_type"] : "");
				$created_by					= (isset($data["created_by"]) && !empty($data["created_by"]) ? $data["created_by"] : "");
				$approveRights 				= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				$data->aadhar_docs 			= $aadhar_docs;
				$data->gst_docs 			= $gst_docs;
				$data->pan_docs 			= $pan_docs;
				$data->msme_docs 			= $msme_docs;
				$data->cin_docs 			= $cin_docs;
				$data->certificate_docs 	= $certificate_docs;
				$data->address 				= $full_address;
				$data->create_by_name 		= ($create_by_type == 2) ? $reference_no_creater : $create_by_name;
				$data->approved_by_name 	= $approved_by_name;
				$data->approveRights		= $approveRights;
				$data->created_by			= $created_by;
				$data->companyuserid		= $companyuserid;
				$data->zipcode				= $branch_zipcode;
				$data->city					= $branch_city;
				$data->state				= $branch_state;
				$data->country				= $branch_country;
				$data->nearest_landmark		= $branch_nearest_landmark;
				$data->cin_no				= $cin_no;
				$data->aadhar_no			= $aadhar_no;
				$data->encode_vendor_id 	= encode($vendor_id);
				$disclosureCnt 				= 0;
				$two_level_approval 		= 0;
				$disclosureCnt 				= \DB::table('vendor_disclosure_of_rel_party_mapping')->where("vendor_id",$data->id)->where("disclosure_value",'!=','0')->count();
				$data->two_level_approval 	= ($disclosureCnt > 0) ? 1 : 0;
				$data->need_to_verify 		= (($data->status == 0) && $disclosureCnt > 0 && $reference_no_creater != $companyuserid && $created_by != $companyuserid) ? 1 : 0;
				
				if($data->two_level_approval == 1){
					$isApprove					= ($approveRights && ($is_approved == 0 || $is_approved == VERIFY_VENDOR_STATUS) && $created_by != $companyuserid && in_array($LoginUserID,TWO_LEVEL_VENDOR_CAN_APPROVED_BY_ID)) ? true : false;
					if($is_approved == VERIFY_VENDOR_STATUS && in_array($LoginUserID,TWO_LEVEL_VENDOR_CAN_APPROVED_BY_ID)){
						$isApprove 	= true;
					}
				}else{
					$isApprove = ($approveRights && ($is_approved == 0 || $is_approved == VERIFY_VENDOR_STATUS) && $created_by != $companyuserid ) ? true : false;
				}
				$data->isApprove 			= $isApprove;
				$data->encode_vendor_id 	= encode($vendor_id);
				$data->disclosure_data 		= VendorDisclosureOfRelPartyMaster::GetDisclosureDataByVendorID($vendor_id);
				$data->vendor_services 		= VendorServices::ServiceList($vendor_id);
				$data->gst_registerd 		= $data->branch_gst_registered;
			}
			return $data;
		}catch(\Exception $e){
			\Log::info($e->getMessage()." ".$e->getLine()." ".$e->getFile());
		}
	}
	
	/*
	Use 	: Change password
	Date 	: 08 March 2022
	Author 	: Hasmukhi
	*/
	public static function changePassword($request,$vendor_id=0)
	{
		$vendorData 	= self::where('id',$vendor_id)->first();
		if(Hash::check($request->old_password,$vendorData->password)) {
			if(!empty($vendorData))
			{
				self::where('id',$vendor_id)->update(['password'=>  Hash::make($request->password)]);
				return true;
			}
			else
			{
				return false;
			}
		} else {
			return false;
		}
	}

	/*
	Use     : Get Login USer id
	Date    : 08 March 2022
	Author  : Hasmukhi
	*/
	public static function GetLoginVendorUserID()
	{
		$id 	= 0;
		if (\Auth::guard(VENDOR_GUARD_WEB)->check()) {
			$id = \Auth::guard(VENDOR_GUARD_WEB)->user()->id;
		} else if (\Auth::guard(VENDOR_GUARD_API)->check()){
			$id = \Auth::guard(VENDOR_GUARD_API)->user()->id;
		}
		return $id;
	}

	/*
	Use     : Get Login User name
	Date    : 08 March 2022
	Author  : Hasmukhi
	*/
	public static function GetLoginVendorUserName()
	{
		$name 		= '';
		if (\Auth::guard(VENDOR_GUARD_WEB)->check()) {
			$name 	= \Auth::guard(VENDOR_GUARD_WEB)->user()->name;
		} else if (\Auth::guard(VENDOR_GUARD_API)->check()){
			$name 	= \Auth::guard(VENDOR_GUARD_API)->user()->name;
		}
		return $name;
	}

	/*
	Use 	: Forgot Password
	Date 	: 11 Oct 2021
	Author 	: Hasmukhi
	*/
	public static function forgotPassword($request)
	{
		$email  = (isset($request->email) && (!empty($request->email)) ? $request->email : "");
		$user   = self::where('email', '=', $email)->first();
		$status = 0;
		if($user)
		{
			$name 					= $user->name;
			$from_address       	= env("MAIL_FROM_ADDRESS");
			$from_address_name  	= env("MAIL_FROM_NAME");
			$reply_to           	= env("REPLY_TO_EMAIL");
			$emailArray['to'] 		= $email;
			$emailArray['subject'] 	= env('APP_NAME').": New Password";
			$subject   				= env('APP_NAME').": New Password";
			$password 				= getRandomString(10);
			$user->password 		= Hash::make($password);
			$user->password 		= bcrypt($password);
			$user->save();
			$content 				= "<h1>" . $name . "</h1><p>Your new password is: " . $password."</p>";
			$emailArray['body'] 	= $content;
			$sendEmail 				= \Mail::send("company::emails.index",['data' => $emailArray], function($message) use ($from_address,$subject,$email) {
								$message->from($from_address);
								$message->to($email);
								$message->subject($subject);
			});
			$status = 1;
		}
		return $status;
	}

	/*
	Use 	: save VendorRegister
	Date 	: 28 March 2022
	Author 	: Hasmukhi
	*/
	public static function saveRegister($request)
	{
		try{
			$reference_no 	= (isset($request->reference_no) && (!empty($request->reference_no)) ? $request->reference_no : "");
			$mobile 		= (isset($request->mobile) && (!empty($request->mobile)) ? $request->mobile : "");
			$username 		= (isset($request->username) && (!empty($request->username)) ? $request->username : "");
			$user 			= (isset($request->user) && (!empty($request->user)) ? $request->user : "");
			$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
			$password 		= (isset($request->password) && (!empty($request->password)) ? Hash::make($request->password) : "");
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$regional_segment 		= (isset($request->regional_segment) && (!empty($request->regional_segment)) ? $request->regional_segment : 0);
			$payment_terms 	= (isset($request->payment_terms) && (!empty($request->payment_terms)) ? $request->payment_terms : 0);
			$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
			$vendor_data_id = 0;
			$vendorData 	= [];
			$company_data_id= 0;
			$data_password 	= '';
			$data_email 	= '';
			$ref_data 	 	= '';
			$data 			= new self;
			if(!empty($reference_no)) {
				$ven_ref_data 			= self::where('reference_no',$reference_no)->first();
				$ref_data 				= ReferenceVerificationMaster::where('reference_no',$reference_no)->first();
				$company_data_id 		= (isset($ref_data->company_id) && (!empty($ref_data->company_id)) ? $ref_data->company_id : 0);
				if(!$ven_ref_data){
					$data 					= new self;
					$code_data 				= MasterCodes::getMasterCode(MASTER_CODES_VENDOR);
					$vendor_code 			= $code_data->prefix . LeadingZero($code_data->code_value + 1);
					$data->reference_no		= $reference_no;
					$data->vendor_code 		= $vendor_code;
					$payment_terms 			= ($ref_data) ? $ref_data->payment_terms : 0;
					MasterCodes::updateMasterCode(MASTER_CODES_VENDOR, $code_data->code_value + 1);
				} else {
					$data 				 	= $ven_ref_data;
					$payment_terms 			= ($ven_ref_data) ? $ven_ref_data->payment_terms : 0;
				}
			} else if(!empty($vendor_id)) {
				$data 					= self::where('id',$vendor_id)->first();
				$company_data_id 		= (isset($data->company_id) && (!empty($data->company_id)) ? $data->company_id : 0);
				$data_password 			= (isset($data->password) && (!empty($data->password)) ? $data->password : "");
				$data_email 			= (isset($data->email) && (!empty($data->email)) ? $data->email : "");
			} else {
				$code_data 				= MasterCodes::getMasterCode(MASTER_CODES_VENDOR);
				$vendor_code 			= $code_data->prefix . LeadingZero($code_data->code_value + 1);
				$data->reference_no		= NULL;
				$data->vendor_code 		= $vendor_code;
				$data_password 			= "";
				$data_email 			= "";
				MasterCodes::updateMasterCode(MASTER_CODES_VENDOR, $code_data->code_value + 1);
			}

			$company_id 				= (isset($request->company_id) && (!empty($request->company_id)) ? $request->company_id : $company_data_id);
			$email 						= (isset($request->email) && (!empty($request->email)) ? $request->email : $data_email);
			$password 					= (!empty($password)) ? $password : $data_password;
			$data->mobile				= $mobile;
			$data->email				= $email;
			$data->username				= $username;
			$data->password				= $password;
			$data->company_id 			= $company_id;
			$data->regional_segment 	= $regional_segment;
			$data->payment_terms 		= $payment_terms;
			if($data->save())
			{
				$vendor_data_id 		= $data->id;
				$request->request->add(['company_id' => $company_id]);
				$storage_path 	= 'vendor/' . $vendor_data_id;
				if($request->hasFile('aadhar_docs')) {
					$flag 				= true;
					$company_id			= VendorMaster::where('id', $vendor_data_id)->value('company_id');
					$image				= $request->file('aadhar_docs');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('aadhar_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_data_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$vendor_data_id)->update(['aadhar_docs'=>$media_business_img->id]);
				}
				$final_step 			= (isset($data->step_no) && (!empty($data->step_no)) ? $data->step_no : 0);
				if(!empty($reference_no)) {
					ReferenceVerificationMaster::where('reference_no',$reference_no)->update(['is_used'=> 1,'vendor_id' => $vendor_data_id]);
					if($ref_data){
						$created_by 	= (isset($ref_data->created_by) && (!empty($ref_data->created_by)) ? $ref_data->created_by : 0);
						$created_by_type= COMPANY_USER_TYPE;
						self::where('id',$vendor_data_id)->update(["created_by" => $created_by,"created_by_type" => $created_by_type]);
					}
				} else {
					$created_by 		= ($user_type == COMPANY_USER_TYPE) ? $user->companyuserid : $vendor_data_id;
					$created_by_type	= $user_type;
					$updated_by 		= ($user_type == COMPANY_USER_TYPE) ? $user->companyuserid : $vendor_id;
					$updated_by_type	= $user_type;
					self::where('id',$vendor_data_id)->update(["created_by" => $created_by,"created_by_type" => $created_by_type]);
					$user_id_data 		= UserIdByUserType($created_by_type);
					$user_name_data		= UserNameByUserType($created_by_type);
					$update_user_name 	= UserIdByUserType($updated_by_type);
					$update_user_name 	= UserIdByUserType($updated_by_type);
					if($step == 1 && $final_step != 6){
						self::where('id',$vendor_data_id)->update(["created_by" => $created_by,"created_by_type" => $created_by_type]);
						self::where('id',$vendor_data_id)->update(["step_no" => $step]);
						SaveCompanyActionLog((new CompanyLog)->actionVendorBasicDetailStore,$vendor_data_id,"Vendor Basic Detail","vendor_master",$created_by,$user_name_data,"",$created_by_type);
					}
					self::where('id',$vendor_data_id)->update(["updated_by" => $updated_by,"updated_by_type" => $updated_by_type]);
					SaveCompanyActionLog((new CompanyLog)->actionVendorBasicDetailUpdate,$vendor_data_id,"Vendor Basic Detail","vendor_master",$updated_by,$user_name_data,"",$created_by_type);
				}
				$vendorData = self::select("vendor_master.id","vendor_master.mobile","vendor_master.email","vendor_master.reference_no","vendor_master.regional_segment",
											"vendor_master.vendor_code","vendor_master.name","vendor_master.gst_registerd","vendor_master.aadhar_no","vendor_master.aadhar_docs",
											"vendor_branches.gst_no",
											"vendor_master.organization_type",
											"vendor_branches.lat",
											"vendor_branches.id as branch_id",
											"vendor_branches.bank_id",
											"vendor_branches.lon",
											"vendor_branches.address",
											"vendor_branches.zipcode",
											"vendor_branches.city as branch_city_id",
											"vendor_branches.city_name as branch_city",
											"vendor_branches.state as branch_state_id",
											"vendor_branches.state_name as branch_state",
											"vendor_branches.country as branch_country_id",
											"vendor_branches.country_name as branch_country",
											"vendor_branches.nearest_landmark",
											"vendor_branches.gst_docs as gst_document",
											DB::raw("state_master.state_name as state_name"),
											DB::raw("state_master.gst_state_code_id as gst_state_code"),
											DB::raw("city_master.city as city_name"),
											DB::raw("country_master.country_name  as country_name"))
									->leftJoin("vendor_branches" ,function($SqlQuery){
										$SqlQuery->on("vendor_master.id","vendor_branches.vendor_id");
										$SqlQuery->where("vendor_branches.is_head_qtr",'=',1);
										$SqlQuery->where('vendor_branches.is_active',1);
									})
									->leftJoin("state_master", "vendor_branches.state", "=", "state_master.state_id")
									->leftJoin("city_master", "vendor_branches.city", "=", "city_master.city_id")
									->leftJoin("country_master", "vendor_branches.country", "=", "country_master.country_id")
									->leftjoin("organization_type_master", "vendor_master.organization_type", "=", "organization_type_master.id")->where('vendor_master.id',$vendor_data_id)
									->first();
				$vendorData['country_name'] 		= (isset($vendorData->country_name) && (!empty($vendorData->country_name)) ? $vendorData->country_name : "");
				$vendorData['state_name'] 			= (isset($vendorData->state_name) && (!empty($vendorData->state_name)) ? $vendorData->state_name : "");
				$vendorData['gst_state_code'] 		= (isset($vendorData->gst_state_code_id) && (!empty($vendorData->gst_state_code_id)) ? $vendorData->gst_state_code_id : "");
				$vendorData['city_name'] 			= (isset($vendorData->city_name) && (!empty($vendorData->city_name)) ? $vendorData->city_name : "");
				$vendorData['branch_id'] 			= (isset($vendorData->branch_id) && (!empty($vendorData->branch_id)) ? $vendorData->branch_id : 0);
				$vendorData['organization_type'] 	= (isset($vendorData->organization_type) && (!empty($vendorData->organization_type)) ? $vendorData->organization_type : 0);
				$vendorData['lat'] 					= (isset($vendorData->lat) && (!empty($vendorData->lat)) ? $vendorData->lat : "0.0");
				$vendorData['lon'] 					= (isset($vendorData->lon) && (!empty($vendorData->lon)) ? $vendorData->lon : "0.0");
				$vendorData['address'] 				= (isset($vendorData->address) && (!empty($vendorData->address)) ? $vendorData->address : "");
				$vendorData['branch_city_id'] 		= (isset($vendorData->branch_city_id) && (!empty($vendorData->branch_city_id)) ? $vendorData->branch_city_id : "");
				$vendorData['branch_city'] 			= (isset($vendorData->branch_city) && (!empty($vendorData->branch_city)) ? $vendorData->branch_city : "");
				$vendorData['branch_state_id'] 		= (isset($vendorData->branch_state_id) && (!empty($vendorData->branch_state_id)) ? $vendorData->branch_state_id : "");
				$vendorData['branch_state'] 		= (isset($vendorData->branch_state) && (!empty($vendorData->branch_state)) ? $vendorData->branch_state : "");
				$vendorData['branch_country_id'] 	= (isset($vendorData->branch_country_id) && (!empty($vendorData->branch_country_id)) ? $vendorData->branch_country_id : "");
				$vendorData['branch_country'] 		= (isset($vendorData->branch_country) && (!empty($vendorData->branch_country)) ? $vendorData->branch_country : "");
				$vendorData['nearest_landmark'] 	= (isset($vendorData->nearest_landmark) && (!empty($vendorData->nearest_landmark)) ? $vendorData->nearest_landmark : "");
				$vendorData['zipcode'] 				= (isset($vendorData->zipcode) && (!empty($vendorData->zipcode)) ? $vendorData->zipcode : "");
				$vendorData['gst_docs']				= (isset($vendorData->gst_document) && !empty($vendorData->gst_document) ? MediaMaster::getMediaFromStorageById($vendorData->gst_document) : []);
				$vendorData['aadhar_docs']				= (isset($vendorData->aadhar_docs) && !empty($vendorData->aadhar_docs) ? MediaMaster::getMediaFromStorageById($vendorData->aadhar_docs) : []);
				$vendorData['vendor_id']			= (isset($vendorData->id) && !empty($vendorData->id) ? $vendorData->id : []);
			}
			// prd($vendorData);
			return $vendorData;
		}catch(\Exception $e){
			\Log::info($e->getMessage()." ".$e->getFile()." ".$e->getLine());
		}
	}

	/*
	Use 	: save refno
	Date 	: 28 March 2022
	Author 	: Hasmukhi
	*/
	public static function checkRefNo($request)
	{
		$reference_no 	= (isset($request->reference_no) && (!empty($request->reference_no)) ? $request->reference_no : "");
		$vendor_id 		= 0;
		$vendor_data	= [];
		$request->request->add(['reference_no' => $reference_no]);
		$data 			= ReferenceVerificationMaster::getReferenceNoById($request);
		if(!empty($data) > 0) {
			$vendor_id 	= (isset($data["vendor_id"]) && (!empty($data["vendor_id"])) ? $data["vendor_id"] : 0);
			$vendor_name= (isset($data["vendor_name"]) && (!empty($data["vendor_name"])) ? $data["vendor_name"] : "");
			$mobile 	= (isset($data["mobile"]) && (!empty($data["mobile"])) ? $data["mobile"] : "");
			$username 	= (isset($data["username"]) && (!empty($data["username"])) ? $data["username"] : "");
			$email 		= (isset($data["email"]) && (!empty($data["email"])) ? $data["email"] : "");

			$vendor_data["vendor_id"] 	= $vendor_id;
			$vendor_data["vendor_name"]	= $vendor_name;
			$vendor_data["username"]	= $username;
			$vendor_data["email"]		= $email;
			$vendor_data["mobile"] 		= $mobile;
			if(isset($data['step_no']) && $data['step_no'] != NULL && $data['step_no'] > 0 && $data['step_no'] < 6){
				if(!empty($mobile)){

					$vendor 		= self::where('mobile', $mobile)->first();
					$randomid 		= GenerateRandormNumber(100000,999999);
					$date 			= \Carbon\Carbon::now();
					$smsactionid 	= (new SendSMSAction)->actionSendOTP;
					$sms_text 		= trans('message.SMS_OTP_SENT',['OTP_CODE'=>$randomid]);
					$date->addMinutes(ADD_MINUTES);
					$is_verified 	= 0;
					$vendor_info 	= array();
					if(!empty($vendor)) {
						$expire_time 			= $date->addMinutes(ADD_MINUTES);
						$vendor->otp_code 		= $randomid;
						$date 					= CURRENTDATETIME();
						$vendor->otp_expired_time 	= $expire_time;
						if ($vendor->save()) {
							$vendor_id 				= $vendor->id;
							SendSMS::sendMessageOTP($vendor_id, $smsactionid,  $mobile, VENDOR_TYPE, SMS_TEMPLATE_VERIFICATION_OTP_V2,$randomid, NULL, $sms_text);
						}
					}
				}
				$request->request->add(['mobile' => $mobile]);
				$request->request->add(['vendor_id' => $vendor_id]);

				$vendor_data['otp_flag'] = true;
			} else {
				$vendor_data['otp_flag'] = false;
			}
		}
		return $vendor_data;
	}

	/*
	Use 	: save vendor gst data
	Date 	: 28 March 2022
	Author 	: Hasmukhi
	*/
	public static function saveVendorGstData($request,$user_type="")
	{
		$gst_registerd 		= (isset($request->gst_registered) && (!empty($request->gst_registered)) ? $request->gst_registered : 0);
		$organization_type 	= (isset($request->organization_type) && (!empty($request->organization_type)) ? $request->organization_type : 0);
		$vendor_id 			= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$name 				= (isset($request->name) && (!empty($request->name)) ? $request->name : "");
		$branch_id 			= (isset($request->branch_id) && (!empty($request->branch_id)) ? $request->branch_id : 0);
		$step 				= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
		$aadhar_no 			= (isset($request->aadhar_no) && (!empty($request->aadhar_no)) ? $request->aadhar_no : "");
		$vendorData 		= [];
		$cinVisibleFlag 	= (!empty($organization_type) && (in_array($organization_type,CIN_DISPLAY_ORG_TYPE)) ? true : false);
		if(!empty($vendor_id)) {
			$data 					= self::where('id',$vendor_id)->first();
			$final_step 			= (isset($data->step_no) && (!empty($data->step_no)) ? $data->step_no : 0);
			if(!empty($data)) {
				$company_data_id 		= (isset($data->company_id) && (!empty($data->company_id)) ? $data->company_id : 0);
				$company_id 			= (isset($request->company_id) && (!empty($request->company_id)) ? $request->company_id : $company_data_id);
				$request->merge(['company_id' => $company_id]);

				$request->request->add(['company_id' => $company_id]);
				$storage_path 	= 'vendor/' . $vendor_id;
				if($request->hasFile('aadhar_docs')) {
					$flag 				= true;
					$image				= $request->file('aadhar_docs');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('aadhar_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$vendor_id)->update(['aadhar_docs'=>$media_business_img->id]);
				}
				$branches 				= VendorBranches::StoreBranch($request,$branch_id,$vendor_id);
				$data->gst_registerd	= $gst_registerd;
				$data->organization_type= $organization_type;
				$data->name 			= $name;
				$data->aadhar_no 		= $aadhar_no;
				if($data->save()) {
					$vendor_id 			= $data->id;
					$update_user_id 	= UserIdByUserType($user_type);
					$update_user_name 	= UserNameByUserType($user_type);
					$updated_by 		= $update_user_id;
					$updated_by_type	= $user_type;
					if($step == 2 && $final_step != 6) {
						self::where('id',$vendor_id)->update(["step_no" => $step]);
						self::where('id',$vendor_id)->update(["updated_by" => $updated_by, "updated_by_type" => $updated_by_type]);
						SaveCompanyActionLog((new CompanyLog)->actionVendorGstDataStore,$vendor_id,"Vendor GST Detail Stored","vendor_master",$updated_by,$update_user_name,'',$updated_by_type);
					}
					self::where('id',$vendor_id)->update(["updated_by" => $updated_by, "updated_by_type" => $updated_by_type]);
					SaveCompanyActionLog((new CompanyLog)->actionVendorGstDataUpdate,$vendor_id,"Vendor GST Detail Updated","vendor_master",$updated_by,$update_user_name,'',$updated_by_type);
					$vendorData 					= self::select('pan_no','pan_docs','cin_no','cin_docs','aadhar_no','aadhar_docs','certificate_number','certificate_expiry','certificate_docs')->where('id',$vendor_id)->first();
					$vendorData['branch_id'] 		= $branches;
					$vendorData['vendor_id'] 		= $vendor_id;
					$vendorData['pan_docs']			= (isset($vendorData->pan_docs) && !empty($vendorData->pan_docs) ? MediaMaster::getMediaFromStorageById($vendorData->pan_docs) : []);
					$vendorData['pan_no']			= (isset($vendorData->pan_no) && !empty($vendorData->pan_no) ? $vendorData->pan_no : "");
					$vendorData['cin_no']			= (isset($vendorData->cin_no) && !empty($vendorData->cin_no) ? $vendorData->cin_no : "");
					$vendorData['cin_docs']			= (isset($vendorData->cin_docs) && !empty($vendorData->cin_docs) ? MediaMaster::getMediaFromStorageById($vendorData->cin_docs) : []);
					$vendorData['cinVisibleFlag']	= $cinVisibleFlag;
					$vendorData['aadhar_no']		= (isset($vendorData->aadhar_no) && !empty($vendorData->aadhar_no) ? $vendorData->aadhar_no : "");
					$vendorData['aadhar_docs']		= (isset($vendorData->aadhar_docs) && !empty($vendorData->aadhar_docs) ? MediaMaster::getMediaFromStorageById($vendorData->aadhar_docs) : []);
					$vendorData['certificate_number']			= (isset($vendorData->certificate_number) && !empty($vendorData->certificate_number) ? $vendorData->certificate_number : "");
					$vendorData['certificate_expiry']			= (isset($vendorData->certificate_expiry) && !empty($vendorData->certificate_expiry && $vendorData->certificate_expiry!='0000-00-00') ? $vendorData->certificate_expiry : "");
					$vendorData['certificate_docs']		= (isset($vendorData->certificate_docs) && !empty($vendorData->certificate_docs) ? MediaMaster::getMediaFromStorageById($vendorData->certificate_docs) : []);
				}
			}
		}
		return $vendorData;
	}

	/*
	Use 	: save vendor pan cin data
	Date 	: 28 March 2022
	Author 	: Hasmukhi
	*/
	public static function saveVendorPANCINData($request,$user_type="")
	{
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$vendorData 	= self::find($vendor_id);
		$regional_segment = ($vendorData) ? $vendorData->regional_segment : 0;
		$pan_no 		= (isset($request->pan_no) && (!empty($request->pan_no) && $regional_segment==1) ? $request->pan_no : 0);
		$cin_no 		= (isset($request->cin_no) && (!empty($request->cin_no) && $regional_segment==1) ? $request->cin_no : 0);
		$certificate_number = (isset($request->certificate_number) && (!empty($request->certificate_number) && $regional_segment==1) ? $request->certificate_number : "");
		$certificate_expiry = (isset($request->certificate_expiry) && (!empty($request->certificate_expiry) && $regional_segment==1) ? $request->certificate_expiry : "");
		$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
		$user 			= (isset($request->user) && (!empty($request->user)) ? $request->user : 0);
		$flag 			= false;
		$vendorData 	= [];
		if(!empty($vendor_id)) {
			$data 		= self::where('id',$vendor_id)->first();
			$final_step = (isset($data->step_no) && (!empty($data->step_no)) ? $data->step_no : 0);
			if(!empty($data)) {
				$vendor_pan_no 				= (isset($data->pan_no) && (!empty($data->pan_no)) ? $data->pan_no : "");
				$data->pan_no				= $pan_no;
				$data->cin_no 				= $cin_no;
				$data->certificate_number 	= $certificate_number;
				$data->certificate_expiry 	= $certificate_expiry;
				if($vendor_pan_no != $pan_no) {
					$flag = true;
				}
				if($data->save()) {
					$updated_by 		= ($user_type == COMPANY_USER_TYPE) ? $user->companyuserid : $vendor_id;
					$updated_by_type	= $user_type;
					$update_user_id 	= UserIdByUserType($updated_by_type);
					$update_user_name 	= UserNameByUserType($updated_by_type);
					if($step == 3 && $final_step != 6) {
						self::where('id',$vendor_id)->update(["step_no" => $step]);
						self::where('id',$vendor_id)->update(["updated_by" => $updated_by, "updated_by_type" => $updated_by_type]);
						SaveCompanyActionLog((new CompanyLog)->actionVendorPANCINDataStore,$vendor_id,"Vendor PAN CIN Detail","vendor_master",$updated_by,$update_user_name,'',$updated_by_type);
					}
					self::where('id',$vendor_id)->update(["updated_by" => $updated_by, "updated_by_type" => $updated_by_type]);
					SaveCompanyActionLog((new CompanyLog)->actionVendorPANCINDataUpdate,$vendor_id,"Vendor PAN CIN Detail","vendor_master",$updated_by,$update_user_name,'',$updated_by_type);
					if($regional_segment==1) {
						$storage_path 			= 'vendor/' . $vendor_id;
						if($request->hasFile('pan_docs')) {
							$flag 				= true;
							$company_id			= VendorMaster::where('id', $vendor_id)->value('company_id');
							$image				= $request->file('pan_docs');
							$mediaObj			= new MediaMaster();
							$media_array_data 	= array('filename' => $request->file('pan_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
							$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
							self::where('id',$vendor_id)->update(['pan_docs'=>$media_business_img->id]);
						}
						if($request->hasFile('cin_docs')) {
							$company_id			= VendorMaster::where('id', $vendor_id)->value('company_id');
							$image				= $request->file('cin_docs');
							$mediaObj			= new MediaMaster();
							$media_array_data 	= array('filename' => $request->file('cin_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
							$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
							self::where('id',$vendor_id)->update(['cin_docs'=>$media_business_img->id]);
						}
						if($request->hasFile('certificate_docs')) {
							$company_id			= VendorMaster::where('id', $vendor_id)->value('company_id');
							$image				= $request->file('certificate_docs');
							$mediaObj			= new MediaMaster();
							$media_array_data 	= array('filename' => $request->file('certificate_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
							$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
							self::where('id',$vendor_id)->update(['certificate_docs'=>$media_business_img->id]);
						}
					}
					$vendor_id 					= $data->id;
					$banks 						= VendorBanks::getBanksData($request);
					$vendorData['Banks']		= $banks;
					$vendorData['vendor_id']	= $vendor_id;
					if($flag) {
						self::where('id',$vendor_id)->update(['is_approved' => IS_NOT_APPROVE,'status' => IS_NOT_APPROVE]);
					}
				}
			}
			return $vendorData;
		}
	}

	/*
	Use 	: save vendor bank
	Date 	: 28 March 2022
	Author 	: Hasmukhi
	*/
	public static function saveVendorBankData($request,$user_type="")
	{
		$is_msme_act 	= (isset($request->is_msme_act) && (!empty($request->is_msme_act)) ? $request->is_msme_act : 0);
		$msme_type 		= (isset($request->msme_type) && (!empty($request->msme_type)) ? $request->msme_type : 0);
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
		$user 			= (isset($request->user) && (!empty($request->user)) ? $request->user : 0);
		$VendorBank 	= [];
		$vendorData 	= [];
		if(!empty($vendor_id))
		{
			$data 		= self::where('id',$vendor_id)->first();
			$final_step = (isset($data->step_no) && (!empty($data->step_no)) ? $data->step_no : 0);
			if(!empty($data))
			{
				$updated_by 		= ($user_type == COMPANY_USER_TYPE) ? $user->companyuserid : $vendor_id;
				$updated_by_type	= $user_type;
				$update_user_id 	= UserIdByUserType($updated_by_type);
				$update_user_name 	= UserNameByUserType($updated_by_type);
				$final_step 			= (isset($data->step_no) && (!empty($data->step_no)) ? $data->step_no : 0);
				if($step == 4 && $final_step != 6) {
					self::where('id',$vendor_id)->update(["step_no" => $step]);
					self::where('id',$vendor_id)->update(["updated_by" => $updated_by, "updated_by_type" => $updated_by_type]);
					SaveCompanyActionLog((new CompanyLog)->actionVendorBankDataStore,$vendor_id,"Vendor Bank Detail","vendor_master",$updated_by,$update_user_name,'',$updated_by_type);
				}
				self::where('id',$vendor_id)->update(["updated_by" => $updated_by, "updated_by_type" => $updated_by_type]);
				SaveCompanyActionLog((new CompanyLog)->actionVendorBankDataUpdate,$vendor_id,"Vendor Bank Detail","vendor_master",$updated_by,$update_user_name,'',$updated_by_type);
				$VendorBank 				= VendorBanks::StoreVendorBank($request->merge(['vendor_id' => $vendor_id, 'vendor_code' => $data->vendor_code]));
				$vendorData 				= self::select('is_msme_act','msme_type','msme_docs','msme_no')->where('id',$vendor_id)->first();
				$vendorData['msme_docs']	= (isset($vendorData->msme_docs) && !empty($vendorData->msme_docs) ? MediaMaster::getMediaFromStorageById($vendorData->msme_docs) : []);
				$vendorData['vendor_id']	= $vendor_id;
				$vendorData['Banks']		= VendorBanks::getBanksData($vendor_id);
			}
		}
		return $vendorData;
	}

	/*
	Use 	: save vendor msme data
	Date 	: 28 March 2022
	Author 	: Hasmukhi
	*/
	public static function saveVendorMSMEData($request,$user_type="")
	{
		$is_msme_act 	= (isset($request->is_msme_act) && (!empty($request->is_msme_act)) ? $request->is_msme_act : 0);
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$msme_type 		= (isset($request->msme_type) && (!empty($request->msme_type)) ? $request->msme_type : 0);
		$msme_no 		= (isset($request->msme_no) && (!empty($request->msme_no)) ? $request->msme_no : "");
		$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : "");
		$user 			= (isset($request->user) && (!empty($request->user)) ? $request->user : "");
		$vendorData 	= [];
		$contactData 	= [];
		$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
		$flag 			= false;
		if(!empty($vendor_id)){
			$data 		= self::where('id',$vendor_id)->first();
			$final_step = (isset($data->step_no) && (!empty($data->step_no)) ? $data->step_no : 0);
			if(!empty($data)) {
				$vendor_msme_act 	= (isset($data->is_msme_act) && (!empty($data->is_msme_act)) ? $data->is_msme_act : "");
				$data->is_msme_act 	= $is_msme_act;
				$data->msme_type 	= $msme_type;
				$data->msme_no 		= $msme_no;
				if((int)$vendor_msme_act != (int)$is_msme_act) {
					$flag = true;
				}
				if($data->save()) {
					$updated_by 		= ($user_type == COMPANY_USER_TYPE) ? $user->companyuserid : $vendor_id;
					$updated_by_type	= $user_type;
					$update_user_id 	= UserIdByUserType($user_type);
					$update_user_name 	= UserNameByUserType($user_type);
					if($step == 5 && $final_step != 6) {
						self::where('id',$vendor_id)->update(["step_no" => $step]);
						self::where('id',$vendor_id)->update(["updated_by" => $updated_by, "updated_by_type" => $updated_by_type]);
						SaveCompanyActionLog((new CompanyLog)->actionVendorMAMEDataStore,$vendor_id,"Vendor MSME Detail","vendor_master",$updated_by,$update_user_name,'',$updated_by_type);
					}
					self::where('id',$vendor_id)->update(["updated_by" => $updated_by, "updated_by_type" => $updated_by_type]);
					SaveCompanyActionLog((new CompanyLog)->actionVendorMAMEDataUpdate,$vendor_id,"Vendor MSME Detail","vendor_master",$updated_by,$update_user_name,'',$updated_by_type);
					$storage_path 			= 'vendor/' . $vendor_id;
					if($request->hasFile('msme_docs')) {
						$flag = true;
						$company_id			= VendorMaster::where('id', $vendor_id)->value('company_id');
						$image				= $request->file('msme_docs');
						$mediaObj			= new MediaMaster();
						$media_array_data 	= array('filename' => $request->file('msme_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
						$media_img			= $mediaObj->uploadImageToStorage($media_array_data);
						self::where('id',$vendor_id)->update(['msme_docs'=>$media_img->id]);
					}
					$contactData 			= VendorContactPerson::ContactDetail($vendor_id);
					$serviceData 			= VendorServices::ServiceList($vendor_id);
					$VendorData 			= self::getById($request,$vendor_id);
					$vendorData['past_supplier']= $VendorData->past_supplier;
					$vendorData['supplier_details']= $VendorData->supplier_details;
					$vendorData['vendor_id']= $vendor_id;
					$vendorData['Persons']	= $contactData;
					$vendorData['Services']	= $serviceData;
					if($flag) {
						self::where('id',$vendor_id)->update(['is_approved' => IS_NOT_APPROVE,'status' => IS_NOT_APPROVE]);
					}
				}
			}
		}
		return $vendorData;
	}

	/*
	Use 	: save vendor contact
	Date 	: 28 March 2022
	Author 	: Hasmukhi
	*/
	public static function saveVendorRegisterContactPerson($request,$user_type="")
	{
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$VendorBank 	= [];
		$past_supplier 	= (isset($request->past_supplier) && (!empty($request->past_supplier)) ? $request->past_supplier : 0);
		$supplier_details = (isset($request->supplier_details) && (!empty($request->supplier_details)) ? $request->supplier_details : 0);
		$step 			= (isset($request->step) && (!empty($request->step)) ? $request->step : 0);
		$user 			= (isset($request->user) && (!empty($request->user)) ? $request->user : "");
		if(!empty($vendor_id)) {
			$updated_by 		= ($user_type == COMPANY_USER_TYPE) ? $user->companyuserid : $vendor_id;
			$updated_by_type	= $user_type;
			$update_user_id 	= UserIdByUserType($user_type);
			$update_user_name 	= UserNameByUserType($user_type);
			$data 			= self::where('id',$vendor_id)->first();
			$final_step 	= (isset($data->step_no) && (!empty($data->step_no)) ? $data->step_no : 0);
			$company_id 	= (isset($data->company_id) && (!empty($data->company_id)) ? $data->company_id : "");
			$request->merge(['company_id' => $company_id]);
			if(!empty($data)) {
				$contactPerson 	= VendorContactPerson::StoreVendorContact($request);
				$services 		= VendorServices::StoreVendorServices($request);
				self::where('id',$vendor_id)->update(["past_supplier" => $past_supplier, "supplier_details" => $supplier_details, "updated_by" => $updated_by, "updated_by_type" => $updated_by_type]);
			}
			$VendorData 	= self::getById($request,$vendor_id);
			$vendor_name 	= (!empty($vendorData) && isset($VendorData->name)) ? $VendorData->name : "";
			if($step == 6 && $final_step != 6) {
				self::where('id',$vendor_id)->update(["step_no" => $step]);

				/*---------------- Send email to accounts ----------------------*/
				if(!empty(VENDOR_APPROVERS_EMAIL)){
					$emails = VENDOR_APPROVERS_EMAIL;
					$content 				= "<p>A new vendor <b>" . $vendor_name . "</b> is registered in BAMS. Kindly Please verify for approval. </p>";
					$from_address       	= env("MAIL_FROM_ADDRESS");
					$emailArray['subject'] 	= env('APP_NAME').": New Vendor Registered";
					$subject 				= env('APP_NAME').": New Vendor Registered";
					$emailArray['body'] 	= $content;
					$sendEmail 				= \Mail::send("company::emails.vendor_approval_notify",['data' => $emailArray], function($message) use ($from_address,$subject,$emails) {
										$message->from($from_address);
										$message->to($emails);
										$message->subject($subject);
					});
				}
				/*-------------------------------------------------------------*/
				SaveCompanyActionLog((new CompanyLog)->actionVendorMAMEDataStore,$vendor_id,"Vendor Contact Detail","vendor_master",$updated_by,$update_user_name,'',$updated_by_type);
				$VendorData->edit_data= 0;
			} else {
				$VendorData->edit_data= 1;
				self::where('id',$vendor_id)->update(["updated_by" => $updated_by, "updated_by_type" => $updated_by_type]);
				SaveCompanyActionLog((new CompanyLog)->actionVendorMAMEDataStore,$vendor_id,"Vendor Contact Detail","vendor_master",$updated_by,$update_user_name,'',$updated_by_type);
			}
		}
		$VendorData->anti_bribery_link 			= asset('storage/pdf/AntiBriberyPolicy.pdf');
		$VendorData->anti_money_laundering_link = asset('storage/pdf/AntiMoneyLaunderingPolicy.pdf');
		$VendorData->confirmation_html 			= 'I/we confirm that the above <a href="https://staging-bams.nepra.co.in">information</a> is true and best to my/our knowledge and belief and I/we undertake to inform NEPRA in advance about any subsequent change in the information provided above.';

		return $VendorData;
	}

	/*
	Use 	: Response with token
	Author 	: Rishabh
	Date 	: 28 May 2020
	*/
	public static function respondWithToken($request="",$token="")
	{
		$user 				= auth(VENDOR_GUARD_API)->user()->with('banks', 'persons')->where('id', Auth::guard(VENDOR_GUARD_API)->user()->id)->first();
		$vendor_dashboard 	= VendorMaster::vendorDashboard($request,Auth::guard(VENDOR_GUARD_API)->user()->can_invoice_generate);
		$vendor_maintanence 	= VendorMaster::vendorMaintanence($request,Auth::guard(VENDOR_GUARD_API)->user()->can_invoice_generate);
		$version 			= [];
		$deviceType 		= $request->header('x-device-type') == iOS_TYPE ? iOS_TYPE : ANDROID_TYPE;
		if ($deviceType == ANDROID_TYPE) {
			$version= ANDROID_APP_VERSION;
		} else {
			$version= IOS_APP_VERSION;
		}
		$user_type 			= VENDOR_TYPE;
		$user_id 			= Auth::guard(VENDOR_GUARD_API)->user()->id;
		$msme_type_name		= CompanyParameter::where('para_id',$user->msme_type)->value('para_value');
		$org_type_name		= OrganizationTypeMaster::where('id',$user->organization_type)->value('organization_type');
		$Branch 			= VendorBranches::select('vendor_branches.*',
													DB::raw("state_master.state_name as state_name"),
													DB::raw("state_master.gst_state_code_id as gst_state_code"),
													DB::raw("city_master.city as city_name"),
													DB::raw("country_master.country_name  as country_name"))
											->leftJoin("country_master", "vendor_branches.country", "=", "country_master.country_id")
											->leftJoin("state_master", "vendor_branches.state", "=", "state_master.state_id")
											->leftJoin("city_master", "vendor_branches.city", "=", "city_master.city_id")
											->where('vendor_id',Auth::guard(VENDOR_GUARD_API)->user()->id)->where('is_head_qtr',1)
											->where('is_active',1)->first();
		if (!empty($user))
		{
			$payment_terms_name			= CompanyParameter::where('para_id',$user->payment_terms)->value('para_value');
			$user->payment_terms_name 	= (isset($payment_terms_name) && (!empty($payment_terms_name)) ? $payment_terms_name :"");
			$state 						= (isset($Branch->state) && (!empty($Branch->state)) ? $Branch->state :"");
			$com_state_code				= StateMaster::where('state_id',$state)->value('gst_state_code_id');
			$user->country_name 		= (isset($Branch->country_name) && (!empty($Branch->country_name)) ? $Branch->country_name :"");
			$user->state_name 			= (isset($Branch->state_name) && (!empty($Branch->state_name)) ? $Branch->state_name :"");
			$user->city_name 			= (isset($Branch->city_name) && (!empty($Branch->city_name)) ? $Branch->city_name :"");
			$user->gst_no 				= (isset($Branch->gst_no) && (!empty($Branch->gst_no)) ? $Branch->gst_no :"");
			$user->gst_docs				= (!empty($Branch->gst_docs) ? MediaMaster::getMediaFromStorageById($Branch->gst_docs) : []);
			$user->pan_docs				= (!empty($user->pan_docs) ? MediaMaster::getMediaFromStorageById($user->pan_docs) : []);
			$user->aadhar_docs			= (isset($user->aadhar_docs) && !empty($user->aadhar_docs) ? MediaMaster::getMediaFromStorageById($user->aadhar_docs) : []);
			$user->msme_docs			= (!empty($user->msme_docs) ? MediaMaster::getMediaFromStorageById($user->msme_docs) : []);
			$user->cin_docs				= (!empty($user->cin_docs) ? MediaMaster::getMediaFromStorageById($user->cin_docs) : []);
			$user->certificate_docs		= (!empty($user->certificate_docs) ? MediaMaster::getMediaFromStorageById($user->certificate_docs) : []);
			$user->msme_type_name		= (!empty($msme_type_name)) ? $msme_type_name : "";
			$user->org_type_name		= (!empty($org_type_name)) ? $org_type_name : "";
			$user->address				= (!empty($Branch->address)) ? $Branch->address : "";
			$user->is_vat				= (isset($user->company_id) && (!empty($user->company_id)) ? Company::where('id',$user->company_id)->value('is_vat') :"");
			$user->CGST 				= CGST;
			$user->SGST 				= SGST;
			$user->IGST 				= IGST;
			$user->VAT 					= VAT;
			$user->vendor_dashboard		= $vendor_dashboard;
			$user->vendor_maintanence	= $vendor_maintanence;
			$user->version				= $version;
			$request->merge(['user_type' => $user_type, "user_id" => $user_id]);
			$notification_count 		= PushNotification::notificationReadUnreadCount($request);
			$user->notification_count	= $notification_count;
			$user->vendor_services 		= VendorServices::ServiceList($user_id);
			$user->show_discount 		= DISCOUNT_FLAG;
			foreach($user->banks as $key=>$value) {
				$bank_docs 								= (isset($value->bank_docs) && (!empty($value->bank_docs)) ? $value->bank_docs : []);
				$account_type 							= (isset($b_value->account_type) && (!empty($b_value->account_type)) ? $b_value->account_type : "");
				$user->banks[$key]['bank_docs'] 		= (!empty($bank_docs) ? MediaMaster::getMediaFromStorageById($bank_docs) : []);
				$user->banks[$key]['account_type_name'] = (!empty($account_type) ? CompanyParameter::where('para_id',$account_type)->value('para_value') : "");
			}
			$user->disclosure_data 		= VendorDisclosureOfRelPartyMaster::GetDisclosureDataByVendorID($user_id);
			$PolicyArray = array(
				array(	"name" 	=> ANTI_BRIBERY_POLICY_TITLE,
						"url" 	=> asset(ANTI_BRIBERY_POLICY)),
				array(	"name" 	=> ANTI_MONEY_LAUNDERING_POLICY_TITLE,
						"url" 	=> asset(ANTI_MONEY_LAUNDERING_POLICY)));
			$user->terms_and_condition 	= $PolicyArray;
		}
		return ['access_token'=>$token,'token_type' =>'bearer','user' => $user,'expires_in'=>auth(VENDOR_GUARD_API)->factory()->getTTL() * 60];
	}

	/*
	Use 	: Login user
	Date 	: 31 March 2022
	Author 	: Kanaiya
	*/
	public static function logmanager($request)
	{
		$hashtoken 			= $request->header('remark');
		$loginuser 			= auth(VENDOR_GUARD_API)->user();
		$loginuserId 		= auth(VENDOR_GUARD_API)->user()->id;
		$login_user_type 	= VENDOR_TYPE;
		$remark				= $request->header('remark');
		$devicetype 		= $request->header('x-device-type');
		$appversion 		= $request->header('x-app-version');
		$devicetoken 		= $request->header('x-device-token');
		$deviceinfo 		= $request->header('x-device-info');
		$access_token		= (isset($request->access_token) && !empty($request->access_token)) ? $request->access_token : '';
		$localization 		= $request->header('X-localization');
		$data 				= BamsLoginDetails::bamsWritelog($hashtoken, $loginuserId,$login_user_type,$remark,$devicetype,$appversion,$access_token,$devicetoken,$deviceinfo);
		return $data;
	}

	/*
	Use 	: Send Otp customer Login api
	Author 	: Hasmukhi
	Date 	: 01 April 2020
	 */
	public static function sendOTP($request)
	{
		$mobile 		= (isset($request->mobile) && (!empty($request->mobile)) ? $request->mobile : "");
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : "");
		$vendor 		= self::where('mobile', $mobile)->first();
		$randomid 		= GenerateRandormNumber(100000,999999);
		$date 			= \Carbon\Carbon::now();
		$smsactionid 	= (new SendSMSAction)->actionSendOTP;
		$sms_text 		= trans('message.SMS_OTP_SENT',['OTP_CODE'=>$randomid]);
		$date->addMinutes(ADD_MINUTES);
		$is_verified 	= 0;
		$vendor_info 	= array();
		if(!empty($vendor)) {
			$expire_time 			= $date->addMinutes(ADD_MINUTES);
			$vendor->otp_code 		= $randomid;
			$date 					= CURRENTDATETIME();
			$vendor->otp_expired_time 	= $expire_time;
			if ($vendor->save()) {
				$vendor_id 				= $vendor->id;
				SendSMS::sendMessageOTP($vendor_id, $smsactionid,  $mobile, VENDOR_TYPE, SMS_TEMPLATE_VERIFICATION_OTP_V2,$randomid, NULL, $sms_text);
				return sendResponse($vendor, trans('message.OTP_SENT'));
			}
		}
		return sendError(trans('message.ENTER_VALID_NUMBER'),"",ERROR_STATUS);
	}

	/*
	Use 	: verify otp customer login api
	Author 	: Hasmukhi
	Date 	: 01 April 2020
	*/
	
	public static function verifyOTP($request)
	{
		$date 			= date("Y-m-d H:i:s");
		$device_type	= $request->header('x-device-type');
		$mobile			= (isset($request->mobile) && (!empty($request->mobile)) ? $request->mobile : 0);
		$otp			= (isset($request->otp_code) && (!empty($request->otp_code)) ? $request->otp_code : 0);
		$web			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		if(!empty($mobile)){
			$vendor 		= VendorMaster::where('mobile',$mobile)->first();
		}else{
			$vendor 		= VendorMaster::where("otp_code",$otp)->first();
		}
		
		if(!empty($vendor)){
			if ((!empty($vendor->otp_expired_time)) && strtotime($date) > strtotime($vendor->otp_expired_time)) {
				return sendError(trans('message.OTP_EXPIRED'),"",ERROR_STATUS);
			} else if (MASTER_OTP != $otp && $otp != $vendor->otp_code) {
				return sendError(trans('message.INCORRECT_OTP'),"",ERROR_STATUS);
			} elseif ($otp == MASTER_OTP || $vendor->otp_code == $otp) {
				$user 		= $vendor;
				if(isset($web) && $web == 1){
					if (isset($user) && !empty($user)) {
						if (Auth::guard(VENDOR_GUARD_WEB)->loginUsingId($user->id)) {
							if ($user->status != 1 || $user->is_approved != 1) {
								Auth::guard(VENDOR_GUARD_WEB)->logout();
								return array('code' => 401,'msg'=> 'User is not approved or active.');
							}
							$request->session()->regenerate();
							session()->put('MENU', self::menuList());
							return array('code' => 200,'msg'=> trans('message.USER_LOGIN_SUCCESSFULL'),'url'=>route('vendor.dashboard'));
						}
					}
				} else {
					if (isset($user) && !empty($user)) {
						if($user->status != 1 || $user->is_approved != 1) {
							return array('code' => 401,'msg'=> 'User is not approved or active.');
						} else {
							$token 						= Auth::guard(VENDOR_GUARD_API)->login($user);
							$vendor 					= Auth::guard(VENDOR_GUARD_API)->user();
							$vendor->last_login_at 		= $date;
							$vendor->otp_code 			= NULL;
							$vendor->otp_expired_time 	= NULL;
							$vendor->is_verify 			= "1";
							if($vendor->save()) {
								$request->merge(['access_token'=>$token,'type'=>'Vendor']);
								VendorMaster::logmanager($request);
								$vendor_dashboard 			= VendorMaster::vendorDashboard($request);
								$user_data 					= VendorMaster::respondWithToken($request,$token);
								$user_data["access_token"] 	= $token;
								return sendResponse($user_data, trans('message.USER_LOGIN_SUCCESS'));
							}
						}
					}
				}
			}
		}else{
			return sendError(trans('message.RECORD_NOT_FOUND',array('name' =>'Mobile No.')),"",ERROR_STATUS);
		}
	}
	/*
	Use 	: Vendor Dashboard
	Author 	: Hasmukhi
	Date 	: 05 April 2020
	*/
	public static function vendorDashboard($request,$GenerateInvoice=0)
	{
		$VendorDashboardData = [];
		$VendorDashboardData = array(	"poDisplay" 		=> VENDOR_PO_LIST,
										"invoiceList"		=> VENDOR_INVOICE_LIST,
										"paymentList" 		=> VENDOR_PAYMENT_LIST,
										"itemList" 			=> VENDOR_ITEM_LIST,
										"requisitionList" 	=> VENDOR_REQUISITION_LIST,
										"quotationList" 	=> VENDOR_QUOTATION_LIST,
										"branchList"		=> VENDOR_BRANCH_LIST,
										"invoiceAdd"		=> VENDOR_INVOICE_ADD,
										"ledgerList"		=> LEDGER_REPORT_LIST,
										"bankList"			=> VENDOR_BANK_LIST,
										"GenerateInvoice"	=> ($GenerateInvoice == 1) ? true : false,
										"branch_active_inactive" => VENDOR_BRANCH_ACTIVE_INACTIVE
									);
		return $VendorDashboardData;
	}

	/*
	Use 	: Vendor Maintanence
	Author 	: Arun
	Date 	: 20 October 2022
	*/
	public static function vendorMaintanence($request,$GenerateInvoice=0)
	{
		$data = [];
		$maintanence_array = VENDOR_MAINTANENCE_ARRAY;

		$data["poDisplay"] 		= ($maintanence_array['poDisplay'] == 1) ? true : false;
		$data["invoiceList"] 	= ($maintanence_array['invoiceList'] == 1) ? true : false;
		$data["paymentList"] 	= ($maintanence_array['paymentList'] == 1) ? true : false;
		$data["itemList"] 		= ($maintanence_array['itemList'] == 1) ? true : false;
		$data["requisitionList"] = ($maintanence_array['requisitionList'] == 1) ? true : false;
		$data["quotationList"] 	= ($maintanence_array['quotationList'] == 1) ? true : false;
		$data["branchList"] 	= ($maintanence_array['branchList'] == 1) ? true : false;
		$data["invoiceAdd"] 	= ($maintanence_array['invoiceAdd'] == 1) ? true : false;
		$data["ledgerList"] 	= ($maintanence_array['ledgerList'] == 1) ? true : false;
		$data["bankList"] 		= ($maintanence_array['bankList'] == 1) ? true : false;
		$data["GenerateInvoice"] = ($maintanence_array['GenerateInvoice'] == $GenerateInvoice) ? true : false;
	
		return $data;
	}

	/*
	Use 	: Send link to user
	Author 	: Hasmukhi
	Date 	: 12 April 2022
	*/
	public static function sendReferenceNoToVendor($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$user_id_data 			= UserIdByUserType($user_type);
		$user_name_data			= UserNameByUserType($user_type);
		$vendor_name 	= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : "");
		$mobile 		= (isset($request->mobile) && (!empty($request->mobile)) ? $request->mobile : "");
		$email 			= (isset($request->email) && (!empty($request->email)) ? $request->email : "");
		$payment_terms 	= (isset($request->payment_terms) && (!empty($request->payment_terms)) ? $request->payment_terms : "");
		$company_id 	= 0;
		$reference_id 	= ReferenceVerificationMaster::generateReferenceNo($request,$user_id,$user_type);
		$reference_data = ReferenceVerificationMaster::getReferenceNo($request,$reference_id);
		$reference_no 	= (isset($reference_data->reference_no) && (!empty($reference_data->reference_no)) ? $reference_data->reference_no : "");
		$code_data 		= MasterCodes::getMasterCode(MASTER_CODES_VENDOR);
		$vendor_code 	= $code_data->prefix . LeadingZero($code_data->code_value + 1);
		$smsactionid 	= (new SendSMSAction)->actionSMSGenerateReferenceNo;
		$redirectLink 	= DOWNLOAD_APP_URL;
		$sms_text 		= trans('message.VENDOR_REGISTER',['link'=>$redirectLink,'REF_NO'=>$reference_no]);
		if($user_type == COMPANY_USER_TYPE) {
			$company_id = CompanyUser::where('companyuserid',$user_id)->value('company_id');
		}
		$emailArray['to'] 				= $email;
		$emailArray['vendor_name'] 		= $vendor_name;
		$emailArray['reference_no'] 	= $reference_no;
		$emailArray['mobile'] 			= $mobile;
		$content 						= "<h1> Hi,Please Register in BAMS With Your Reference No : " . $reference_no."</h1>";
		$emailArray['body'] 			= $content;
		MasterCodes::updateMasterCode(MASTER_CODES_VENDOR, $code_data->code_value + 1);
		SendSMS::sendMessage(0, $smsactionid,  $mobile, $user_type,VENDOR_REGISTER, NULL, $reference_no, $sms_text);
		
		if(!empty($email)){
			Mail::send("company::emails.generate_reference_no", ['data' => $emailArray], function ($message) use($email,$reference_no) {
			  $message->to($email)
			  	->bcc('raj.brahmbhatt@nrmpl.com')
				->subject("Bams | Vendor Registration")
				/*->setBody('<h1>Hi,Please Register in BAMS With Your Reference No :'.$reference_no.'</h1>', 'text/html')*/; // for HTML rich messages
			});
			SaveCompanyActionLog((new CompanyLog)->actionVendorSendReference,$reference_id,"Send Reference to Vendor","vendor_master",$user_id_data,$user_name_data);
		}
		return $reference_id;
	}

	/*
	Use 	: Autocomplate Vendor
	Date 	: 12 May 2022
	Author 	: Hasmukhi
	*/
	public static function autoComplateVendor($request)
	{
		$result = [];
		$terms 	= (isset($request->terms) && (!empty($request->terms)) ) ?  $request->terms : "";
		$edit 	= (isset($request->edit) && (!empty($request->edit)) ) ?  $request->edit : "";
		if(!empty($edit)) {
			$data 	= self::select('id','name','vendor_code','regional_segment');
		} else {
			$data 	= self::select('id','name','vendor_code','regional_segment')->where('status',1)->where('is_approved',1);
		}
		if(!empty($terms)) {
			$data->where("name","like","%".trim($terms)."%");
		}
		$result = $data->get();
		return $result;
	}

	
	/*
	Use 	: Change Status
	Date 	: 27 May 2022
	Author 	: Hasmukhi
	*/
	public static function ChangeStatus($request,$vendor_id) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		$VendorData 	= self::find($vendor_id);
		$change_by 		= UserNameByUserType($user_type);
		if (!empty($VendorData)) {
			if ($VendorData->status == 0) {
				/**Changed By Jaimin @since 19-11-2024 */
				$bank_ac_no			=	VendorBanks::where("vendor_id",$vendor_id)->value("branch_account_no");
				if(!empty($bank_ac_no)){
					$bank_ac_no_count		=	VendorBanks::where("branch_account_no",$bank_ac_no)
														->where("vendor_id","!=",$vendor_id)
														->leftJoin("vendor_master","vendor_banks.vendor_id","=","vendor_master.id")
														->where("vendor_master.status",0)
														->count();
					if($bank_ac_no_count == 0){
						$VendorData->status = 1;
						$VendorData->save();
						SaveCompanyActionLog((new CompanyLog)->actionVendorChangeStatus,$vendor_id,"Vendor Activated","vendor_master",$user_id_data,$user_name_data);
						return $VendorData->status;
					}else{
						return ;
					}
				}
				/**Changed By Jaimin @since 19-11-2024 */
			} else {
				$VendorData->status = 0;
				$VendorData->save();
				SaveCompanyActionLog((new CompanyLog)->actionVendorChangeStatus,$vendor_id,"Vendor In-Activated","vendor_master",$user_id_data,$user_name_data);
				return $VendorData->status;
			}
		}
	}

	/*
	Use 	: Change Status
	Date 	: 27 May 2022
	Author 	: Hasmukhi
	*/
	public static function generateInvoiceStatus($request,$vendor_id) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		$VendorData 	= self::find($vendor_id);
		$change_by 		= UserNameByUserType($user_type);
		if (!empty($VendorData)) {
			if ($VendorData->can_invoice_generate == 0) {
				$VendorData->can_invoice_generate = 1;
				$VendorData->save();
				//SaveCompanyActionLog((new CompanyLog)->actionVendorGenerateInvoice,$vendor_id,"Vendor Can Generate Invoice","vendor_master",$user_id_data,$user_name_data);
				return $VendorData->can_invoice_generate;
			} else {
				$VendorData->can_invoice_generate = 0;
				$VendorData->save();
				//SaveCompanyActionLog((new CompanyLog)->actionVendorGenerateInvoice,$vendor_id,"Vendor Can Generate Invoice","vendor_master",$user_id_data,$user_name_data);
				return $VendorData->can_invoice_generate;
			}
		}
	}

	/*
	Use 	: get vendor 
	Date 	: 07 June 2022
	Author 	: Hasmukhi
	*/
	public static function getVendorName($vendor_id) {
		$vendor_name = self::where('id',$vendor_id);
		return $vendor_name;
	}

	/*
	Use 	: menu for vendor
	Date 	: 23 August 2022
	Author 	: Arun
	*/
	public static function menuList(){
		$VendorMenuData = [
			[
				"trngroupid"=> 2,
				"title"		=> "vendor",
				"route"		=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid"	=> 1,
						"title" 		=> "vendor_po_list",
						"route" 		=> route('vendor.po.index'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
					[
						"trngroupid" 	=> 2,
						"title" 		=> "vendor_branch_list",
						"route" 		=> route('vendor.branch.index'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
					
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 4,
				"title" 	=> "Requisition",
				"route" 	=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid"	=> 1,
						"title" 		=> "Manage Requisition",
						"route" 		=> route('vendor.requisition'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 5,
				"title" 	=> "Quotation",
				"route" 	=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [
					[
						"trngroupid"	=> 1,
						"title" 		=> "Manage Quotation",
						"route" 		=> route('vendor.users.quotation.index'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					],
				],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
			[
				"trngroupid"=> 6,
				"title"		=> "Vendor Invoice",
				"route"		=> "javascript=>void(0);",
				"icon" 		=> "home",
				"children" 	=> [[
						"trngroupid"	=> 3,
						"title" 		=> "vendor_invoice_list",
						"route" 		=> route('vendor.po.invoice-list'),
						"icon" 			=> "PackageIcon",
						"children" 		=> [],
						"haschild" 		=> 0,
						"class" 		=> "",
						"ddclass" 		=> "",
						"extralink" 	=> false
					]],
				"ddclass" 	=> "",
				"extralink" => false,
				"haschild" 	=> 0,
				"class" 	=> ""
			],
		];

		return $VendorMenuData;
	}



	/*
	Use 	: menu for vendor
	Date 	: 23 August 2022
	Author 	: Arun
	*/
	public static function VendorAutoComplete($request){
		$keyword = (isset($request->keyword) && !empty($request->keyword)) ?  $request->keyword : "";
		$data = self::with(["vendorBrancheData" => function($q){
			$q->select("vendor_id","gst_no","id","mobile")->where("is_approved",1)->where("is_active",1)->where("gst_no","<>","");
		}])
		->select("id","name","vendor_code","mobile")
		->where("status",1)
		->where("is_approved",1);
		if(!empty($keyword)){
			$data->where("name","like","%$keyword%");
		}
		$result = $data->get()->toArray();
		return $result;
	}

	/*
	Use 	: Import Vendor
	Date 	: 19 Sep 2022
	Author 	: Arun
	*/
	public static function importVendor($data){

		$id 	                        = (isset($data->id) && (!empty($data->id))?$data->id:0);
		$vendor                       	= new self;
		$vendor->reference_no 			= (isset($data[0]) ? $data[0] : "");
		$vendor->name 			        = (isset($data[1]) ? $data[1] : "");
		$vendor->company_id 			= 1;
		$code_data 						= MasterCodes::getMasterCode('VENDOR');
		$vendor_code					= $code_data->prefix . LeadingZero($code_data->code_value + 1);
		$vendor->vendor_code 			= (isset($vendor_code) && !empty($vendor_code)) ? $vendor_code : "";
		MasterCodes::updateMasterCode('VENDOR', $code_data->code_value + 1);

		$organization_type_name 	    = (isset($data[2]) ? trim($data[2]): 0);
		$organization_id =  OrganizationTypeMaster::where('organization_type',$organization_type_name)->value('id');
		$vendor->organization_type 	    = $organization_id;

		$vendor->mobile 	            = (isset($data[3]) ? trim($data[3]): 0);
		$vendor->email 	            	= (isset($data[4]) ? trim($data[4]) : "");
		$vendor->username 				= (isset($data[15])  ? trim($data[15]) : "");
		$vendor->password 				= (isset($data[15])  ? hash::make($data[15]) : "");
		$payment_terms_name 	        = (isset($data[5]) ? trim($data[5]): "");
		$payment_terms_id	        	= CompanyParameter::where('para_value',$payment_terms_name)->value('para_id');
		$vendor->payment_terms          = $payment_terms_id;

		$vendor->ons_code 	            = (isset($data[6]) ? trim($data[6]): "");
		$vendor->nearest_landmark 	    = (isset($data[9]) ? trim($data[9]) : "");
		$vendor->msme_no 	           	= (isset($data[17]) ? trim($data[17]) : "");
		$vendor->country 	            = (isset($data[10]) ? trim($data[10]) : "");

		$state_name 	        		= (isset($data[11]) ? trim($data[11]) : 0);
		$state_id	           	    	= StateMaster::where('state_name',$state_name)->value('state_id');
		$vendor->state 					= $state_id;


		$city_name	           			= (isset($data[12])  ? trim($data[12]) : 0);
		$city_id	           			= CityMaster::where('city',$city_name)->value('city_id');
		$vendor->city 					= $city_id;

		$vendor->zipcode 	           	= (isset($data[13])  ? trim($data[13]) : "");
		$vendor->gst_no 	           	= (isset($data[14])  ? trim($data[14]) : "");
		$vendor->pan_no 	           	= (isset($data[15])  ? trim($data[15]) : "");
		$vendor->cin_no 	           	= (isset($data[16])  ? trim($data[16]) : "");
		$vendor->step_no 	           	= 6;
		$vendor->created_by 			= 23;
		$vendor->created_by_type 		= 1;
		$vendor->created_at 			= date("Y-m-d H:i:s");
		if($vendor->save()) {
			$id = $vendor->id;

			if(!empty($id) && $id > 0){
				$vendorbank        =  new VendorBanks;
				$vendor_id         =  $id;
				$name_of_bank      =  (isset($data[18]) ? trim($data[18]):0);
				$bank_branch       =  (isset($data[19]) ? trim($data[19]):"");
				$branch_address    =  (isset($data[20]) ? trim($data[20]):"");
				$account_type      =  (isset($data[21]) ? trim($data[21]):"");
				$branch_account_no =  (isset($data[22]) ? trim($data[22]):NULL);
				$ifsc_code         =  (isset($data[23]) ? trim($data[23]):0);

				$vendorbank->vendor_id         		= $id;
				if(!empty($ifsc_code)){
					// $bankdata = self::getBankDetails($ifsc_code);
					// $vendorbank->name_of_bank      	= $bankdata->BANK;
					// $vendorbank->bank_branch       	= $bankdata->BRANCH;
					// $vendorbank->branch_address     = $bankdata->ADDRESS;
				} else {
					// $vendorbank->name_of_bank      	= $name_of_bank;
					// $vendorbank->bank_branch       	= $bank_branch;
					// $vendorbank->branch_address     = $branch_address;
				}

				$vendorbank->account_type       = 2001;
				$vendorbank->branch_account_no  = $branch_account_no;
				$vendorbank->ifsc_code      	= $ifsc_code;
				$vendorbank->save();

				$ho_name      	   =  (isset($data[7]) ? trim($data[7]):"");
				$address      	   =  (isset($data[8]) ? trim($data[8]):"");
				$company_id        =  1;
				$is_head_qtr       =  1;

				$vendorbranch            	= new VendorBranches;
				$vendorbranch->vendor_id 	= $id;
				$vendorbranch->ho_name   	= $ho_name;
				$vendorbranch->address   	= $address;
				$vendorbranch->city 		= $city_id;
				$vendorbranch->city_name 	= $city_name;
				$vendorbranch->state 		= $state_id;
				$vendorbranch->state_name 	= $state_name;
				$vendorbranch->country 		= 1;
				$vendorbranch->country_name = $vendor->country;
				$vendorbranch->company_id   = $company_id;
				$vendorbranch->is_head_qtr  = $is_head_qtr;
				$vendorbranch->save();
			}
			return $vendor;
		} else{
			return false;
		}
	}

	/*
	Use 	: Update Vendor Detail
	Date 	: 16 Nov 2022
	Author 	: Arun
	*/
	public static function updateVendorDetail($request)
	{
		try {
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$payment_terms 	= (isset($request->payment_terms) && (!empty($request->payment_terms)) ? $request->payment_terms : 0);
			$ons_category 	= (isset($request->ons_category) && (!empty($request->ons_category)) ? $request->ons_category : 0);
			$expense_type 	= (isset($request->expense_type) && (!empty($request->expense_type)) ? $request->expense_type : 0);
			$msme_type 	= (isset($request->msme_type) && (!empty($request->msme_type)) ? $request->msme_type : 0);

			if(!empty($vendor_id)){
				$vendor 				= self::where('id',$vendor_id)->first();
				$vendor->payment_terms 	= $payment_terms;
				$vendor->ons_category 	= $ons_category;
				$vendor->expense_type 	= $expense_type;
				$vendor->msme_type 		= $msme_type;

				if($vendor->save()){
					return $vendor;
				} else {
					return NULL;
				}
			}
			return NULL;
		} catch (\Exception $e) {
			return $e;
		}
	}

	###################### APPLICATION CONSTANT ######################
	public static function getBankDetails($IFSC_CODE="")
	{
		$URL = 'https://ifsc.razorpay.com/[IFSC_CODE]';
		$APIURL 		= str_replace("[IFSC_CODE]",$IFSC_CODE,$URL);
		$conn 			= curl_init($APIURL);
	    curl_setopt( $conn, CURLOPT_CONNECTTIMEOUT, 300 );
	    curl_setopt( $conn, CURLOPT_SSL_VERIFYPEER, false );
	    curl_setopt( $conn, CURLOPT_SSL_VERIFYHOST, 2 );
	    curl_setopt( $conn, CURLOPT_RETURNTRANSFER, true );
	    curl_setopt( $conn, CURLOPT_POST,false);
	    $output 		= curl_exec($conn);
	    $Response   	= json_decode($output);
	    return $Response;
	}
}
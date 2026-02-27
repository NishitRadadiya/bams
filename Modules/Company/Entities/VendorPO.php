<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\VendorPODocument;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\QuotationItemDetail;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\PoGrnMaster;
use Modules\Company\Entities\CompanyGroupRightsTransaction;
use Modules\Company\Entities\VendorDispatch;
use Modules\Company\Entities\PoItemAmend;
use App\Models\MediaMaster;
use App\Models\MasterCodes;
use Carbon\Carbon;
use App\Facades\LiveServices;
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\CompanyLog;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Company\Entities\UserActivityMatrixMaster;
use Modules\Company\Entities\VendorServices;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use App\Models\SendSMSAction;
use App\Models\Department;
use App\Classes\SendSMS;
use App\Models\VendorPOQueryGenerateMaster;
use DataTables;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use Mail;
use PDF;
class VendorPO extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'vendor_po';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= true;
	protected $casts = [
	    'shipping_address' 		=> 'string',
	    'vendor_branch_address' => 'string',
	    'branch_address' 		=> 'string',
	];
	/*
	use 	: Vendor PO Create
	Author 	: KANAIYALAL CHENVA
	date	: 16-02-2022
	*/
	public static function po_create($request,$vendor_id=0,$po_id=0)
	{
		DB::beginTransaction();
		try {
			$VendorPO 			= new self;
			$rcm_applicable 	= 0;
			$company_project_id = 0;
			if(!empty($po_id)) {
				$VendorPO 			= self::find($po_id);
				$rcm_applicable 	= $VendorPO->rcm_applicable;
				$company_project_id = $VendorPO->company_project_id;
			}
			$branch_id 			= (isset($request->branch_id) && (!empty($request->branch_id)) ? $request->branch_id : 0);
			$shipping_address_id 		= (isset($request->shipping_address_id) && (!empty($request->shipping_address_id)) ? $request->shipping_address_id : 0);
			$quotation_id 			= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : 0);
			$requisition_id 		= ((!empty($quotation_id)) ? QuotationMaster::where('id',$quotation_id)->value('requisition_id') : 0);
			$vendor_branch_id		= (isset($request->vendor_branch_id) && (!empty($request->vendor_branch_id)) ? $request->vendor_branch_id : 0);
			$branch_type 			= (isset($request->branch_type) && (!empty($request->branch_type)) ? $request->branch_type : 0);
			$user_type 			= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
			$discount_amount		= (isset($request->discount_amount) && (!empty($request->discount_amount)) ? $request->discount_amount : 0);
			$cost_type			= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
			$business_segment	= (isset($request->business_segment) && (!empty($request->business_segment)) ? $request->business_segment : 0);
			$currency			= (isset($request->currency) && (!empty($request->currency)) ? $request->currency : DEFAULT_CURRENCY);
			$adv_type			= (isset($request->adv_type) && (!empty($request->adv_type)) ? $request->adv_type : 0);
			$adv_amt			= (isset($request->adv_amt) && (!empty($request->adv_amt)) ? $request->adv_amt : 0);
			$user_id			= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
			$is_open_po			= (isset($request->is_open_po) && (!empty($request->is_open_po)) ? $request->is_open_po : 0);
			$labour_contractor		= (isset($request->labour_contractor) && (!empty($request->labour_contractor)) ? $request->labour_contractor : 0);
			$po_expiry 			= (isset($request->po_expiry) && (!empty($request->po_expiry)) ? $request->po_expiry : "");
			$po_email 			= (isset($request->po_email) && (!empty($request->po_email)) ? $request->po_email : "");
			if(is_array($po_email)) {
				$po_email 		= implode(",", $po_email);
			}
			$internal_users 	= (isset($request->internal_users) && (!empty($request->internal_users)) ? $request->internal_users : "");
			if(is_array($internal_users)) {
				$internal_users = implode(",", $internal_users);
			}
			$item_duplication_remark = (isset($request->item_duplication_remark) && (!empty($request->item_duplication_remark)) ? $request->item_duplication_remark : "");
			$terms_condition		= (isset($request->terms_condition) && (!empty($request->terms_condition)) ? $request->terms_condition : NULL);
			$rcm_applicable			= (isset($request->rcm_applicable)) ? $request->rcm_applicable : 0;
			$user_id_data 			= UserIdByUserType($user_type);
			$user_name_data			= UserNameByUserType($user_type);
			$company_id				= (isset($request->user()->company_id) && (!empty($request->user()->company_id)) ? $request->user()->company_id : 0);
			$company_project_id		= (isset($request->company_project_id) && (!empty($request->company_project_id)) ? $request->company_project_id : $company_project_id);
			$code_data 				= MasterCodes::getMasterCode(MASTER_CODES_TEMP_PO);
			$po_number 				= $code_data->prefix.LeadingZero($code_data->code_value+1);
			$POLabourRight 			= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOLabourRight,true,0,$user_type) == PERMISSION_ACCESS_CODE) ? true : false;
			$VendorPO->branch_id 	= $branch_id;
			$VendorPO->shipping_address_id 	= $shipping_address_id;

			if(empty($po_id)) {
				$VendorPO->quotation_id		= $quotation_id;
				$VendorPO->po_number		= $po_number;
				if($cost_type == OPEX_PARAMETER) {
					$VendorPO->material_received = 1;
				}
			}
			$VendorPO->vendor_branch_id 	= $vendor_branch_id;
			$VendorPO->cost_type 			= $cost_type;
			$VendorPO->business_segment		= $business_segment;
			$VendorPO->currency				= $currency;
			$VendorPO->advance_type 		= $adv_type;
			$VendorPO->advance_in_amount	= $adv_amt;
			$VendorPO->po_expiry			= $po_expiry;
			$VendorPO->po_email				= $po_email;
			$VendorPO->internal_users		= $internal_users;
			$VendorPO->is_open_po			= $is_open_po;
			$VendorPO->branch_type			= $branch_type;
			$VendorPO->vendor_id 			= $vendor_id;
			$VendorPO->company_id 			= $company_id;
			$VendorPO->company_project_id 		= $company_project_id;
			$VendorPO->discount_amount 		= $discount_amount;
			$VendorPO->item_duplication_remark = $item_duplication_remark;
			$VendorPO->terms_condition 		= $terms_condition;
			$VendorPO->updated_by 			= $user_id;
			$VendorPO->updated_by_type 		= $user_type;
			$VendorPO->rcm_applicable 		= $rcm_applicable;
			$VendorPO->internal_users		= $internal_users;

			if($POLabourRight == true){
				$VendorPO->labour_contractor_po	= $labour_contractor;
			}
			if (isset($request->id) && !empty($request->id)) {
				$VendorPO->updated_by  		= $user_id;
				$VendorPO->updated_by_type	= $user_type;
			} else {
				$VendorPO->created_by 		= $user_id;
				$VendorPO->created_by_type	= $user_type;
			}
			$servicearray 	= array();
			$service 		= (isset($request->service) && !empty($request->service)) ? $request->service : "";
			if(!empty($service)){
				$service = (!is_array($service))?json_decode($service):$service;
				foreach ($service as $key => $servicevalue) {
					$serviceCount = VendorServices::where('id',$servicevalue)->count();
					if(isset($serviceCount) && $serviceCount == 0) {
						$serviceExist 	= VendorServices::where('service_name',trim($servicevalue))->first('id');
						$vendorServiceExist = '';
						if(!empty($serviceExist->id)) {
							$vendorServiceExist = VendorServicesMap::where('vendor_id',$vendor_id)->where('service_id',$serviceExist->id)->count();
						}
						if(empty($serviceExist)) {
							$servicearray[] 	= array('id'=>0, 'service_name' => trim($servicevalue));
							unset($service[$key]);
						} else {
							if(empty($vendorServiceExist)) {
								$servicearray[] = array('id'=>0, 'service_name' => trim($servicevalue));
								unset($service[$key]);
							}
							$service[] = $serviceExist->id;
						}
					}
				}
				if(!empty($servicearray) && count($servicearray) > 0) {
					$request->request->add(['service' => json_encode($servicearray), 'fromPO' => 1]);
					$VendorServiceIds = VendorServices::StoreVendorServices($request);
					$service = (!empty($VendorServiceIds))?array_merge($service,$VendorServiceIds):$service;
				}
			}
			$VendorPO->services		= (!empty($service))?implode(',',array_unique($service)):'';
			if($VendorPO->save()){
				$po_data_id 		= $VendorPO->id;
				$po_number 			= $VendorPO->po_number;
				$quotation_number 	= (!empty($quotation_id)) ? QuotationMaster::where("id",$VendorPO->quotation_id)->value('quotation_no') : "";
				if(!empty($vendor_id)) {
					$vendor_data = VendorMaster::where('id',$vendor_id)->first();
				}
				$vendor_gst_registerd = (isset($vendor_data->gst_registerd) && (!empty($vendor_data->gst_registerd)) ? $vendor_data->gst_registerd : 0);
				
				VendorPOItem::item_create($request,$po_data_id,$vendor_id,$vendor_gst_registerd,$rcm_applicable);

				VendorPODocument::item_document($request,$po_data_id,$vendor_id);
				if(empty($po_id)){
					SaveCompanyActionLog((new CompanyLog)->actionVendorPOCreate,$po_data_id,"Vendor PO created","vendor_po",$user_id_data,$user_name_data);
				} else {
					SaveCompanyActionLog((new CompanyLog)->actionVendorPOEdit,$po_data_id,"Vendor PO edit","vendor_po",$user_id_data,$user_name_data);
				}
				if($po_id == 0){
					UserActivityMatrixMaster::AddPODetailsInActivity($po_data_id);
				}
				if(empty($po_id)) {
					MasterCodes::updateMasterCode(MASTER_CODES_TEMP_PO,($code_data->code_value+1));
					if($po_id == 0){
						$is_department_ho_approve 		= self::checkHoApprovalDepartment($po_data_id);
						$ho_approver_id = 0;
						if(!empty($is_department_ho_approve) && $is_department_ho_approve > 0) {
							$department_id 		= CompanyUser::where('companyuserid',$user_id)->value('department_id');
							$ho_approver_data 	= CompanyGroupRightsTransaction::getHoApproverId((new CompanyTransaction)->TrnHOApprovalRights,$department_id);
							$ho_approver_id 	= (isset($ho_approver_data->companyuserid) && (!empty($ho_approver_data->companyuserid)) ? $ho_approver_data->companyuserid : 0);
						}
						$PushData 	= UserPriceMatrix::GetBotttomToTopLevelUser($user_id);
						if(!empty($PushData)){
							$title 					= trans('message.NEW_PO_TITLE',['NO' => $po_number]);
							$message 				= trans('message.NEW_PO_MESSAGE',['NO' => $po_number, 'NAME' => $user_name_data]);
							$notification_action_id = (new PushNotificationAction)->actionPOApprove;
							$customeData 			= array("id" => $po_data_id,"status"=>(int)$notification_action_id);
							if ($ho_approver_id > 0) {
								PushNotification::sendPushNotificationToUser($user_id,$ho_approver_id,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$po_data_id,$notification_action_id,"vendor_po",$title,$message,$customeData);
							} elseif($ho_approver_id == 0 && $PushData[0] != $user_id){
								PushNotification::sendPushNotificationToUser($user_id,$PushData[0],COMPANY_USER_TYPE,COMPANY_USER_TYPE,$po_data_id,$notification_action_id,"vendor_po",$title,$message,$customeData);
							}
						}
					}
				}
				DB::commit();
				return $VendorPO->id;
			}
			return null;

		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			DB::rollBack();
			// dd('stop');
			return $e;
		}
	}


	/*
	use 	: PO list
	Author 	: Hasmukhi
	date	: 16-02-2022
	*/
	public static function po_list_query($request,$user_type=0,$user_id=0,$fromPDFGeneration=0)
	{
		$is_approval 	= (isset($request->is_approval) && $request->is_approval!='') ?  $request->is_approval : "-1";
		$is_acknowledge = (isset($request->is_acknowledge) && $request->is_acknowledge!='') ?  $request->is_acknowledge : "-1";
		$msme_act 			= (isset($request->msme_act)) ?  $request->msme_act : -1;
		$action_by_me 	= (isset($request->action_by_me) && !empty($request->action_by_me)) ?  $request->action_by_me : 0;
		$vendor_name 	= (isset($request->vendor_name) && (!empty($request->vendor_name)) ) ?  $request->vendor_name : "";
		$keyword 		= (isset($request->keyword) && (!empty($request->keyword)) ) ?  $request->keyword : "";
		$company_id 	= (isset($request->user->company_id) && (!empty($request->user->company_id)) ? $request->user->company_id : 0);
		$group_id 		= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		$isHOApproveRight		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnHOApprovalRights,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$po_record_id 	= (isset($request->po_id) && !empty($request->po_id)) ? $request->po_id : 0;
		$company_id 	= (isset($request->company_id) && (!empty($request->company_id)) ? $request->company_id : $company_id);
		$quotation_no 	= (isset($request->quotation_no) && (!empty($request->quotation_no)) ? $request->quotation_no : "");
		$stage_name 	= (isset($request->stage_name) && (!empty($request->stage_name)) ? $request->stage_name : 0);
		$cost_type 		= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
		$shipping_address_id 	= (isset($request->shipping_address_id) && (!empty($request->shipping_address_id)) ? $request->shipping_address_id : "");
		$company_project_id= (isset($request->company_project_id) && (!empty($request->company_project_id)) ? $request->company_project_id : 0);
		$assign 		= (isset($request->assign) && (!empty($request->assign)) ? $request->assign : 0);
		$head_user 		= '';
		$cost_type_user = '';
		$record_ids 	= '';
		$records 		= [];
		if($user_type == COMPANY_USER_TYPE){
			if($action_by_me == 0){
				$head_user 		= CompanyUser::getUserData($user_id);
				$cost_type_user	= UserPriceMatrix::GetTypeWisePriceMatrixUser("",$user_id);
			}elseif($action_by_me == 1){
				$userArray = CompanyUser::where("assign_to",$user_id)->pluck('companyuserid')->toArray();
				array_push($userArray,$user_id);
				foreach($userArray as $value) {
					$records[] = UserActivityMatrixMaster::GetActivityRecordIDS(USER_ACTIVITY_MATRIX_PO,$value);
				}
				$record_ids = call_user_func_array('array_merge', $records);
			}
		}
		$data 	= self::select(	'vendor_po.*',
								DB::raw("CP.para_value as cost_type_name"),
								'VM.vendor_code',
								'VM.name',
								'VM.mobile',
								'VM.pan_no',
								'VM.is_msme_act',
								'VM.regional_segment',
								DB::raw("PT.para_value as payment_terms_name"),
								DB::raw("BS.para_value as business_segment_name"),
								DB::raw("CC.para_value as currency_name"),
								DB::raw("CC.para_tech_desc as currency_symbol"),
								DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
								DB::raw("CONCAT(HO_APPROVER.firstname,' ',HO_APPROVER.lastname) AS ho_approver_name"),
								DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
								DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
								DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS create_by_name"),
								DB::raw("CONCAT(CLOSER.firstname,' ',CLOSER.lastname) AS closed_by_name"),
								DB::raw("CONCAT(CAPEX_USER.firstname,' ',CAPEX_USER.lastname) AS capex_approved_by_name"),
								"CREATER.reporting_to as creater_reporting_to",
								"CHECKER.reporting_to as checker_reporting_to",
								"VERIFIER.reporting_to as verifier_reporting_to",
								"department.name as creater_department_name",
								"designation.name as creater_designation_name",
								"CREATER.mobile as creater_mobile",
								"CREATER.orange_hrms_code as orange_hrms_code",
								"CREATER.assign_to as creater_assign_to",
								"CREATER.status as creater_status",
								"department.ho_approval as ho_approval_required",
								'QM.quotation_no',
								'QM.id as quotation_id',
								'requisition_master.requisition_no',
								'requisition_master.id as requisition_id',
								'requisition_master.title as requisition_title',
								DB::raw("CONCAT(CB.address1,' ,',CB.address2,' ,',CB_CM.city,' ,',CB_SM.state_name,' ,',CB_CN.country_name,' ,',CB.zipcode) as full_address"),
								'CB.state',
								DB::raw("CONCAT(CBS.address1,' ,',CBS.address2,' ,',CBS_CM.city,' ,',CBS_SM.state_name,' ,',CBS_CN.country_name,' ,',CBS.zipcode) as shipping_address"),
								'CBS.ho_name as shipping_branch_name',
								'CB_SM.gst_state_code_id as com_state_code',
								'CB_CM.city as branch_city_name',
								'CB_CN.country_name as branch_country_name',
								'CB_SM.state_name as branch_state_name',
								'CB.gst_no as branch_gst_no',
								'CB.cin_no as branch_cin_no',
								'CB.zipcode as branch_zipcode',
								'CB.ho_name as branch_name',
								'state_master.gst_state_code_id as ven_state_code',
								'VB.ho_name as vendor_branch_title',
								'VB.gst_registered',
								'VB.gst_no as vendor_gst_no',
								'company.company_logo',
								'company.company_name',
								'requisition_master.requisition_no',
								'VB.address as vendor_branch_address_data',
								DB::raw("CONCAT(VB.address,' ,',city_master.city,' ,',state_master.state_name,' ,',country_master.country_name,' ,',VB.zipcode) as vendor_branch_address"),
								DB::raw("REPLACE(CONCAT(VB.address,' ,',city_master.city,' ,',state_master.state_name,' ,',country_master.country_name,' ,',VB.zipcode),'-',' ') as vendor_branch_address"),
								DB::raw("CP_ADV.para_value as advance_type_name"),
								DB::raw("(
											CASE 
												WHEN vendor_po.is_completed = 1 THEN 8
												WHEN DATE_ADD(vendor_po.po_expiry , INTERVAL ".PO_EXTENDED_DAYS." DAY) >= CURRENT_DATE() AND vendor_po.po_expiry < CURRENT_DATE() AND vendor_po.is_approve = 1 THEN 7
												WHEN DATE_ADD(vendor_po.po_expiry , INTERVAL ".PO_EXTENDED_DAYS." DAY) < CURRENT_DATE() OR (vendor_po.po_expiry < CURRENT_DATE() AND (vendor_po.status = 0 OR vendor_po.status = 3 OR vendor_po.status = 5)) THEN 6
												WHEN vendor_po.is_approve = 1 THEN 1
												WHEN (vendor_po.is_approve = 2 OR vendor_po.is_checked = 2 OR vendor_po.is_verify = 2 OR vendor_po.is_ho_approve = 2) THEN 2
												WHEN vendor_po.is_verify = 1 THEN 5
												WHEN vendor_po.is_close = 1 THEN 3
												WHEN vendor_po.is_checked = 1 THEN 4
											ELSE 0
										END) AS status_name"),
								DB::raw("(CASE WHEN (vendor_po.is_approve > 0 OR vendor_po.is_checked > 0 OR vendor_po.is_verify > 0) THEN 0
									ELSE 1 END) AS is_edit"),
								DB::raw("RemainInvoiceAmt(vendor_po.id) as remain_invoice_amount"),
								DB::raw("IF(company_project_master.project_title IS NULL,'-',company_project_master.project_title) AS project_title"))
						->join('vendor_master as VM','VM.id','vendor_po.vendor_id')
						->leftjoin('company_branches as CB','CB.id','vendor_po.branch_id')
						->leftjoin('company_master as company','company.id','vendor_po.company_id')
						->leftjoin('company_project_master','company_project_master.id','vendor_po.company_project_id')
						->leftjoin('vendor_branches as VB','VB.id','vendor_po.vendor_branch_id')
						->leftJoin("country_master","VB.country","=","country_master.country_id")
						->leftJoin("state_master","VB.state","=","state_master.state_id")
						->leftJoin("city_master","VB.city","=","city_master.city_id")
						->leftJoin("country_master as CB_CN","CB.country","=","CB_CN.country_id")
						->leftJoin("state_master as CB_SM","CB.state","=","CB_SM.state_id")
						->leftJoin("city_master as CB_CM","CB.city","=","CB_CM.city_id")
						->leftjoin('quotation_master as QM','QM.id','vendor_po.quotation_id')
						->leftjoin('company_user as CREATER','CREATER.companyuserid','vendor_po.created_by')
						->leftjoin('department','department.id','CREATER.department_id')
						->leftjoin('designation','designation.id','CREATER.designation_id')
						->leftjoin('company_parameter as CP_ADV','vendor_po.advance_type','CP_ADV.para_id')
						->leftJoin("requisition_master" ,function($SqlQuery) {
							$SqlQuery->on('QM.requisition_id','requisition_master.id');
						})
						->leftjoin('company_branches as CBS','CBS.id','vendor_po.shipping_address_id')
						->leftJoin("country_master as CBS_CN","CBS.country","=","CBS_CN.country_id")
						->leftJoin("state_master as CBS_SM","CBS.state","=","CBS_SM.state_id")
						->leftJoin("city_master as CBS_CM","CBS.city","=","CBS_CM.city_id")
						->leftjoin('company_user as APPROVER','vendor_po.approved_by','APPROVER.companyuserid')
						->leftjoin('company_user as HO_APPROVER','vendor_po.ho_approve_by','HO_APPROVER.companyuserid')
						->leftjoin('company_user as CHECKER','vendor_po.checked_by','CHECKER.companyuserid')
						->leftjoin('company_user as VERIFIER','vendor_po.verify_by','VERIFIER.companyuserid')
						->leftjoin('company_user as CLOSER','vendor_po.closed_by','CLOSER.companyuserid')
						->leftjoin('company_user as CAPEX_USER','vendor_po.capex_approved_by','CAPEX_USER.companyuserid')
						->leftjoin('company_parameter as CP','CP.para_id',"vendor_po.cost_type")
						->leftjoin('company_parameter as PT','VM.payment_terms',"PT.para_id")
						->leftjoin('company_parameter as BS','vendor_po.business_segment',"BS.para_id")
						->leftjoin('company_parameter as CC','vendor_po.currency',"CC.para_id")
						->where('vendor_po.company_id',$company_id);
		if($fromPDFGeneration == 1) {
			$data->where("vendor_po.id",$po_record_id);
		} else {
			if(isset($is_approval)) {
				if($is_approval >= 0){
					if($is_approval == 8 ) {
						$data->where(DB::raw("vendor_po.is_completed"), '=', IS_APPROVE);
					}elseif($is_approval == 7 ) {
						$data->where(DB::raw("vendor_po.po_expiry"), '>=', Carbon::now()->subDays(PO_EXTENDED_DAYS));
						$data->where(DB::raw("vendor_po.po_expiry"), '<', Carbon::today());
						$data->where(DB::raw("vendor_po.status"), '!=', 2);
						$data->where(DB::raw("vendor_po.is_approve"), '=', IS_APPROVE);
						$data->where(DB::raw("vendor_po.status"), '!=', 3);
						$data->where(DB::raw("vendor_po.is_approve"), '!=', 3);
						$data->where(DB::raw("vendor_po.is_completed"), '!=', IS_APPROVE);
					} elseif ($is_approval == 6 ) {
						$data->where(DB::raw("DATE_ADD(vendor_po.po_expiry , INTERVAL ".PO_EXTENDED_DAYS." DAY)"), '<', Carbon::today());
						$data->where(DB::raw("vendor_po.status"), '!=', 2);
						$data->where(DB::raw("vendor_po.is_approve"), '!=', 2);
						$data->where(DB::raw("vendor_po.status"), '!=', 3);
						$data->where(DB::raw("vendor_po.is_approve"), '!=', 3);
						$data->where(DB::raw("vendor_po.is_completed"), '!=', IS_APPROVE);
					} else {
						if($is_approval == 1) {
							if($user_type == COMPANY_USER_TYPE) {
								$data->where(DB::raw("vendor_po.is_approve"), '=', $is_approval);
								$data->where(DB::raw("vendor_po.po_expiry"), '>=', DATE("Y-m-d"));
								$data->where(DB::raw("vendor_po.is_completed"), '=',0);
							} else {
								$data->where(function($query) use ($is_approval) {
									$query->where(function($query1) use ($is_approval) {
										$query1->where(DB::raw("vendor_po.is_approve"), '=', $is_approval);
										$query1->where(DB::raw("vendor_po.status"), '=', $is_approval);
									});
									$query->orWhere(DB::raw("vendor_po.is_completed"), '=',1);
								});
							}
						} else if($is_approval==0) {
							$data->where(DB::raw("vendor_po.status"), '=', 0);
							$data->where(DB::raw("vendor_po.is_approve"), '=', 0);
							$data->where(DB::raw("vendor_po.po_expiry"), '>=', DATE("Y-m-d"));
							$data->where(DB::raw("vendor_po.is_close"), '=', 0);
						} else if($is_approval == 4) {
							$data->where(DB::raw("vendor_po.status"), '=', 4);
							$data->where(DB::raw("vendor_po.is_checked"), '=', 1);
							$data->where(DB::raw("vendor_po.po_expiry"), '>=', DATE("Y-m-d"));
						} else if($is_approval == 5) {
							$data->where(DB::raw("vendor_po.status"), '=', 5);
							$data->where(DB::raw("vendor_po.is_verify"), '=', 1);
							$data->where(DB::raw("vendor_po.po_expiry"), '>=', DATE("Y-m-d"));
						} else if($is_approval == 2) {
							$data->where(DB::raw("vendor_po.po_expiry"), '>=', DATE("Y-m-d"));
							$data->where(function($q) use($is_approval){
								$q->where(DB::raw("vendor_po.status"), '=', $is_approval);
								$q->orwhere(DB::raw("vendor_po.is_approve"), '=', $is_approval);
								$q->orwhere(DB::raw("vendor_po.is_verify"), '=', $is_approval);
								$q->orwhere(DB::raw("vendor_po.is_checked"), '=', $is_approval);
							});
						} else if($is_approval == 3) {
							$data->where(DB::raw("vendor_po.is_close"), '=', 1);
						}
					}
				}
			}
			if($user_type == COMPANY_USER_TYPE) {
				$isAdminRight				= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnAdminRights,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				if ($isAdminRight != true) {
					$data->where(function($query) use ($user_type,$user_id,$head_user,$cost_type_user,$isHOApproveRight,$action_by_me) {
						if(!empty($head_user)){
							$query->orwhere('vendor_po.created_by',$user_id);
							$query->orWhereIn('CREATER.companyuserid',$head_user);
						}
						if($isHOApproveRight == true) {
							$query->orWhere('department.ho_approval',1);
						}
						if($user_id == CAPEX_USER_ID && $action_by_me != 1) {
							$query->orwhere("vendor_po.cost_type",CAPEX_PARAMETER);
						}
						if($action_by_me != 1) {
							$query->orwhereRaw('FIND_IN_SET(?, internal_users)', [$user_id]);
						}
					});
				}

				$allowed_locations = (!empty($shipping_address_id))?array($shipping_address_id):getAllowedLocations($user_id);
				if (!empty($allowed_locations)) {
					$data->where(function($query) use ($allowed_locations) {
						$query->WhereIn('vendor_po.shipping_address_id',$allowed_locations);
					});
				}
			} else {
				if(isset($is_acknowledge)) {
					if($is_acknowledge == 0) {
						$data->Where('vendor_po.po_accepted',0);
					} else if($is_acknowledge == 1) {
						$data->Where('vendor_po.po_accepted',1);
					}
				}
				$data->where(function($query) use ($user_type,$user_id) {
					$query->orWhere('vendor_po.created_by_type',$user_type);
					$query->orWhere('vendor_po.created_by',$user_id);
					$query->orWhere('vendor_po.vendor_id',$user_id);
				});
			}
			if(!empty($cost_type)) {
				if($cost_type != ALL_PARAMETER) {
					$data->where(DB::raw("vendor_po.cost_type"), $cost_type);
				}
			}
			if(isset($msme_act)) {
				if($msme_act == 1) {
					$data->where(DB::raw("VM.is_msme_act"), '=', $msme_act);
				} else if($msme_act == 0) {
					$data->where(DB::raw("VM.is_msme_act"), '=', '0');
				}
			}
			if($stage_name == CHECKER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po.checked_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po.checked_at', ">=", $start_date." 00:00:00")
						->where("vendor_po.checked_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po.checked_at', ">=", $end_date." 00:00:00")
							->where("vendor_po.checked_at", "<=", $end_date." 23:59:59");
				}
			} else if($stage_name == VERIFIER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po.verify_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po.verify_at', ">=", $start_date." 00:00:00")
						->where("vendor_po.verify_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po.verify_at', ">=", $end_date." 00:00:00")
							->where("vendor_po.verify_at", "<=", $end_date." 23:59:59");
				}
			} else if($stage_name == APPROVER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po.approved_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po.approved_at', ">=", $start_date." 00:00:00")
						->where("vendor_po.approved_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po.approved_at', ">=", $end_date." 00:00:00")
							->where("vendor_po.approved_at", "<=", $end_date." 23:59:59");
				}
			} else {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('vendor_po.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('vendor_po.created_at', ">=", $start_date." 00:00:00")
						->where("vendor_po.created_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('vendor_po.created_at', ">=", $end_date." 00:00:00")
							->where("vendor_po.created_at", "<=", $end_date." 23:59:59");
				}
			}
			if (isset($request->po_number) && !empty($request->po_number)) {
				$data->where("vendor_po.po_number","LIKE","%".trim($request->po_number)."%");
			}
			if (isset($request->vendor_code) && !empty($request->vendor_code)) {
				$data->where("VM.vendor_code","LIKE","%".trim($request->vendor_code)."%");
			}
			if (isset($keyword) && !empty($keyword)) {
				$data->where(function($query) use ($keyword) {
					$query->where("VM.name","like","%".trim($keyword)."%");
					$query->orWhere("vendor_po.po_number","like","%".trim($keyword)."%");
					$query->orWhere(DB::raw("QM.quotation_no"), 'like', "%{$keyword}%");
					$query->orWhere(DB::raw("requisition_master.requisition_no"), 'like', "%{$keyword}%");
					$query->orWhere(DB::raw("company_project_master.project_title"), 'like', "%{$keyword}%");
				});
			}
			if (isset($request->is_open_po) && $request->is_open_po != "") {
				$data->where(DB::raw("vendor_po.is_open_po"),intval($request->is_open_po));
			}
			if (isset($request->rcm_applicable) && $request->rcm_applicable != "") {
				$data->where(DB::raw("vendor_po.rcm_applicable"),intval($request->rcm_applicable));
			}
			if($user_type == VENDOR_TYPE) {
				if(!empty($shipping_address_id)) {
					$data->where(DB::raw("vendor_po.shipping_address_id"),intval($request->shipping_address_id));
				}
			}
			if(!empty($company_project_id)) {
				$data->where(DB::raw("vendor_po.company_project_id"),intval($request->company_project_id));
			}
			if($action_by_me == 1) {
				$data->whereIn("vendor_po.id",$record_ids);
				$data->where(function($data) use ($record_ids) {
					$data->where(function($query) use ($record_ids) {
						$query->where('vendor_po.status',0);
						$query->where(DB::raw("vendor_po.po_expiry"), '>=', Carbon::now()->subDays(PO_EXTENDED_DAYS));
					});
					$data->orwhere(function($query) use ($record_ids) {
						$query->where('vendor_po.status','!=',1);
						$query->where(DB::raw("vendor_po.po_expiry"), '>', Carbon::today());
					});
				});
				$data->where(DB::raw("vendor_po.is_close"), '!=', 1);
			} 
			if($assign == 1) {
				$data->where(DB::raw("vendor_po.is_close"), '!=', 1);
				$data->where(DB::raw("vendor_po.is_completed"), '!=',1);
			}
		}
		// $sql = LiveServices::toSqlWithBinding($data,true);
		// echo $sql;
		// die;
		return $data;
	}

	/*
	use 	: PO list
	Author 	: Hasmukhi
	date	: 16-02-2022
	*/
	public static function po_list($request,$user_type=0,$user_id=0,$count=0)
	{
		$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$companyuserid 	= (isset($request->user->companyuserid) && (!empty($request->user->companyuserid)) ? $request->user->companyuserid : "");
		$group_id 		= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		// $data 			= self::po_list_query($request,$user_type,$user_id)->orderBy("vendor_po.updated_at","DESC");
		$data 			= self::po_list_query($request,$user_type,$user_id)->orderBy("vendor_po.id","DESC");

		
		$head_user 		= '';		
		$status_name 	= 0;
		$total_amount 	= 0;
		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->count();
		} else {
			// \Log::info(LiveServices::toSqlWithBinding($data));
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if($web) {
				$data 	= $data->skip($start)->take($length)->get();
			} else {
				$limit = (isset($request->export) && (!empty($request->export)) ? $data->count() : $limit);
				$data 	= $data->paginate($limit);
			}
			$po_close_flag	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOClose,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			
			foreach($data as $key=>$value)
			{
				$branch_type 			= (isset($value["branch_type"]) && (!empty($value["branch_type"])) ? $value["branch_type"] : 0);
				$is_PO_approve 			= (isset($value["is_approve"]) && (!empty($value["is_approve"])) ? $value["is_approve"] : 0);
				$po_id 					= (isset($value["id"]) && (!empty($value["id"])) ? $value["id"] : 0);
				$vendor_id 				= (isset($value["vendor_id"]) && (!empty($value["vendor_id"])) ? $value["vendor_id"] : 0);
				$invoice_id 			= VendorPOInvoiceMaster::where('po_id',$po_id)->value('id');
				$branch_id 				= (isset($value["branch_id"]) && (!empty($value["branch_id"])) ? $value["branch_id"] : 0);
				$created_by_type		= (isset($value["created_by_type"]) && (!empty($value["created_by_type"])) ? $value["created_by_type"] : 0);
				$created_by 			= (isset($value["created_by"]) && (!empty($value["created_by"])) ? $value["created_by"] : 0);
				$approved_by_name 		= (isset($value["approved_by_name"]) && (!empty($value["approved_by_name"])) ? $value["approved_by_name"] : "");
				$checked_by_name 		= (isset($value["checked_by_name"]) && (!empty($value["checked_by_name"])) ? $value["checked_by_name"] : "");
				$verified_by_name 		= (isset($value["verified_by_name"]) && (!empty($value["verified_by_name"])) ? $value["verified_by_name"] : "");
				$ho_approver_name 		= (isset($value["ho_approver_name"]) && (!empty($value["ho_approver_name"])) ? $value["ho_approver_name"] : "");
				$closed_by_name 		= (isset($value["closed_by_name"]) && (!empty($value["closed_by_name"])) ? $value["closed_by_name"] : "");
				$capex_approved_by_name = (isset($value["capex_approved_by_name"]) && (!empty($value["capex_approved_by_name"])) ? $value["capex_approved_by_name"] : "");
				
				$quotation_no 			= (isset($value["quotation_no"]) && (!empty($value["quotation_no"])) ? $value["quotation_no"] : "");
				$quotation_id 			= (isset($value["quotation_id"]) && (!empty($value["quotation_id"])) ? $value["quotation_id"] : 0);
				$requisition_no 		= (isset($value["requisition_no"]) && (!empty($value["requisition_no"])) ? $value["requisition_no"] : "");
				$requisition_id 		= (isset($value["requisition_id"]) && (!empty($value["requisition_id"])) ? $value["requisition_id"] : 0);
				$requisition_title 		= (isset($value["requisition_title"]) && (!empty($value["requisition_title"])) ? $value["requisition_title"] : "");
				$net_amount 			= (isset($value["net_amount"]) && (!empty($value["net_amount"])) ? $value["net_amount"] : 0);
				$advance_in_amount 		= (isset($value["advance_in_amount"]) && (!empty($value["advance_in_amount"])) ? $value["advance_in_amount"] : 0);
				$advance_type 			= (isset($value["advance_type"]) && (!empty($value["advance_type"])) ? $value["advance_type"] : 0);
				$created_by_name 		= (isset($value["create_by_name"]) && (!empty($value["create_by_name"])) ? $value["create_by_name"] : "");
				$is_query_generate 		= (isset($value["is_query_generate"]) && (!empty($value["is_query_generate"])) ? $value["is_query_generate"] : 0);
				$is_material_received 	= (isset($value["material_received"]) && (!empty($value["material_received"])) ? $value["material_received"] : 0);
				$cost_type 				= (isset($value["cost_type"]) && (!empty($value["cost_type"])) ? $value["cost_type"] : 0);
				$is_close 				= (isset($value["is_close"]) && (!empty($value["is_close"])) ? $value["is_close"] : 0);
				$terms_condition 		= (isset($value["terms_condition"]) && (!empty($value["terms_condition"])) ? $value["terms_condition"] : "");
				$po_expiry 				= (isset($value["po_expiry"]) && (!empty($value["po_expiry"])) ? $value["po_expiry"] : "");
				$internal_users 		= (isset($value["internal_users"]) && (!empty($value["internal_users"])) ? explode(',', $value["internal_users"]) : []);
				$is_completed 			= (isset($value["is_completed"]) && (!empty($value["is_completed"])) ? $value["is_completed"] : 0);
				$po_accepted 			= (isset($value["po_accepted"]) && (!empty($value["po_accepted"])) ? $value["po_accepted"] : 0);
				$lr_record_id 			= (isset($value["lr_record_id"]) && (!empty($value["lr_record_id"])) ? $value["lr_record_id"] : 0);
				$isInvoiceGeneratedRight= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnInvoiceGenerated,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				$request->merge(["price_limit" => $net_amount]);
				$PriceMatrix 			= UserPriceMatrix::UserPriceMatrixDataByType($request,$user_type,$user_id);
				$PriceMatrix 			= UserPriceMatrix::getUserPriceMatrixData($request,$user_type,$user_id);
				$approve_flag 			= $PriceMatrix["approve_flag"];
				$verify_flag 			= $PriceMatrix["verify_flag"];
				$checked_flag 			= $PriceMatrix["check_flag"];
				$is_approve 			= (isset($value["is_approve"]) ? $value["is_approve"] : 0);
				$is_capex_approve 		= (isset($value["is_capex_approve"]) ? $value["is_capex_approve"] : 0);
				$is_invoice_generated	= (isset($value["is_invoice_generated"]) ? $value["is_invoice_generated"] : 0);
				$resolved_count			= VendorPOQueryGenerateMaster::where('po_id',$po_id)->where('is_resolved',0)->count();
				$vendor_po_item 		= self::poItemData($po_id);
				// echo "<pre>"; print_r($vendor_po_item); exit;
				$invoice_flag 			= false;
				$grn_show_flag 			= 0;
				$total_po_qty			= 0;
				/*--------------------Next approver implementation------------------*/
				$is_department_ho_approve 		= self::checkHoApprovalDepartment($po_id);
				$ho_approver_id = 0;
				if(!empty($is_department_ho_approve) && $is_department_ho_approve > 0) {
					$department_id 		= CompanyUser::where('companyuserid',$created_by)->value('department_id');
					$ho_approver_data 	= CompanyGroupRightsTransaction::getHoApproverId((new CompanyTransaction)->TrnHOApprovalRights,$department_id);
					$ho_approver_id 	= (isset($ho_approver_data->companyuserid) && (!empty($ho_approver_data->companyuserid)) ? $ho_approver_data->companyuserid : 0);
				}
				$MatrixData = UserPriceMatrix::GetLevelWiseMatrixList($created_by,$net_amount);
				$nextapprover = '';
				$nextapproverId	= 0;//Added By Jaimin
				if($value["status"] != 2 && $value["is_approve"] != 2 && $value["is_verify"] != 2 && $value['is_checked'] != 2){
					if($value["is_approve"] != 1 && $value["is_verify"] != 1 && $value['is_checked'] != 1){
						if(isset($MatrixData[2]) && $MatrixData[2] > 0){
							$nextapproverId	=	$MatrixData[2];//Added By Jaimin
							$nextapprover = CompanyUser::where('companyuserid',$MatrixData[2])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
						} elseif (isset($MatrixData[3]) && $MatrixData[3] > 0) {
							if ($is_department_ho_approve > 0 && $value['is_ho_approve'] == 0){
								$nextapproverId	=	$ho_approver_id;//Added By Jaimin
								$nextapprover = CompanyUser::where('companyuserid',$ho_approver_id)->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
							} else {
								$nextapproverId	=	$MatrixData[3];//Added By Jaimin
								$nextapprover = CompanyUser::where('companyuserid',$MatrixData[3])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
							}
						} elseif (isset($MatrixData[4]) && $MatrixData[4] > 0) {
							if ($is_department_ho_approve > 0 && $value['is_ho_approve'] == 0){
								$nextapproverId	=	$ho_approver_id;//Added By Jaimin
								$nextapprover = CompanyUser::where('companyuserid',$ho_approver_id)->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
							} else {
								$nextapproverId	=	$MatrixData[4];//Added By Jaimin
								$nextapprover = CompanyUser::where('companyuserid',$MatrixData[4])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
							}
						}
					} elseif ($value["is_approve"] != 1 && $value["is_verify"] != 1 && $value['is_checked'] == 1) {
						if(isset($MatrixData[3]) && $MatrixData[3] > 0){
							if ($is_department_ho_approve > 0 && $value['is_ho_approve'] == 0){
								$nextapproverId	=	$ho_approver_id;//Added By Jaimin
								$nextapprover = CompanyUser::where('companyuserid',$ho_approver_id)->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
							} else {
								$nextapproverId	=	$MatrixData[3];//Added By Jaimin
								$nextapprover = CompanyUser::where('companyuserid',$MatrixData[3])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
							}
						}
					} elseif ($value["is_approve"] != 1 && $value["is_verify"] == 1) {
						if(isset($MatrixData[4]) && $MatrixData[4] > 0){
							$nextapproverId	=	$MatrixData[4];//Added By Jaimin
							$nextapprover = CompanyUser::where('companyuserid',$MatrixData[4])->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
						}
					} elseif ($value["is_approve"] == 1) {
						if($cost_type == CAPEX_PARAMETER && $value['is_capex_approve'] != 1){
							$nextapproverId	=	CAPEX_USER_ID;//Added By Jaimin
							$nextapprover = CompanyUser::where('companyuserid',CAPEX_USER_ID)->select(DB::raw("CONCAT(firstname,' ',lastname) AS name"))->first();
						}
					}
				}
				$data[$key]['next_approver'] = (isset($nextapprover->name) && (!empty($nextapprover->name)) ? $nextapprover->name : '');
				$data[$key]['next_approver_id'] = (isset($nextapproverId) && (!empty($nextapproverId)) ? $nextapproverId : 0);//Added By Jaimin

				/*------------------------------------------------------------------*/
				/*-------------------------- Approver matrix list ------------------*/
				if($user_type == COMPANY_USER_TYPE) {
					$approverMatrixNameData = UserPriceMatrix::GetLevelWiseMatrixListName($created_by,$net_amount,$cost_type);
					$approverMatrixData = array();
					foreach ($approverMatrixNameData as $matrix) {
						if($matrix['level'] == 1){
							$matrix['action_time'] 	= INDIAN_DATE_TIME($value['created_at']);
							$matrix['time_diff'] 	= '';
							$matrix['status']		= IS_APPROVE;
						} elseif ($matrix['level'] == 2) {
							$matrix['action_time'] 	= INDIAN_DATE_TIME($value['checked_at']);
							$matrix['time_diff'] 	= DIFF_IN_DAYS($value['created_at'],$value['checked_at']);
							$matrix['status']		= $value['is_checked'];
						} elseif ($matrix['level'] == 3) {
							if((!isset($MatrixData[2]) || empty($MatrixData[2])) && !empty($value['checked_by'])){
								$checkedArray['level']			= 2;
								$checkedArray['name']			= '';
								$checkedArray['action_time'] 	= '';
								$checkedArray['time_diff'] 		= DIFF_IN_DAYS($value['created_at'],$value['checked_at']);
								$checkedArray['status']			= $value['is_checked'];
								array_push($approverMatrixData,$checkedArray);
							}
							if ($is_department_ho_approve > 0) {
								$lastArrayKeyData 		= array();
								$SecondlastArrayKeyData = array();
								$HoArray['level']		= 6;
								$HoArray['action_time'] = INDIAN_DATE_TIME($value['ho_approve_at']);
								$HoArray['time_diff'] 	= '';
								$HoArray['status']		= $value['is_ho_approve'];
								$HoArray['name']		= HO_EMPTY_NAME;
								array_push($approverMatrixData,$HoArray);
							}
							$matrix['action_time'] 	= INDIAN_DATE_TIME($value['verify_at']);
							if(!empty($value['checked_at'])){
								$matrix['time_diff'] 	= DIFF_IN_DAYS($value['checked_at'],$value['verify_at']);
							} else {
								$matrix['time_diff'] 	= DIFF_IN_DAYS($value['created_at'],$value['verify_at']);
							}
							$matrix['status']		= $value['is_verify'];
						} elseif ($matrix['level'] == 4) {
							if((!isset($MatrixData[3]) || empty($MatrixData[3])) && !empty($value['checked_by'])){
								$checkedArray['level']			= 2;
								$checkedArray['name']			= '';
								$checkedArray['action_time'] 	= '';
								$checkedArray['time_diff'] 		= DIFF_IN_DAYS($value['created_at'],$value['checked_at']);
								$checkedArray['status']			= $value['is_checked'];
								array_push($approverMatrixData,$checkedArray);
							}
							if ($is_department_ho_approve > 0 && count($MatrixData) == 2) {
								$lastArrayKeyData 		= array();
								$SecondlastArrayKeyData = array();
								$HoArray['level']		= 6;
								$HoArray['action_time'] = INDIAN_DATE_TIME($value['ho_approve_at']);
								$HoArray['time_diff'] 	= '';
								$HoArray['status']		= $value['is_ho_approve'];
								$HoArray['name']		= HO_EMPTY_NAME;
								array_push($approverMatrixData,$HoArray);
							}
							if((!isset($MatrixData[3]) || empty($MatrixData[3])) && !empty($value['verify_by'])){
								$verifiedArray['level']			= 3;
								$verifiedArray['name']			= '';
								$verifiedArray['action_time'] 	= '';
								$verifiedArray['time_diff'] 	= '';
								$verifiedArray['status']		= $value['is_verify'];
								array_push($approverMatrixData,$verifiedArray);
							}
							$matrix['action_time'] 	= INDIAN_DATE_TIME($value['approved_at']);
							if(!empty($value['verify_at'])){
								$matrix['time_diff'] 	= DIFF_IN_DAYS($value['verify_at'],$value['approve_at']);
							} else {
								$matrix['time_diff'] 	= DIFF_IN_DAYS($value['created_at'],$value['approve_at']);
							}
							$matrix['time_diff'] 	= DIFF_IN_DAYS($value['verify_at'],$value['approved_at']);
							$matrix['status']		= $value['is_approve'];
						} elseif ($matrix['level'] == 5) {
							$matrix['action_time'] 	= INDIAN_DATE_TIME($value['capex_approved_at']);
							$matrix['time_diff'] 	= DIFF_IN_DAYS($value['approved_at'],$value['capex_approved_at']);
							$matrix['status']		= $value['is_capex_approve'];
						}
						array_push($approverMatrixData, $matrix);
					}
					$data[$key]['approverMatrixData'] 	= $approverMatrixData;
					$data[$key]['approverMatrixCount'] 	= (isset($approverMatrixData) ? count($approverMatrixData):0);
				}
				/*------------------------------------------------------------------*/
				foreach($vendor_po_item as $pi_key=>$pi_value){
					$remain_qty 		= (isset($pi_value["remain_qty"]) && (!empty($pi_value['remain_qty'])) ? $pi_value["remain_qty"] : 0);
					$po_item_qty 		= (isset($pi_value["qty"]) && (!empty($pi_value['qty'])) ? $pi_value["qty"] : 0);
					if(!empty($remain_qty)){
						$invoice_flag 	= true;
					}
					$vendor_po_item[$pi_key]['remain_qty'] 		= $remain_qty;
					$vendor_po_item[$pi_key]['invoice_flag'] 	= $invoice_flag;
					$total_po_qty = $total_po_qty + $po_item_qty;
				}

				
				if($advance_type == AMOUNT_PARAMETER) {
					$total_amount 		= $net_amount - $advance_in_amount;
				} else {
					$adv_amount 		= ($net_amount * $advance_in_amount) / 100;
					$total_amount 		= $net_amount - $adv_amount;
				}

				foreach($MatrixData as $k=>$v) {
					$assign_to = CompanyUser::where("companyuserid",$v)->value('assign_to');
					$MatrixData[$k] = array($v,$assign_to);
				}

				$data[$key]['adv_type'] 				= (isset($value["advance_type"]) && (!empty($value["advance_type"])) ? $value["advance_type"] : 0);
				$data[$key]['adv_amt'] 					= (isset($value["advance_in_amount"]) && (!empty($value["advance_in_amount"])) ? _FormatNumberV2($value["advance_in_amount"]) : 0);
				$data[$key]['adv_per_amount'] 			= (isset($value["advance_amount"]) && (!empty($value["advance_amount"])) ? _FormatNumberV2($value["advance_amount"]) : 0);
				$data[$key]['branch_name'] 				= (isset($value["branch_name"]) && (!empty($value["branch_name"])) ? $value["branch_name"] : "");
				$data[$key]['branch_address'] 			= (isset($value["full_address"]) && (!empty($value["full_address"])) ? $value["full_address"] : "");
				$data[$key]['branch_id'] 				= (isset($value["branch_id"]) && (!empty($value["branch_id"])) ? $value["branch_id"] : 0);
				$data[$key]['vendor_po_item'] 			= $vendor_po_item;
				$vendor_po_document						= self::poDocumentData($po_id);
				$data[$key]['documentList'] 			= $vendor_po_document;
				$data[$key]['create_by_name'] 			= $created_by_name;
				$data[$key]['approve_by_name'] 			= $approved_by_name;
				$data[$key]['checked_by_name'] 			= $checked_by_name;
				$data[$key]['verify_by_name'] 			= $verified_by_name;
				$data[$key]['ho_approver_name'] 		= $ho_approver_name;
				$data[$key]['closed_by_name'] 			= $closed_by_name;
				$data[$key]['capex_approved_by_name'] 	= $capex_approved_by_name;
				$data[$key]['quotation_no'] 			= $quotation_no;
				$data[$key]['quotation_id'] 			= $quotation_id;
				$data[$key]['requisition_no'] 			= $requisition_no;
				$data[$key]['requisition_id'] 			= $requisition_id;
				$data[$key]['requisition_title'] 		= $requisition_title;
				$data[$key]['total_amount'] 			= $total_amount;
				$data[$key]['po_terms_condition']		= $terms_condition;
				$data[$key]['po_expiry']				= $po_expiry;
				$data[$key]['is_completed']				= $is_completed;
				$data[$key]['encodedid']				= encode($po_id);
				$data[$key]['encodedvendorid']			= encode($vendor_id);
				$data[$key]['vendor_services'] 			= VendorServices::ServiceList($vendor_id);
			
				$fifteenExpiry = date('Y-m-d', strtotime($po_expiry. ' + '.PO_EXTENDED_DAYS.' days'));

				if(($value["status"] == 4 || $value["status"] == 5 || $value["status"] == 0) && (date('Y-m-d') > $po_expiry) && ($data[$key]['is_completed'] != 1) && ($is_close !=1)) {
					$data[$key]['is_expired']			= 1;
				} else if(isset($fifteenExpiry) && !empty($fifteenExpiry) && (date('Y-m-d') > $fifteenExpiry) && ($data[$key]['is_completed'] != 1) && ($is_close !=1)) {
					$data[$key]['is_expired']			= 1;
				} else {
					$data[$key]['is_expired']			= 0;
				}
				
				$data[$key]['approved_by'] 				= isset($value->approved_by) && !empty($value->approved_by)?$value->approved_by:"-";
				$data[$key]['created_date'] 			= date('Y-m-d H:i:s',strtotime($value->created_at));
				$data[$key]['approved_at'] 				= (isset($value->approved_at) && !empty($value->approved_at) && $value->approved_at != "0000-00-00 00:00:00")?date('Y-m-d H:i:s',strtotime($value->approved_at)) : "";
				// flag
				if ($cost_type == CAPEX_PARAMETER) {
					$data[$key]['approve_date'] 		= (isset($value->capex_approved_at) && !empty($value->capex_approved_at) && $value->capex_approved_at != "0000-00-00 00:00:00")?date('Y-m-d H:i:s',strtotime($value->capex_approved_at)) : "";
				} else {
					$data[$key]['approve_date'] 		= (isset($value->approved_at) && !empty($value->approved_at) && $value->approved_at != "0000-00-00 00:00:00")?date('Y-m-d H:i:s',strtotime($value->approved_at)) : "";
				}
				$data[$key]['is_edit'] 					= ($created_by == $user_id || ($value->assign_to == $user_id && in_array($user_id, $MatrixData[1]))) && ($value['status'] == 0 || $value['status' == 2]) ? true : false;
				$data[$key]['is_amend'] 				= ($created_by == $user_id || $value->assign_to == $user_id || in_array($user_id, $MatrixData[1])) && ($value['is_open_po'] == 1) && ($value['status'] == 1) && ($po_accepted == 1) && ($is_close !=1) ? true : false;
				$data[$key]['approve_flag'] 			= $approve_flag;
				$data[$key]['verify_flag'] 				= ($is_approve == 0 && ($verify_flag)) ? 1 : 0 ;
				$data[$key]['checked_flag'] 			= (($is_approve == 0) && ($verify_flag ==0) && ($checked_flag)) ? 1 : 0;
				$data[$key]['close_flag']				= ($po_close_flag && ($created_by == $user_id || ($value->assign_to == $user_id && in_array($user_id, $MatrixData[1]))) && ($is_invoice_generated) && ($is_close !=1) && ($po_accepted == 1) && ($data[$key]['is_expired'] != 1) && ($invoice_flag)) ? true : false;
				$data[$key]['is_invoice_generated']		= ($is_invoice_generated == 0) ? false: true;
				
				$data[$key]['isInvoiceGenerated'] 		= $isInvoiceGeneratedRight;
				$data[$key]['isVendorInvoiceGenerated']	= ($invoice_flag) && ($po_accepted == 1) && ($is_material_received == 1) ? true : false;

				if(!empty($is_PO_approve) && ($is_PO_approve == 1) && ((($cost_type == CAPEX_PARAMETER) && ($is_capex_approve == 1)) || ($cost_type == OPEX_PARAMETER))) {
					$data[$key]['po_pdf_url'] 				= (!empty($is_PO_approve)) ? url('api/company/po-pdf')."/".encode($po_id) : "";
				} else {
					$data[$key]['po_pdf_url'] 				= "";
				}
				$data[$key]['invoice_url'] 					= (!empty($invoice_id)) ? url('api/company/invoice-pdf')."/".encode($invoice_id) : "";


				if($vendor_id == $user_id){
					$data[$key]['invoiceGenerateFlag']		= ($invoice_flag) && ($is_close !=1) && ($po_accepted == 1) && ($is_material_received == 1) && ($data[$key]['is_expired'] != 1) && ($is_query_generate != 2) ? true : false;
				} else {
					/* Currently we have removed invoice generation for company side*/
					$data[$key]['invoiceGenerateFlag']		= ($invoice_flag) && ($is_close !=1) && ($po_accepted == 1) && ($isInvoiceGeneratedRight) && ($is_material_received == 1) && ($data[$key]['is_expired'] != 1) && ($lr_record_id == 0) && ($is_query_generate != 2) ? true : false;
					// $data[$key]['invoiceGenerateFlag'] = false;
					// $data[$key]['invoiceGenerateFlag2']		= $invoice_flag." -- ".$is_close." -- ".$po_accepted." -- ". $isInvoiceGeneratedRight." -- ". $is_material_received. " -- ".$data[$key]['is_expired']." -- ".$is_query_generate." -- ".$lr_record_id;
				}

				// echo "<pre>"; print_r($data); exit;

				$grn_invoice_remain_qty = PoGrnMaster::leftjoin('po_grn_items','po_grn_items.grn_id','po_grn_master.id')->where("po_grn_master.po_id",$po_id)->where("po_grn_master.invoice_id",0)->groupBy('po_id')->sum('po_grn_items.received_qty');
				$grn_used_qty 			= PoGrnMaster::leftjoin('po_grn_items','po_grn_items.grn_id','po_grn_master.id')->where("po_grn_master.po_id",$po_id)->groupBy('po_id')->sum('po_grn_items.received_qty');
				$grn_remain_qty = ($total_po_qty - $grn_used_qty);
				$data[$key]['grn_used_qty']= $grn_used_qty;
				//$data[$key]['is_material_received_flag']= (($created_by == $user_id) && ($is_material_received != 1) && ($is_approve == 1) && ($is_close !=1) && ($data[$key]['is_expired'] != 1) && ($is_query_generate != 2) && ($po_accepted == 1) ) ? true : false;
				$data[$key]['acknowledgementFlag'] = ($is_approve == 1) && ($po_accepted == 0) && ($is_close !=1) && ($data[$key]['is_expired'] != 1) && ($vendor_id == $user_id) ? true : false;
				$data[$key]['is_material_received_flag']= false;

				$data[$key]['is_any_query_flag'] 		= (($created_by == $user_id || $value->assign_to == $user_id) && ($is_approve == 1) && ($is_close !=1) && ($resolved_count >= 0) ) ? true : false;
				$data[$key]['is_any_query_flag_vendor'] = (($vendor_id == $user_id) && ($is_approve == 1) && ($is_close !=1) && ($is_query_generate != 1) ) ? true : false;
				$data[$key]['view_query_flag'] 		 	= ($is_approve == 1) ? true : false;
				$data[$key]['view_query_flag_vendor'] 	= ($is_approve == 1) ? true : false;
				$data[$key]['is_opex_grn'] = (OPEX_GRN == 1) ? true : false;
				$data[$key]['grn_show_flag'] = false;

				if($cost_type == CAPEX_PARAMETER) {
					if($vendor_id == $user_id){
						$data[$key]['invoiceGenerateFlag']		= ($invoice_flag) && ($is_close !=1) && ($po_accepted == 1) && ($grn_invoice_remain_qty > 0) && ($data[$key]['is_expired'] != 1) && ($is_query_generate != 2) ? true : false;
					} else {
						/* Currently we have removed invoice generation for company side*/
						$data[$key]['invoiceGenerateFlag']		= ($invoice_flag) && ($is_close !=1) && ($po_accepted == 1) && ($data[$key]['is_expired'] != 1) && ($isInvoiceGeneratedRight) && ($grn_invoice_remain_qty > 0) && ($created_by == $user_id) && $is_query_generate != 2 ? true : false;
						//$data[$key]['invoiceGenerateFlag'] = false;
					} 

					$data[$key]['grn_show_flag']			= (isset($grn_used_qty) && ($grn_used_qty > 0))? true:false;

					$data[$key]['is_material_received_flag']= (($created_by == $user_id || in_array($user_id, $internal_users) || ($value->assign_to == $user_id && in_array($user_id, $MatrixData[1]))) && ($is_material_received != 1) && ($is_capex_approve == 1) && ($is_close !=1) && ($data[$key]['is_expired'] != 1) &&  ($is_query_generate != 2) && ($po_accepted == 1) && ($grn_remain_qty > 0) ) ? true : false;

					
					// $data[$key]['is_material_received_flag'] = true;  	

					$data[$key]['is_any_query_flag'] 		= (($created_by == $user_id || $value->assign_to == $user_id) && ($is_capex_approve == 1) && ($is_close !=1) && ($po_accepted != 2) && ($resolved_count >= 0) ) ? true : false;
					$data[$key]['is_any_query_flag_vendor'] = (($vendor_id == $user_id) && ($is_query_generate != 1) && ($is_capex_approve == 1) && ($is_close !=1) && ($is_query_generate != 1) ) ? true : false;
					$data[$key]['view_query_flag'] 		 	= ($is_capex_approve == 1) ? true : false;
					$data[$key]['view_query_flag_vendor'] 	= ($is_capex_approve == 1) ? true : false;
				}
				$data[$key]['is_material_received']		= $is_material_received;
				$amendItemCount 						= VendorPOItem::where('po_id',$po_id)->where('amend_flag',1)->where('amemded_id','>',0)->count();
				$data[$key]['is_edit_amend']			= (isset($amendItemCount) && $amendItemCount > 0 ? true: false);
				//$data[$key]['is_completed']				= (!$invoice_flag) && ($is_material_received == 1) && ($is_approve == 1) && ($value['is_open_po'] != 1) ? true : false;
				$po_date_lr 	= $data[$key]['created_at']->format('Y-m-d H:i:s');
				if ($data[$key]['lr_record_id'] && $data[$key]['lr_record_id'] > 0 && $po_date_lr >= DISPATCH_MIN_DATE) {
					$data[$key]['isDispatch'] = 1;
				} else {
					$data[$key]['isDispatch'] = 0;
				}
				//set message
				$POItemCount 							= VendorPOItem::where('po_id',$po_id)->count();
				$InvoiceItemCount 						= VendorPOInvoiceMaster::invoiceItemCount($po_id);
				$data[$key]['closePOMsg'] 				= ($POItemCount != $InvoiceItemCount) ? trans('message.CLOSE_PO_MSG_WITH_ITEM') : trans('message.CLOSE_PO_MSG');
				$data[$key]['special_approval_po_color_code'] = "";
				$SpecialApprovalPO 	= UserPriceMatrix::GetBotttomToTopLevelUser($created_by);
				$reporting_to_id 		= CompanyUser::where("companyuserid",$created_by)->value('reporting_to');
				
				$SpecialApprovalUser = (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOSpeApproveRight,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				if($SpecialApprovalUser && $reporting_to_id != $user_id && in_array($value['status'], SPECIAL_APPROVAL_PO_COLOR_DISPLAY_FOR_STATUS)){
					$data[$key]['special_approval_po_color_code'] = SPECIAL_APPROVAL_PO_COLOR_CODE;
				}
			}
			if(!$web) {
				$result 				= $data->toArray();
				$result['isDetail']		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOList,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				$result['isAdd'] 		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOCreate,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				$result['isApprove']	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				$result['isDelete'] 	= false;
			} else {
				$result 				= $data;
			}
		}

		return $result;
	}

	/*
	use 	: PO list for web
	Author 	: Hasmukhi
	date	: 16-02-2022
	*/
	public static function poListWeb($request,$user_type,$user_id)
	{
		$data 			= self::po_list($request,$user_type,$user_id);
		$totalRecord 	= self::po_list($request,$user_type,$user_id,1);
		$start 			= ($request->start) ? $request->start : 0;

		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord,
			])
			->addIndexColumn()
			->editColumn('vendor_code',function($row) use ($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					$linktext = '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row->vendor_id)]).'" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.'"><b class="text-sm">'.$row->vendor_code.'</b></a>';
				} else {
					$linktext = '<span title="View Vendor Details" class="view-details text-sm">'.$row->vendor_code.'</span>';
				}
				return $linktext;
			})
			->editColumn('name',function($row) use ($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					if ($row->is_msme_act == 1) {
						$linktext = $row->name.' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
					} else {
						$linktext = $row->name;
					}
				} else {
					$linktext = $row->name;
				}
				return $linktext;
			})
			->editColumn('po_number',function($row) use ($user_type) {
				$tooltipView = '
				<div class="card-body overflow-auto">
					<table class="table table-bordered table-responsive text-wrap" style="background-color:#fff;">
					<thead>
						<th>Item/Service</th>
						<th>HSN/SAC Code</th>
						<th>QTY</th>
						<th>RATE</th>
						<th>UOM</th>
						<th>Gross Amt.</th>
						<th>GST Amt.</th>
						<th>Net Amt.</th>
						</tr></thead>
						<tbody id="contacts_data text-wrap">';
				if(!empty($row->vendor_po_item)){
					foreach ($row->vendor_po_item as $key => $po_item) {
						$tooltipView .= '<tr class="details">
							<td class="text-wrap">'.$po_item->title.'<br><small>'.$po_item->description.'</small></td>
							<td class="text-center">'.$po_item->hsn_code.'</td>
							<td class="text-center">'.$po_item->qty.'</td>
							<td class="text-right">'.$po_item->rate.'</td>
							<td>'.$po_item->uom_name.'</td>
							<td class="text-right">'.$po_item->gross_amount.'</td>
							<td class="text-right">'.number_format($po_item->gst_amount,4).'</td>
							<td class="text-right">'.number_format($po_item->net_amount,4).'</td>
						</tr>';
					}
				}
				$tooltipView .= '</tbody></table></div>';
				$routeVendorPODetail 	= ($user_type == COMPANY_USER_TYPE) ? route('company.users.po.view-po',['id'=>encode($row->id)]) : route('vendor.po.get-by-id',['id'=>encode($row->id)]);
				$linktext = '<div class="tooltips"><a data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeVendorPODetail.'"  data-title="'.__('company::vendor_po.po_no').'# '.$row->po_number.'"><b class="text-sm">'.$row->po_number.'</b></a><span class="tooltiptext">'.$tooltipView.'</span></div>';
				return $linktext;
			})
			->editColumn('discount_amount',function($row) {
				if($row['is_open_po'] == 1){
					return "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='YES'>YES</span>";
				} else {
					return "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='NO'>NO</span>";
				}
			})
			->addColumn('is_approve_btn', function ($row) {
				if ($row['is_approve']==1) {
					return '<span class="badge badge-glow pandding-approval bg-success point-cursor" data-row="'.$row["id"].'">Approve</span>';
				} elseif($row['is_approve']==2) {
					return '<span class="badge badge-glow pandding-approval bg-danger point-cursor" data-row="'.$row["id"].'">Rejected</span>';
				}else{
					return '<span style="cursor:pointer" class="badge badge-glow pandding-approval bg-warning point-cursor" data-row="'.$row["id"].'">Pending</span>';
				}
			})
			->editColumn('cost_type',function($row) {
				$cost_type = "-";
				if (isset($row['cost_type']) && ($row['cost_type'] == CAPEX_PARAMETER)) {
					$cost_type  = "<span class='badge badge-glow bg-primary bg-darken-2' data-toggle='tooltip' title='Capex'>Cex.</span>";
				} else if($row['cost_type'] == OPEX_PARAMETER) {
					$cost_type  = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip' title='Opex'>Oex.</span>";
				}
				return $cost_type;
			})
			->addColumn('status_by',function($row) {
				$status_by = $row->create_by_name;
				if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2) || ($row['is_capex_approve'] == 2)) {
					if ($row['is_checked'] == 2) {
						$status_by = $row->checked_by_name;
					} else if ($row['is_verify'] == 2) {
						$status_by = $row->verified_by_name;
					} else if ($row['is_approve'] == 2) {
						$status_by = $row->approved_by_name;
					}  else if($row['is_capex_approve'] == 2) {
						$status_by = $row->capex_approved_by_name;
					}
				} else if (isset($row['is_capex_approve']) && ($row['is_capex_approve'] == 1)) {
					$status_by = $row->capex_approved_by_name;
				} else if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
					$status_by = $row->approved_by_name;
				} else if( isset($row['is_close']) && $row['is_close'] == 1) {
					$status_by = $row->approved_by_name;
				} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
					$status_by = $row->verified_by_name;
				} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
					$status_by = $row->checked_by_name;
				}
				return $status_by;
			})
			->addColumn('status_at',function($row) {
				$status_at = "-";
				if($row['created_at'] != "0000-00-00 00:00:00" && !empty($row['created_at'])) {
					$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['created_at']));
				}
				if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2) || ($row['is_capex_approve'] == 2)) {
					if ($row['is_checked'] == 2) {
						if($row['checked_at'] != "0000-00-00 00:00:00" && !empty($row['checked_at'])){
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['checked_at']));
						}
					} else if ($row['is_verify'] == 2) {
						if($row['verify_at'] != "0000-00-00 00:00:00" && !empty($row['verify_at'])){
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['verify_at']));
						}
					} else if ($row['is_approve'] == 2) {
						if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])){
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
						}
					} else if ($row['is_capex_approve'] == 2) {
						if($row['capex_approved_at'] != "0000-00-00 00:00:00" && !empty($row['capex_approved_at'])){
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['capex_approved_at']));
						}
					}
				} else if (isset($row['is_capex_approve']) && ($row['is_capex_approve'] == 1)) {
					if($row['capex_approved_at'] != "0000-00-00 00:00:00" && !empty($row['capex_approved_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
					}
				} else if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
					if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
					}
				} else if( isset($row['is_close']) && $row['is_close'] == 1) {
					if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
					}
				} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
					if($row['verify_at'] != "0000-00-00 00:00:00" && !empty($row['verify_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['verify_at']));
					}
				} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
					if($row['checked_at'] != "0000-00-00 00:00:00" && !empty($row['checked_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['checked_at']));
					}
				}
				return $status_at;
			})
			->addColumn('status',function($row) {
				$c_status_name 		= '';
				$status_name = "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
				if (isset($row['is_capex_approve']) && ($row['is_approve'] == 1) && ($row['is_capex_approve'] == 0) && ($row['cost_type'] == CAPEX_PARAMETER)) {
					$c_status_name 	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Capex Approve Pending'>Capex Approve Pending</span>";
				}
				if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2) || ($row['is_capex_approve'] == 2 || $row['is_ho_approve'] == 2)) {
					$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Rejected'>R</span>";
				} else if(isset($row['is_completed']) && $row['is_completed'] == 1){
					$status_name  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Completed'>COM</span>";
				} else if( isset($row['is_close']) && $row['is_close'] == 1) {
					$status_name  	= "<span class='badge badge-glow bg-dark' data-toggle='tooltip' title='Closed'>C</span>";
				} else if( isset($row['status_name']) && $row['status_name'] == 6) {
					$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Expired'>Ex</span>";
				} else if( isset($row['status_name']) && $row['status_name'] == 7) {
					$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Extended'>Extended</span>";
				} else if(isset($row['is_expired']) && $row['is_expired'] == 1 && $row['invoiceGenerateFlag'] != 1){
					$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Expired'>Ex</span>";
				} else if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
					$status_name  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Approved'>A</span>";
				} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
					$status_name  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Verified'>V</span>";
				} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
					$status_name  	= "<span class='badge badge-glow bg-info' data-toggle='tooltip' title='Checked'>CK</span>";
				}
				return $status_name.' '.$c_status_name;
			})
			->addColumn('po_accepted', function ($row) use($user_id, $user_type) {
				$status_name = '';

				if (isset($row['po_accepted']) && ($row['po_accepted'] == 0)) {
					$status_name = "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
				} else if (isset($row['po_accepted']) && ($row['po_accepted'] == 1)) {
					$status_name = "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Accepted'>A</span>";
				} else if (isset($row['po_accepted']) && ($row['po_accepted'] == 2)) {
					$status_name = "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Declined'>R</span>";
				}

				$buttons = '';

				$isRequestForApprovalExists		= VendorAcknowledgementRequest::where('po_id', $row['id'])->where('vendor_id', $row['vendor_id'])->where('status', 0)->exists();
				$isRejectedRequestExists		= VendorAcknowledgementRequest::where('po_id', $row['id'])->where('vendor_id', $row['vendor_id'])->where('status', 2)->exists();
				
				// Role 2063 - Submit Form For Acknowledgement
				$makeACKRequestRight 		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOSubmitACKForm, false, $user_id, $user_type) == PERMISSION_ACCESS_CODE) ? true : false;
				
				if (isset($row['po_accepted']) && !$row['po_accepted'] && !$isRequestForApprovalExists && $makeACKRequestRight)  {
					$buttons .= "<a type='button' href='javascript:void(0)' 
						title='Acknowledge PO Request' 
						data-toggle='tooltip'
						onclick='poAcceptanceAcknowledgementRequest(this)' 
						data-title='PO No. # {$row['po_number']}'
						data-id='" . encode($row['id']) . "' 
						data-vendorId='" . encode($row['vendor_id']) . "'>
						<i class='fa fa-american-sign-language-interpreting'></i>
					</a>";
				}

				// Role 2064 - Approve & Reject Button
				$approveACKRequestRight 		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOApproveACKForm, false, $user_id, $user_type) == PERMISSION_ACCESS_CODE) ? true : false;
				if ((isset($row['po_accepted']) && $row['po_accepted'] != 1) && $isRequestForApprovalExists && $approveACKRequestRight) {
					$buttons .= "<a type='button' href='javascript:void(0)' 
                        title='Acknowledge PO Request Approve &amp; Reject' 
                        data-toggle='tooltip'
                        onclick='poAcceptanceAcknowledgementApproveReject(this)' 
                        data-title='PO No. # {$row['po_number']}'
                        data-id='" . encode($row['id']) . "' 
                        data-vendorId='" . encode($row['vendor_id']) . "'>
                        <i class='fa fa-eject'></i>
                    </a>";
				}
				return $status_name . ' ' . $buttons;
			})
			->addColumn('created_by_name',function ($row) {
				if($row["created_by_type"] == COMPANY_USER_TYPE){
					$created_by_name= CompanyUser::where('companyuserid',$row["created_by"])->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				} else {
					$created_by_name= VendorMaster::where('id',$row["created_by"])->value('name');
				}
				return $created_by_name;
			})
			->addColumn('action', function ($row) use ($user_type,$user_id) {
				$action = ['row' => $row,'user_type' => $user_type,'user_id' => $user_id];
				if($user_type == COMPANY_USER_TYPE){
					return view("company::po.action", $action)->render();
				} else {
					return view("vendor::po.action", $action)->render();
				}
			})
			->rawColumns(['state_country','vendor_code','name','discount_amount','po_accepted','is_approve_btn','status','po_number','next_approver','action','cost_type'])
			->make(true);
	}

	/*
	use 	: Export PO list
	Author 	: Arun
	date	: 08-08-2024
	*/
	public static function export_po_list($request,$user_type=0,$user_id=0,$count=0)
	{
		$companyuserid 	= (isset($request->user->companyuserid) && (!empty($request->user->companyuserid)) ? $request->user->companyuserid : "");
		$group_id 		= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		$start 		= ($request->start) ? $request->start : 0;
		$data 			= self::po_list_query($request,$user_type,$user_id)->orderBy("vendor_po.updated_at","DESC");
		$head_user 		= '';		
		$status_name 	= 0;
		$total_amount 	= 0;
		$result 		= [];
		$limit 			= $data->count();
		$result 		= $data->paginate($limit)->toArray();
		return $result;
	}

	/*
	Use 	: PO Approval
	Date 	: 24 Feb 2022
	Author 	: Hasmukhi
	*/
	public static function approvePO($request,$po_id,$user_id,$user_type,$group_id,$orange_hrms_code="")
	{
		DB::beginTransaction();
		$POData 			= self::find($po_id);
		//$user_id_data 	= UserIdByUserType($user_type);
		//$user_name_data	= UserNameByUserType($user_type);
		$user_id_data 		= $user_id;
		$user_name_data 	= CompanyUser::where('companyuserid',$user_id)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
		$approve_flag 		= (isset($request->approve_flag) && (!empty($request->approve_flag)) ? $request->approve_flag : 0);
		$ho_approve_flag 	= (isset($request->ho_approve_flag) && (!empty($request->ho_approve_flag)) ? $request->ho_approve_flag : 0);
		$verify_flag 		= (isset($request->verify_flag) && (!empty($request->verify_flag)) ? $request->verify_flag : 0);
		$checked_flag 		= (isset($request->checked_flag) && (!empty($request->checked_flag)) ? $request->checked_flag : 0);
		$remark 			= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$cost_type 			= (isset($POData->cost_type) && (!empty($POData->cost_type)) ? $POData->cost_type : 0);
		$is_approve			= (isset($POData->is_approve) && (!empty($POData->is_approve)) ? $POData->is_approve : 0);
		$lr_record_id		= (isset($POData->lr_record_id) && (!empty($POData->lr_record_id)) ? $POData->lr_record_id : 0);
		$status				= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		$po_email			= (isset($POData->po_email) && (!empty($POData->po_email)) ? explode(',', $POData->po_email) : array());
		$po_data_id 		= 0;
		$title 				= '';
		$message 			= '';
		if(!empty($POData)) {
			### NEW LOGIC WHEN PO GENERATE IT CREATE TEMP ID AND AFTER FINAL APPROVAL IT GENERATE WITH NEW PO NUMBER - 25 JULY 2022 #######
			if($status == 1 && $approve_flag == 1) {
				if($cost_type == OPEX_PARAMETER || ($cost_type == CAPEX_PARAMETER && $user_id == CAPEX_USER_ID)) {
					$first_character = mb_substr($POData->po_number, 0, 1);
					if($first_character == 'T') {
						$code_data 			= MasterCodes::getMasterCode(MASTER_CODES_PO);
						$po_number 			= $code_data->prefix.LeadingZero($code_data->code_value+1);
						$POData->po_number 	= $po_number;
						MasterCodes::updateMasterCode(MASTER_CODES_PO,($code_data->code_value+1));
					}
					$POData->status 	= $status;
					$POData->po_date 	= date("Y-m-d H:i:s");
				}
			}
			if($approve_flag == 1) {
				if(($cost_type == CAPEX_PARAMETER) && $user_id == CAPEX_USER_ID) {
					if(!$is_approve) {
						$POData->is_approve 		= $request->status;
						$POData->approved_by 		= $user_id;
						$POData->approve_by_type 	= $user_type;
						$POData->approved_at 		= CURRENTDATETIME();
					}
					if(($is_approve) || $request->status != 2) {
						$POData->is_capex_approve 	= $request->status;
						$POData->capex_approved_by 	= $user_id;
						$POData->capex_approved_at 	= CURRENTDATETIME();
						$POData->stage 				= APPROVER;
						$POData->status 			= $request->status;
						$POData->capex_remark 		= $remark;
					}
					// Added By Raj
					if($user_id == CAPEX_USER_ID) {
						$POData->is_capex_approve 	= $request->status;
						$POData->capex_approved_by 	= $user_id;
						$POData->capex_approved_at 	= CURRENTDATETIME();
						$POData->stage 				= APPROVER;
						$POData->status 			= $request->status;
						$POData->capex_remark 		= $remark;
					}
					// Added By Raj
					if($request->status == 2) {
						$POData->status 		= $request->status;
						$POData->remark 		= $remark;
						$POData->capex_remark 	= $remark;
					}
				} elseif ($cost_type == CAPEX_PARAMETER) {
					$POData->is_approve 		= $request->status;
					$POData->approved_by 		= $user_id;
					$POData->approve_by_type 	= $user_type;
					$POData->approved_at 		= CURRENTDATETIME();
					$POData->remark 			= $remark;
					$POData->status 			= 6;
					$POData->stage 				= APPROVER;
				}
				if($cost_type == OPEX_PARAMETER && (!$is_approve)) {
					$POData->is_approve 		= $request->status;
					$POData->approved_by 		= $user_id;
					$POData->approve_by_type 	= $user_type;
					$POData->approved_at 		= CURRENTDATETIME();
					$POData->remark 			= $remark;
					$POData->status 			= $request->status;
					$POData->stage 				= APPROVER;
				}
			} else if($ho_approve_flag == 1) {
				$POData->is_ho_approve 			= $request->status;
				$POData->ho_approve_by 			= $user_id;
				$POData->ho_approve_at 			= CURRENTDATETIME();
				$POData->remark 				= $remark;
				$POData->stage 					= VERIFIER;
				$POData->status 				= 5;
				if($request->status == 2) {
					$POData->status 		= $request->status;
				}			
			} else if($verify_flag == 1) {
				$POData->is_verify 			= $request->status;
				$POData->verify_by 			= $user_id;
				$POData->verify_at 			= CURRENTDATETIME();
				$POData->stage 				= VERIFIER;
				$POData->status 			= 5;
				$POData->remark 		= $remark;
				if($request->status == 2) {
					$POData->status 		= $request->status;
				}
			} else if($checked_flag ==  1) {
				$POData->is_checked 		= $request->status;
				$POData->checked_by 		= $user_id;
				$POData->checked_at 		= CURRENTDATETIME();
				$POData->stage 				= CHECKER;
				$POData->status 			= 4;
				$POData->remark 		= $remark;
				if($request->status == 2) {
					$POData->status			= $request->status;
				}
			}
			if($POData->save()) {
				############ UPDATE ACTIVITY MATRIX ###############
				$SpecialApprovalUser = (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOSpeApproveRight,true,$user_id,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				if(($approve_flag == 1 && $SpecialApprovalUser == true && $cost_type == OPEX_PARAMETER) || $request->status == 2) {
					UserActivityMatrixMaster::where('record_id',$po_id)->where('record_type',USER_ACTIVITY_MATRIX_PO)->update(['current_active' => 0]);
				} else if ($approve_flag == 1 && $SpecialApprovalUser == true && $cost_type == CAPEX_PARAMETER) {
					UserActivityMatrixMaster::where('record_id',$po_id)->where('record_type',USER_ACTIVITY_MATRIX_PO)->where('activity_stage','!=',5)->update(['current_active' => 0]);
					UserActivityMatrixMaster::where('record_id',$po_id)->where('record_type',USER_ACTIVITY_MATRIX_PO)->where('activity_stage',5)->update(['current_active' => 1]);
				} else {
					UserActivityMatrixMaster::UpdateRecordStatus($po_id,USER_ACTIVITY_MATRIX_PO,$user_id,$status,$user_type);
				}
				############ UPDATE ACTIVITY MATRIX ###############
				$amendItemCount 	= VendorPOItem::where('po_id',$po_id)->where('amend_flag',1)->where('amemded_id','>',0)->count();
				if($amendItemCount > 0) {
					VendorPOItem::where('po_id',$po_id)->where('amend_flag',1)->update(['amend_flag' => 0]);
				}
				$title_cu 		= '';
				$message_cu 	= '';
				$po_data_id 	= $POData->id;
				$poData 		= self::where('id',$po_id)->first();
				$quotation_id 	= $POData->quotation_id;
				if(!empty($poData))
				{
					$vendor_id 			= (isset($poData->vendor_id) && (!empty($poData->vendor_id)) ? $poData->vendor_id : 0);
					$created_by 		= (isset($poData->created_by) && (!empty($poData->created_by)) ? $poData->created_by : 0);
					$net_amount 		= (isset($poData->net_amount) && (!empty($poData->net_amount)) ? $poData->net_amount : 0);
					$checked_by 		= (isset($poData->checked_by) && (!empty($poData->checked_by)) ? $poData->checked_by : 0);
					$verify_by 			= (isset($poData->verify_by) && (!empty($poData->verify_by)) ? $poData->verify_by : 0);
					$po_id 				= (isset($poData->id) && (!empty($poData->id)) ? $poData->id : 0);
					$po_number 			= (isset($poData->po_number) && (!empty($poData->po_number)) ? $poData->po_number : 0);
					$vendor_name		= (!empty($vendor_id) ? VendorMaster::where('id',$vendor_id)->value('name') : "Vendor");
					$mobile 			= (!empty($vendor_id) ? VendorMaster::where('id',$vendor_id)->value('mobile') : "");
					$quotation_number 	= (!empty($quotation_id)) ? QuotationMaster::where("id",$poData->quotation_id)->value('quotation_no') : "";
					$TitleParams		= ["NO" => $po_number];
					$MsgParams			= ["NO" => $po_number,"NAME" => $user_name_data];
					$smsactionid		= (new SendSMSAction)->poAcceptByPartner;
					$sms_text 			= trans('message.ACCEPTANCE_PO_BY_PARTNER',["NAME" => $vendor_name, "NO" => $po_number]);
					$ho_approver_id		= 0;
					if($approve_flag == 1) {
						$notification_action_id = (new PushNotificationAction)->actionPOApproveToVendor;
						$title_cu 				= ($status == 1) ? trans('message.APPROVE_PO_TITLE',$TitleParams) : trans('message.REJECT_PO_TITLE',$TitleParams);
						$message_cu				= ($status == 1) ? trans('message.APPROVE_PO_MESSAGE',$MsgParams) : trans('message.REJECT_PO_MESSAGE',$MsgParams);
						if(!empty($vendor_id) && ($cost_type == CAPEX_PARAMETER) && ($is_approve) && $user_id == CAPEX_USER_ID) { 
							$title_cu 			= ($status == 1) ? trans('message.CAPAX_APPROVE_TITLE',$TitleParams) : trans('message.REJECT_PO_TITLE',$TitleParams);
							$message_cu			= ($status == 1) ? trans('message.CAPAX_APPROVE_MESSAGE',$MsgParams) : trans('message.REJECT_PO_MESSAGE',$MsgParams);
						} else if($cost_type == OPEX_PARAMETER && (!$is_approve)) {
							$title_cu 			= ($status == 1) ? trans('message.APPROVE_PO_TITLE',$TitleParams) : trans('message.REJECT_PO_TITLE',$TitleParams);
							$message_cu			= ($status == 1) ? trans('message.APPROVE_PO_MESSAGE',$MsgParams) : trans('message.REJECT_PO_MESSAGE',$MsgParams);
						}
						$remark 				= ($status == 1) ? "Vendor PO approved" : "Vendor PO rejected";
						if(!empty($vendor_id)) {
							if(!empty($quotation_number) && ($cost_type == CAPEX_PARAMETER) && ($is_approve)) {
								$title 			= trans('message.PO_QUOTATION_APPROVE_TITLE',['PO_NO' => $po_number,"QUOTE_NO"=>$quotation_number]);
								$message 		= trans('message.PO_QUOTATION_APPROVE_MESSAGE',['PO_NO' => $po_number,'NAME' => $user_name_data,"QUOTE_NO"=>$quotation_number]);
								$customeData 	= array("id" => $po_id,"status"=>$notification_action_id);
								PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$po_id,$notification_action_id,"vendor_po",$title,$message,$customeData);
							} else  if($cost_type == OPEX_PARAMETER && (!$is_approve)) {
								$title 			= trans('message.PO_APPROVE_TITLE',['PO_NO' => $po_number]);
								$message 		= trans('message.PO_APPROVE_MESSAGE',['PO_NO' => $po_number,'NAME' => $user_name_data]);
								$customeData 	= array("id" => $po_id,"status"=>$notification_action_id);
								PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$po_id,$notification_action_id,"vendor_po",$title,$message,$customeData);
							}
						}
						if(isset($request->status) && ($request->status == 1)) {
							if($cost_type == OPEX_PARAMETER || ($cost_type == CAPEX_PARAMETER && $user_id == CAPEX_USER_ID)){
								SendSMS::sendMessage($vendor_id, $smsactionid,  $mobile, VENDOR_TYPE, ACCEPTANCE_PO_BY_PARTNER,NULL, NULL, $sms_text);
							}
						}
						if($status == IS_APPROVE && (($cost_type == OPEX_PARAMETER && (!$is_approve)) || (($cost_type == CAPEX_PARAMETER) && $user_id == CAPEX_USER_ID))) {
							if(!empty($po_email)){
								$poCareator = '';
								if (!empty($created_by)) {
									$poCareator = CompanyUser::where('companyuserid',$created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
								}
								/*------------------PDf Generate ------------*/
								$data 			= self::GeneratePOPdf($po_id);
								$pdf        	= PDF::loadView('company::pdf.po',compact('data'));
								$pdf->setPaper("A4", "potrait");
								// $filename  		= date("Y-m-d")."_".time().".pdf";
								// $filename  		= "PO-". $po_number. "-" .$data->name."-Nepra Resource Management Pvt ltd.pdf";
								$filename  		= $po_number. "-Nepra Resource Management Pvt ltd.pdf";
								$pdf->render();
								$file = $pdf->output();
								file_put_contents($filename, $file);	

								/** ADDED BY KALPAK DUE TO ISSUE IN EMAIL SENDING */
								try {
									$FromEmail['Email'] = env("MAIL_FROM_ADDRESS");
									$FromEmail['Name'] 	= env("MAIL_FROM_NAME");
									$Subject 			= "Purchase Order - #".$po_number." : Nepra Resource Management Pvt.ltd";
									$sendEmail      	= Mail::send("company::emails.po_approve",array("PO_NO"=>$po_number,"USER_NAME"=>$poCareator), function ($message) use ($po_email,$FromEmail,$Subject,$filename) {
										$message->from($FromEmail['Email'], $FromEmail['Name']);
										$message->to($po_email);
										$message->subject($Subject);
										$message->attach($filename);
									});
								} catch (Exception $e) {
									\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
								}
								/** ADDED BY KALPAK DUE TO ISSUE IN EMAIL SENDING */
								if (file_exists(public_path($filename))){
         							unlink(public_path($filename));
         						}
							}
						}
						SaveCompanyActionLog((new CompanyLog)->actionVendorPOApprove,$po_id,$remark,"vendor_po",$user_id_data,$user_name_data);
					} else  if($ho_approve_flag == 1) {
						$notification_action_id = (new PushNotificationAction)->actionPOApproveToVendor;
						$title_cu				= ($status == 1) ? trans('message.HO_APPROVE_PO_TITLE',$TitleParams) : trans('message.REJECT_PO_TITLE',$TitleParams);
						$message_cu				= ($status == 1) ? trans('message.HO_APPROVE_PO_MESSAGE',$MsgParams) : trans('message.REJECT_PO_MESSAGE',$MsgParams);
						$remark 				= ($status == 1) ? "Vendor PO verified" : "Vendor PO rejected";
						
						SaveCompanyActionLog((new CompanyLog)->actionVendorPOApprove,$po_id,$remark,"vendor_po",$user_id_data,$user_name_data);
					} else  if($verify_flag == 1) {
						$notification_action_id = (new PushNotificationAction)->actionPOApproveToVendor;
						$title_cu				= ($status == 1) ? trans('message.APPROVE_VERIFY_PO_TITLE',$TitleParams) : trans('message.REJECT_PO_TITLE',$TitleParams);
						$message_cu				= ($status == 1) ? trans('message.APPROVE_VERIFY_PO_MESSAGE',$MsgParams) : trans('message.REJECT_PO_MESSAGE',$MsgParams);
						$remark 				= ($status == 1) ? "Vendor PO verified" : "Vendor PO rejected";
						
						SaveCompanyActionLog((new CompanyLog)->actionVendorPOApprove,$po_id,$remark,"vendor_po",$user_id_data,$user_name_data);
					} else if($checked_flag ==  1) {
						$notification_action_id = (new PushNotificationAction)->actionPOApproveToVendor;
						$title_cu				= ($status == 1) ? trans('message.APPROVE_CHECK_PO_TITLE',$TitleParams) : trans('message.REJECT_PO_TITLE',$TitleParams);
						$message_cu				= ($status == 1) ? trans('message.APPROVE_CHECK_PO_MESSAGE',$MsgParams) : trans('message.REJECT_PO_MESSAGE',$MsgParams);
						
						$remark 				= ($status == 1) ? "Vendor PO checked" : "Vendor PO rejected";
						SaveCompanyActionLog((new CompanyLog)->actionVendorPOChecked,$po_id,$remark,"vendor_po",$user_id_data,$user_name_data);
						$is_department_ho_approve 	= self::checkHoApprovalDepartment($po_id);
						if(!empty($is_department_ho_approve) && $is_department_ho_approve > 0) {
							$department_id 		= CompanyUser::where('companyuserid',$created_by)->value('department_id');
							$ho_approver_data 	= CompanyGroupRightsTransaction::getHoApproverId((new CompanyTransaction)->TrnHOApprovalRights,$department_id);
							$ho_approver_id 	= (isset($ho_approver_data->companyuserid) && (!empty($ho_approver_data->companyuserid)) ? $ho_approver_data->companyuserid : 0);
							if(!empty($ho_approver_id) && $ho_approver_id > 0){
								$customeData 	= array("id" => $po_id,"status"=>$notification_action_id);
								PushNotification::sendPushNotificationToUser($user_id,$ho_approver_id,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$po_id,$notification_action_id,"vendor_po",$title_cu,$message_cu,$customeData);
							}
						}
					}

					############# SEND PUSH NOTIFICATION ######
					$notification_action_id = (new PushNotificationAction)->actionPOApproveToVendor;
					$customeData 			= array("id" => $po_id,"status"=>$notification_action_id);
					$PushData 				= UserPriceMatrix::GetLevelWiseMatrixList($created_by,$net_amount);
					ksort($PushData);
					if(!empty($PushData)){
						$notify_flag = 0;
						foreach($PushData as $key => $value){
							if($status == 1 && $ho_approver_id == 0){
								if($value == $user_id){
									$notify_flag = 1;
								}
								if($value != $user_id){
									if($notify_flag == 1){
										PushNotification::sendPushNotificationToUser($user_id,$value,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$po_id,$notification_action_id,"vendor_po",$title_cu,$message_cu,$customeData);
										$notify_flag = 0;
									}
								}
							}
							if($value == $created_by){
								PushNotification::sendPushNotificationToUser($user_id,$created_by,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$po_id,$notification_action_id,"vendor_po",$title_cu,$message_cu,$customeData);
							}
						}
						if($ho_approve_flag == 1) {
							$hoNotificationTo = (isset($PushData[3]) && !empty($PushData[3])) ? $PushData[3] : $PushData[4];
							PushNotification::sendPushNotificationToUser($user_id,$hoNotificationTo,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$po_id,$notification_action_id,"vendor_po",$title_cu,$message_cu,$customeData);
						}
					}
					if($cost_type == CAPEX_PARAMETER){
						$cost_type_user	= UserPriceMatrix::GetTypeWisePriceMatrixUser("",CAPEX_USER_ID);
						if($approve_flag == 1) {
							if(!empty($cost_type_user)){
								if(CAPEX_USER_ID != $user_id){
									PushNotification::sendPushNotificationToUser($user_id,CAPEX_USER_ID,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$po_id,$notification_action_id,"vendor_po",$title_cu,$message_cu,$customeData);
								}
							}
						}
					}
					############# SEND PUSH NOTIFICATION ######

					/*-------------- CAll LR API on approve or reject -----------------*/
					if(!empty($lr_record_id) && $lr_record_id > 0 && ($approve_flag == 1 || $verify_flag == 1 || $checked_flag ==  1)){
						if($approve_flag == 1){
							$status = $request->status;
						} else if ($verify_flag == 1){
							$status = 3;
						} else if ($checked_flag ==  1){
							$status = 4;
						}

						if(!empty($orange_hrms_code)) {
							$loginRequest = array("username"=>$orange_hrms_code,"from_bams"=>1);
						} else {
							$loginRequest = array("username"=>$request->user()->orange_hrms_code,"from_bams"=>1);
						}
						$loginData = self::lrlogin($loginRequest);

						if(isset($loginData->data->token) && !empty($loginData->data->token)){

							$authorization = "authorization: Bearer ".$loginData->data->token;
							$postRequest = array("po_number"=>$po_number,"lr_record_id"=>$lr_record_id,"status"=>$status);
							$res = self::lrUpdatePOStatus($postRequest,$authorization);
							if((isset($res->code) && $res->code == 200) && (isset($res->data) && $res->data == 1)){
								self::where('id',$po_id)->update(['sync_lr_status' => 1]);
							}
						} else {
							
							DB::table('pending_po_in_lr')->insert([
								'lr_record_id' => $lr_record_id,
								'po_number' => $po_number,
								'status' => $status,
								'vendor_po_id' => $POData->id,
								'company_user_id' => $request->user()->companyuserid,
								'created_at' => date('Y-m-d H:i:s'),
								'updated_at' => date('Y-m-d H:i:s'),
							]);

						}
					}
					/*-----------------------------------------------------------------*/
				}
			}
			DB::commit();
		}
		return $po_data_id;
	}

	/*
	Use 	: getById
	Date 	: 02 March 2022
	Author 	: Hasmukhi
	*/
	public static function getById($request,$user_type=0,$user_id=0,$po_id=0,$fromPDFGeneration=false)
	{
		$result 				= [];
		$vendor_po_item 		= [];
		$vendor_po_document 	= [];
		$status_name 			= 0;
		$adv_amount 			= 0;
		$adv_per_amount			= 0;
		$total_amount 			= 0;
		$data 					= self::po_list_query($request,$user_type,$user_id,$fromPDFGeneration);
		$invoice_data 			= VendorPOInvoiceMaster::where('po_id',$po_id)->get();
		$invoice_id 			= VendorPOInvoiceMaster::where('po_id',$po_id)->value('id');
		$data 					= $data->first();
		$po_date_lr 			= $data['created_at']->format('Y-m-d H:i:s');
		if($data['lr_record_id'] > 0 && $po_date_lr >= DISPATCH_MIN_DATE) {
			$existingDispatch 	= VendorDispatch::select(DB::raw("group_concat(Dispatch_ID) as Dispatch_IDs"))->where('po_id',$po_id)->first();
			
			if (isset($data['creater_status']) && $data['creater_status'] == 'I' && !empty($data['creater_assign_to'])) {
				$assign_user_orange_code = CompanyUser::where('companyuserid',$data['creater_assign_to'])->value('orange_hrms_code');
				$data['dispachData'] 	= VendorDispatch::getDispatchData($assign_user_orange_code,$data['id'],$existingDispatch->Dispatch_IDs);
			} else {
				$data['dispachData'] 	= VendorDispatch::getDispatchData($data['orange_hrms_code'],$data['id'],$existingDispatch->Dispatch_IDs);
			}
			
			if(!empty($data['dispachData'])) {
				foreach ($data['dispachData'] as $dispatch) {
					if($dispatch->vehicle_cost_type == PER_TONNE_ACTUAL_CAPACITY) {
						$dispatch->qty = $dispatch->Dispatch_Qty;
					} else {
						$dispatch->qty = '1';
					}
				}
			}
			$data['transporter_qty_editable'] = TRANSPORTER_INVOICE_QTY_EDITABLE;
		}
		$branch_type 			= (isset($data->branch_type) && (!empty($data->branch_type)) ? $data->branch_type : 0);
		$group_id 				= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : 0);
		$branch_id 				= (isset($data->branch_id) && (!empty($data->branch_id)) ? $data->branch_id : 0);
		$vendor_id 				= (isset($data->vendor_id) && (!empty($data->vendor_id)) ? $data->vendor_id : 0);
		
		$is_invoice_generated	= (isset($data->is_invoice_generated) ? $data->is_invoice_generated : 0);
		$quotation_no 			= (isset($data->quotation_no) && (!empty($data->quotation_no)) ? $data->quotation_no : "");
		$cost_type 				= (isset($data->cost_type) && (!empty($data->cost_type)) ? $data->cost_type : "");
		$quotation_id 			= (isset($data->quotation_id) && (!empty($data->quotation_id)) ? $data->quotation_id : 0);
		$requisition_no 		= (isset($data->requisition_no) && (!empty($data->requisition_no)) ? $data->requisition_no : "");
		$requisition_id 		= (isset($data->requisition_id) && (!empty($data->requisition_id)) ? $data->requisition_id : 0);
		$requisition_title	 	= (isset($data->requisition_title) && (!empty($data->requisition_title)) ? $data->requisition_title : "");
		$created_at 			= (isset($data->created_at) && (!empty($data->created_at)) ? date('Y-m-d',strtotime($data->created_at)) : "");
		$approve_date 			= (isset($data->approved_at) && (!empty($data->approved_at)) ? date('Y-m-d',strtotime($data->approved_at)) : "");
		$is_approve 			= (isset($data->is_approve) ? $data->is_approve : 0);
		$created_by_name 		= (isset($data->create_by_name) && (!empty($data->create_by_name)) ? $data->create_by_name : "");
		$approved_by_name 		= (isset($data->approved_by_name) && (!empty($data->approved_by_name)) ? $data->approved_by_name : "");
		$checked_by_name 		= (isset($data->checked_by_name) && (!empty($data->checked_by_name)) ? $data->checked_by_name : "");
		$verified_by_name 		= (isset($data->verified_by_name) && (!empty($data->verified_by_name)) ? $data->verified_by_name : "");
		$capex_approved_by_name = (isset($data->capex_approved_by_name) && (!empty($data->capex_approved_by_name)) ? $data->capex_approved_by_name : "");
		$is_PO_approve 			= (isset($data->is_approve) && (!empty($data->is_approve)) ? $data->is_approve : "");
		$advance_in_amount 		= (isset($data->advance_in_amount) && (!empty($data->advance_in_amount)) ? $data->advance_in_amount : 0);
		$advance_amount 		= (isset($data->advance_amount) && (!empty($data->advance_amount)) ? $data->advance_amount : 0);
		$net_amount 			= (isset($data->net_amount) && (!empty($data->net_amount)) ? $data->net_amount : 0);
		$advance_type 			= (isset($data->advance_type) && (!empty($data->advance_type)) ? $data->advance_type : 0);
		$terms_condition 		= (isset($data->terms_condition) && (!empty($data->terms_condition)) ? $data->terms_condition : "");
		$po_expiry 				= (isset($data->po_expiry) && (!empty($data->po_expiry)) ? $data->po_expiry : "");
		$is_completed 				= (isset($data->is_completed) && (!empty($data->is_completed)) ? $data->is_completed : 0);
		$rcm_applicable 		= (isset($data->rcm_applicable) && (!empty($data->rcm_applicable)) ? $data->rcm_applicable : 0);
		$is_open_po 			= (isset($data->is_open_po) && (!empty($data->is_open_po)) ? $data->is_open_po : 0);
		$is_msme_act 			= (isset($data->is_msme_act) && (!empty($data->is_msme_act)) ? $data->is_msme_act : 0);
		$isInvCapexApproveRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOCapaexApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		$isPOApproveRight		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		$isPOVerifyRight		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOVerify,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		$isPOCheckRight			= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOCheck,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
		if($advance_type == PERCENTAGE_PARAMETER) {
			$adv_per_amount		= $advance_amount;
		}
		$total_amount 			= $net_amount - $advance_amount;
		$invoice_flag 			= false;
		$head_user 				= '';
		$same_state_flag 		= 0;
		$created_by_type		= (isset($data->created_by_type) && (!empty($data->created_by_type)) ? $data->created_by_type : 0);
		$created_by 			= (isset($data->created_by) && (!empty($data->created_by)) ? $data->created_by : 0);
		$request->merge(["price_limit" => $net_amount]);
		$PriceMatrix 			= UserPriceMatrix::UserPriceMatrixDataByType($request,$user_type,$user_id);
		$PriceMatrix 			= UserPriceMatrix::getUserPriceMatrixData($request,$user_type,$user_id);
		//$UserLevelData 		= CompanyUser::getUserLevelWiseData($user_id);
		$approve_flag 			= $PriceMatrix["approve_flag"];
		$verify_flag 			= $PriceMatrix["verify_flag"];
		$checked_flag 			= $PriceMatrix["check_flag"];
		$data['invoice_id']		= $invoice_id;
		############ LOGIC TO DISPLAY BUTTON IN VENDOR PO ############
		$approve_flag 			= 0;
		$verify_flag 			= 0;
		$checked_flag 			= 0;
		$cost_type_user_id 		= UserPriceMatrix::GetTypeWisePriceMatrixUserID("",$user_id);
		########### PRINT INVOICE NUMBER RELETED TO PO ###########
		$data['invoice_num_url'] 		= "";
		$invoice_numbers_array 			= array();
		if(!empty($invoice_data)){
			foreach($invoice_data as $key => $value){
				$routeName = ($user_type == COMPANY_USER_TYPE) ? route("company.po.invoice.detail",["id"=>encode($value["id"])]) : route("vendor.po.invoice.detail",["id"=>encode($value["id"])]);
				$invoice_numbers_array[] = "<a title='View Invoice Details' href=".$routeName." target='_blank' data-toggle='tooltip' class='text-primary view-details text-sm p-1'><b class='text-sm'>".$value->invoice_reference_no."</b></a>";
			}
			$data['invoice_num_url'] = implode(" ",$invoice_numbers_array);
		}
		########### PRINT INVOICE NUMBER RELETED TO PO ###########
		if(!empty($data)){
			############ LOGIC TO DISPLAY BUTTON IN VENDOR PO ############
			$MatrixData = UserPriceMatrix::GetLevelWiseMatrixList($created_by,$net_amount);
			foreach($MatrixData as $key=>$value) {
				$assign_to = CompanyUser::where("companyuserid",$value)->value('assign_to');
				$MatrixData[$key] = array($value,$assign_to);
			}
			if(!empty($MatrixData)){
				foreach($MatrixData as $mat_key => $mat_val){
					if($data->approved_by == 0 && isset($MatrixData[4]) && in_array($user_id, $MatrixData[4]) && $data->status_name != 2){
						if(count($MatrixData) > 2 && $data->verify_by > 0 && $data->approved_by == 0){
							$approve_flag = 1;
						}elseif(count($MatrixData) <= 2 && $data->approved_by == 0){
							$approve_flag = 1;
						}
					}elseif($user_id == $cost_type_user_id && $cost_type == CAPEX_PARAMETER && $data->is_approve == 1 && !empty($data->approved_by) && $data->capex_approved_by == 0 && $data->status_name != 2){
						$approve_flag = 1;
					}
					if($data->checked_by == 0 && isset($MatrixData[2]) && in_array($user_id, $MatrixData[2]) && count($MatrixData) > 2 && $data->verify_by == 0 && $data->approved_by == 0 && $data->status_name != 2){
						$checked_flag = 1;
					}
					if($data->verify_by == 0 &&  isset($MatrixData[3]) && in_array($user_id, $MatrixData[3]) &&  count($MatrixData) == 3 && $data->approved_by == 0 && $data->status_name != 2){
						$verify_flag = 1;
					}elseif($data->verify_by == 0 &&  isset($MatrixData[3]) && in_array($user_id, $MatrixData[3]) && $data->checked_by > 0 && count($MatrixData) > 2 && $data->approved_by == 0 && $data->status_name != 2){
						$verify_flag = 1;
					}
				}
			}
			/*-------------------------- Approver matrix list ------------------------*/
			$ho_approve_flag = self::checkHoApproval($po_id,$user_id,$group_id,$MatrixData);
			if($user_type == COMPANY_USER_TYPE) {
				$approverMatrixNameData = UserPriceMatrix::GetLevelWiseMatrixListName($created_by,$net_amount,$cost_type);
				$approverMatrixData 	= array();
				$is_department_ho_approve 		= self::checkHoApprovalDepartment($po_id);
				foreach ($approverMatrixNameData as $matrix) {
					if($matrix['level'] == 1){
						$matrix['action_time'] 	= INDIAN_DATE_TIME($data->created_at);
						$matrix['time_diff'] 	= '';
						$matrix['status']		= IS_APPROVE;
						if (!empty($data->created_by)) {
							$matrix['name'] 		= CompanyUser::where('companyuserid',$data->created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
						}
					} elseif ($matrix['level'] == 2) {
						$matrix['action_time'] 	= INDIAN_DATE_TIME($data->checked_at);
						$matrix['time_diff'] 	= DIFF_IN_DAYS($data->created_at,$data->checked_at);
						$matrix['status']		= $data->is_checked;
						if (!empty($data->checked_by)) {
							$matrix['name'] 		= CompanyUser::where('companyuserid',$data->checked_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
						}
					} elseif ($matrix['level'] == 3) {
						if((!isset($MatrixData[2]) || empty($MatrixData[2])) && !empty($data->checked_by)){
							$checkedArray['level']		= 2;
							$checkedArray['name']		= CompanyUser::where('companyuserid',$data->checked_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
							$checkedArray['action_time'] = INDIAN_DATE_TIME($data->checked_at);
							$checkedArray['time_diff'] 	= DIFF_IN_DAYS($data->created_at,$data->checked_at);
							$checkedArray['status']		= $data->is_checked;
							array_push($approverMatrixData,$checkedArray);
						}
						if ($is_department_ho_approve > 0) {
							if(!empty($data->is_ho_approve)) {
								$ho_verification_name 	= CompanyUser::where('companyuserid',$data->ho_approve_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
								$ho_approval_diff 		= "";
								if(!empty($data->checked_at)){
									$ho_approval_diff 	= DIFF_IN_DAYS($data->checked_at,$data->ho_approve_at);
								} else {
									$ho_approval_diff 	= DIFF_IN_DAYS($data->created_at,$data->ho_approve_at);
								}
							} else {
								$ho_verification_name 	= "";
								$ho_approval_diff 		= "";
							}
							$lastArrayKeyData 		= array();
							$SecondlastArrayKeyData = array();
							$HoArray['action_time'] = INDIAN_DATE_TIME($data->ho_approve_at);
							$HoArray['time_diff'] 	= $ho_approval_diff;
							$HoArray['status']		= $data->is_ho_approve;
							$HoArray['level']		= 6;
							$HoArray['name']		= (!empty($ho_verification_name)) ? $ho_verification_name : HO_EMPTY_NAME;
							array_push($approverMatrixData,$HoArray);
						}
						$matrix['action_time'] 	= INDIAN_DATE_TIME($data->verify_at);
						if(!empty($data->ho_approve_at)){
							$matrix['time_diff'] 	= DIFF_IN_DAYS($data->ho_approve_at,$data->verify_at);
						} elseif(!empty($data->checked_at)){
							$matrix['time_diff'] 	= DIFF_IN_DAYS($data->checked_at,$data->verify_at);
						} else {
							$matrix['time_diff'] 	= DIFF_IN_DAYS($data->created_at,$data->verify_at);
						}
						if (!empty($data->verify_by)) {
							$matrix['name'] 		= CompanyUser::where('companyuserid',$data->verify_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
						}
						$matrix['status']		= $data->is_verify;
					} elseif ($matrix['level'] == 4) {
						if((!isset($MatrixData[3]) || empty($MatrixData[3])) && !empty($data->checked_by)){
							$checkedArray['level']		= 2;
							$checkedArray['name']		= CompanyUser::where('companyuserid',$data->checked_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
							$checkedArray['action_time'] = INDIAN_DATE_TIME($data->checked_at);
							$checkedArray['time_diff'] 	= DIFF_IN_DAYS($data->created_at,$data->checked_at);
							$checkedArray['status']		= $data->is_checked;
							array_push($approverMatrixData,$checkedArray);
						}
						if ($is_department_ho_approve > 0 && count($MatrixData) == 2) {
							if(!empty($data->is_ho_approve)) {
								$ho_verification_name 	= CompanyUser::where('companyuserid',$data->ho_approve_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
								$ho_approval_diff 		= "";
								if(!empty($data->checked_at)){
									$ho_approval_diff 	= DIFF_IN_DAYS($data->checked_at,$data->ho_approve_at);
								} else {
									$ho_approval_diff 	= DIFF_IN_DAYS($data->created_at,$data->ho_approve_at);
								}
							} else {
								$ho_verification_name 	= "";
								$ho_approval_diff 		= "";
							}
							$lastArrayKeyData 		= array();
							$SecondlastArrayKeyData = array();
							$HoArray['action_time'] = INDIAN_DATE_TIME($data->ho_approve_at);
							$HoArray['time_diff'] 	= $ho_approval_diff;
							$HoArray['status']		= $data->is_ho_approve;
							$HoArray['level']		= 6;
							$HoArray['name']		= (!empty($ho_verification_name)) ? $ho_verification_name : HO_EMPTY_NAME;
							array_push($approverMatrixData,$HoArray);
						}
						if((!isset($MatrixData[3]) || empty($MatrixData[3])) && !empty($data->verify_by)){
							$verifiedArray['level']		= 3;
							$verifiedArray['name']		= CompanyUser::where('companyuserid',$data->verify_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
							$verifiedArray['action_time'] = INDIAN_DATE_TIME($data->checked_at);
							if(!empty($data->ho_approve_at)){
								$verifiedArray['time_diff'] 	= DIFF_IN_DAYS($data->ho_approve_at,$data->verify_at);
							} elseif(!empty($data->checked_at)){
								$verifiedArray['time_diff'] 	= DIFF_IN_DAYS($data->checked_at,$data->verify_at);
							} else {
								$verifiedArray['time_diff'] 	= DIFF_IN_DAYS($data->created_at,$data->verify_at);
							}
							$verifiedArray['status']		= $data->is_verify;
							array_push($approverMatrixData,$verifiedArray);
						}
						$matrix['action_time'] 	= INDIAN_DATE_TIME($data->approved_at);
						if(!empty($data->verify_at)){
							$matrix['time_diff'] 	= DIFF_IN_DAYS($data->verify_at,$data->approve_at);
						} else {
							$matrix['time_diff'] 	= DIFF_IN_DAYS($data->created_at,$data->approve_at);
						}
						if(!empty($data->approved_by)) {
							$result = CompanyUser::where("companyuserid",$data->approved_by)->first([\DB::raw("CONCAT(firstname,' ',lastname) as name"),'assign_to']);
							$matrix['name']  		= $result->name;

							if(!empty($result->assign_to)) {
								$assigned_name  = CompanyUser::where("companyuserid",$result->assign_to)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
								$matrix['name'] = $result->name.' / '.$assigned_name;
							}
						}
						$matrix['time_diff'] 	= DIFF_IN_DAYS($data->verify_at,$data->approved_at);
						$matrix['status']		= $data->is_approve;
					} elseif ($matrix['level'] == 5) {
						$matrix['action_time'] 	= INDIAN_DATE_TIME($data->capex_approved_at);
						$matrix['time_diff'] 	= DIFF_IN_DAYS($data->approved_at,$data->capex_approved_at);
						$matrix['status']		= $data->is_capex_approve;
					}
					array_push($approverMatrixData, $matrix);
				}
				$data['approverMatrixData'] 	= $approverMatrixData;
				$data['approverMatrixCount'] 	= (isset($approverMatrixData) ? count($approverMatrixData):0);
			}
			$data['turn_around_time'] 		= (!empty($data['created_at']) && !empty($data['approve_at'])) ? DIFF_IN_DAYS($data['created_at'],$data['approve_at']) : "";
			/*------------------------------------------------------------------------*/
			$total_inv_adv_amt_data			= VendorPOInvoiceMaster::select(DB::RAW('SUM(advance_amount) as total_invoice_advance_amount'))->where('po_id',$po_id)->where('status','!=',2)->first();

			$data["ho_approve_flag"] 		= ($ho_approve_flag == 1) ? $ho_approve_flag : 0;
			$approve_flag 					= ($ho_approve_flag == 2 || $ho_approve_flag == 1) ? 0: $approve_flag;
			$verify_flag 					= ($ho_approve_flag == 2 || $ho_approve_flag == 1) ? 0: $verify_flag;
			$data["approve_flag"] 			= $approve_flag;
			$data['verify_flag'] 			= $verify_flag;
			$data['check_flag'] 			= $checked_flag;
			############ LOGIC TO DISPLAY BUTTON IN VENDOR PO ############
			$data['verify_by_name'] 		= $verified_by_name;
			$data["create_by_name"] 		= (isset($created_by_name) && !empty($created_by_name)) ? $created_by_name : '';
			$data['approve_by_name']		= $approved_by_name;
			$data['checked_by_name']		= $checked_by_name;
			$data['verify_by_name'] 		= $verified_by_name;
			$data['capex_approved_by_name'] = $capex_approved_by_name;
			$data['total_adv_amt']			= (isset($total_inv_adv_amt_data->total_invoice_advance_amount) && (!empty($total_inv_adv_amt_data->total_invoice_advance_amount))) ? $total_inv_adv_amt_data->total_invoice_advance_amount : 0;
			$data['remaining_adv_amount'] = $advance_amount - $data['total_adv_amt'];
			$vendor_po_item 	= VendorPOItem::select('vendor_po_item.*','PM.title','PM.description as product_description','PM.is_approve as item_is_approve',
														'PM.cgst as product_cgst','PM.sgst as product_sgst','PM.igst as product_igst',
														'CP.para_value as uom_name',
													DB::raw("RemainInvoiceQty(vendor_po_item.item_id,vendor_po_item.po_id) as remain_qty"))
									->leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
									->leftjoin('company_parameter as CP','CP.para_id','vendor_po_item.uom')
									->where('vendor_po_item.po_id',$po_id)
									->get();
			if(!empty($vendor_po_item))
			{
				foreach($vendor_po_item as $vpi_key=>$vpi_value)
				{
					$cgst_amount								= (isset($vpi_value->cgst_amount) && (!empty($vpi_value->cgst_amount)) ? $vpi_value->cgst_amount : 0);
					$sgst_amount								= (isset($vpi_value->sgst_amount) && (!empty($vpi_value->sgst_amount)) ? $vpi_value->sgst_amount : 0);
					$igst_amount								= (isset($vpi_value->igst_amount) && (!empty($vpi_value->igst_amount)) ? $vpi_value->igst_amount : 0);
					$gst_amount									= (isset($vpi_value->gst_amount) && (!empty($vpi_value->gst_amount)) ? $vpi_value->gst_amount : 0);
					$gross_amount								= (isset($vpi_value->gross_amount) && (!empty($vpi_value->gross_amount)) ? $vpi_value->gross_amount : 0);
					$net_amount									= (isset($vpi_value->net_amount) && (!empty($vpi_value->net_amount)) ? $vpi_value->net_amount : 0);
					$qty										= (isset($vpi_value->qty) && (!empty($vpi_value->qty)) ? $vpi_value->qty : 0);
					$remain_qty									= (isset($vpi_value->remain_qty) && (!empty($vpi_value->remain_qty)) ? $vpi_value->remain_qty : 0);
					$rate										= (isset($vpi_value->rate) && (!empty($vpi_value->rate)) ? $vpi_value->rate : 0);
					$cgst										= (isset($vpi_value->cgst) && (!empty($vpi_value->cgst)) ? $vpi_value->cgst : 0);
					$sgst										= (isset($vpi_value->sgst) && (!empty($vpi_value->sgst)) ? $vpi_value->sgst : 0);
					$igst										= (isset($vpi_value->igst) && (!empty($vpi_value->igst)) ? $vpi_value->igst : 0);
					$same_state_flag							= (isset($vpi_value->same_state_flag) && (!empty($vpi_value->same_state_flag)) ? $vpi_value->same_state_flag : 0);
					$item_is_approve							= (isset($vpi_value->item_is_approve) ? $vpi_value->item_is_approve : "0");
					$description								= (isset($vpi_value->description) && (!empty($vpi_value->description)) ? $vpi_value->description : '');
					$vendor_po_item[$vpi_key]["cgst_title"] 	= "CGST";
					$vendor_po_item[$vpi_key]["sgst_title"] 	= "SGST";
					$vendor_po_item[$vpi_key]["igst_title"] 	= "IGST";
					$vendor_po_item[$vpi_key]["cgst_amount"] 	= $cgst_amount;
					$vendor_po_item[$vpi_key]["sgst_amount"] 	= $sgst_amount;
					$vendor_po_item[$vpi_key]["igst_amount"] 	= $igst_amount;
					$vendor_po_item[$vpi_key]["gst_amount"] 	= $gst_amount;
					$vendor_po_item[$vpi_key]["gross_amount"] 	= $gross_amount;
					$vendor_po_item[$vpi_key]["net_amount"] 	= $net_amount;
					$vendor_po_item[$vpi_key]["qty"] 			= $remain_qty;
					$vendor_po_item[$vpi_key]["po_qty"] 		= $qty;
					$poQtyQuery 								= PoGrnMaster::select(DB::raw("SUM(po_grn_items.received_qty) as received_qty"))->leftjoin('po_grn_items','po_grn_items.grn_id','po_grn_master.id')->where("po_grn_master.po_id",$po_id)->where("po_grn_items.po_item_id",$vpi_value->id)->groupBy('po_id')->get();

					$po_used_qty = (isset($poQtyQuery[0]->received_qty) && $poQtyQuery[0]->received_qty > 0) ? $poQtyQuery[0]->received_qty : 0;
					$vendor_po_item[$vpi_key]["grn_remain_qty"] = ($qty - $po_used_qty);
					if(isset($quotation_id) && !empty($quotation_id)){
						$quoteQuery = QuotationItemDetail::where("quotation_id",$quotation_id);
						if(isset($vpi_value->temp_item_id) && $vpi_value->temp_item_id > 0){
							$quoteQuery = $quoteQuery->where("temp_item_id",$vpi_value->temp_item_id);
						} elseif(isset($vpi_value->item_id) && !empty($vpi_value->item_id)){
							$quoteQuery = $quoteQuery->where("item_id",$vpi_value->item_id);
						}
						$vendor_po_item[$vpi_key]["quotation_qty"] = $quoteQuery->value('qty');
					}
					$vendor_po_item[$vpi_key]["rate"] 			= $rate;
					$vendor_po_item[$vpi_key]["cgst"] 			= $cgst;
					$vendor_po_item[$vpi_key]["sgst"] 			= $sgst;
					$vendor_po_item[$vpi_key]["igst"] 			= $igst;
					$vendor_po_item[$vpi_key]["is_approve"] 	= $item_is_approve;
					$vendor_po_item[$vpi_key]["description"] 	= $description;
					if($remain_qty > 0){
						$invoice_flag 	= true;
					}
				}
			}
			$data['isItemDetail']		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnItemList,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$data['isItemAdd'] 			= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnItemCreate,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$data['isItemApprove']		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnItemApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$data['isItemDelete'] 		= false;
			$vendor_po_document			= VendorPODocument::where('po_id',$po_id)->get();
			foreach($vendor_po_document as $vd_key=>$vd_value) {
				$vendor_po_document[$vd_key]['document_url'] = (isset($vd_value->document) && (!empty($vd_value->document)) ? MediaMaster::getMediaFromStorageById($vd_value->document) : []);
			}
		}
		if (isset($data->internal_users) && !empty($data->internal_users)) {
			$internal_users_data = CompanyUser::select("companyuserid as id",DB::raw("CONCAT(firstname,' ',lastname) AS name"))->whereIn('companyuserid',explode(',', $data->internal_users))->get()->toArray();
		}
		$data['internal_users'] 		= (isset($internal_users_data) && !empty($internal_users_data) ? $internal_users_data : array());
		$company_state_id				= (isset($data->state) && (!empty($data->state)) ? $data->state : "");
		$com_state_code					= (isset($data->com_state_code) && (!empty($data->com_state_code)) ? $data->com_state_code : "");
		$ven_state_code					= (isset($data->ven_state_code) && (!empty($data->ven_state_code)) ? $data->ven_state_code : "");
		$data['branch_address'] 		= (isset($data->full_address) && (!empty($data->full_address)) ? $data->full_address : "");
		$data['branch_city_name'] 		= (isset($data->branch_city_name) && (!empty($data->branch_city_name)) ? $data->branch_city_name : "");
		$data['branch_state_name'] 		= (isset($data->branch_state_name) && (!empty($data->branch_state_name)) ? $data->branch_state_name : "");
		$data['branch_zipcode'] 		= (isset($data->branch_zipcode) && (!empty($data->branch_zipcode)) ? $data->branch_zipcode : "");
		$data['branch_country_name'] 	= (isset($data->branch_country_name) && (!empty($data->branch_country_name)) ? $data->branch_country_name : "");
		$data['branch_gst_no'] 			= (isset($data->branch_gst_no) && (!empty($data->branch_gst_no)) ? $data->branch_gst_no : "");
		$data['branch_cin_no'] 			= (isset($data->branch_cin_no) && (!empty($data->branch_cin_no)) ? $data->branch_cin_no : "");
		$data['branch_name'] 			= (isset($data->branch_name) && (!empty($data->branch_name)) ? $data->branch_name : "");
		$data['branch_id'] 				= (isset($data->branch_id) && (!empty($data->branch_id)) ? $data->branch_id : 0);
		$data['total_amount'] 			= _FormatNumberV2($total_amount);
		$data['adv_per_amount'] 		= _FormatNumberV2($advance_amount);
		$data['advance_amount'] 		= $advance_in_amount;
		$data['vendor_po_item'] 		= $vendor_po_item;
		$data['is_edit'] 				= ($created_by == $user_id && ($data->status == 0 || $data->status == 2)) ? true : false;
		$data['isGenerateFromQuote'] 	= (!empty($quotation_id)) ? true : false;
		$data['documentList'] 			= $vendor_po_document;
		$data['material_doc'] 			= MaterialReceiveMediaMaster::GetMaterialMediaData($po_id);
		$data['created_date'] 			= $created_at;
		$data['quotation_no'] 			= $quotation_no;
		$data['quotation_id'] 			= $quotation_id;
		$data['requisition_no'] 		= $requisition_no;
		$data['requisition_id'] 		= $requisition_id;
		$data['requisition_title'] 		= $requisition_title;
		$data['approve_date'] 			= (isset($is_msme_act) && $is_msme_act == 1) ? date('Y-m-d',strtotime('-'.MSME_INVOICE_DATE_ALLOW)) : $approve_date;
		$data['is_completed']			= $is_completed;
		if(isset($po_expiry) && !empty($po_expiry) && (date('Y-m-d') > $po_expiry) && ($data['is_completed'] != 1) && ($data->is_close !=1)){
			$data['is_expired']				= 1;
			$data['is_invoice_generated']	= ($is_invoice_generated == 0) ? false: true;
			$data['invoiceGenerateFlag']	= ($invoice_flag) ? false : true;
			$data['approve_flag']			= 0;
			$data['close_flag']				= false;
			$data['verify_flag']			= 0;
			$data['checked_flag']			= 0;
		} else {
			$data['is_expired']			= 0;
			$data['is_invoice_generated']	= ($is_invoice_generated == 0) ? false: true;
			$data['invoiceGenerateFlag']	= ($invoice_flag) ? false : true;
			$data['approve_flag']			= (($approve_flag) && ($isPOApproveRight)) ? 1 : 0;
			if(($is_PO_approve) && ($cost_type == CAPEX_PARAMETER) && ($isInvCapexApproveRight)) {
				$data['approve_flag']		= (($approve_flag) && ($isInvCapexApproveRight)) ? 1 : 0;
			}
			$data['close_flag']				= (CREATE_CLOSE_FLAG) ? true : false;
			$data['verify_flag']			= ($is_approve == 0 && ($verify_flag) && ($isPOVerifyRight)) ? 1 : 0;
			$data['checked_flag']			= (($is_approve == 0) && ($verify_flag ==0) && ($checked_flag) && ($isPOCheckRight)) ? 1 : 0;
			######## SPECIAL APPROVAL RIGHTS GIVEN FOR DIRECT APPROVAL - 2022-12-06 ##############
			$isPOApprovalSpecialRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnVendorPOSpeApproveRight,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			if($is_approve == 0 && $isPOApprovalSpecialRight == true){
				$data['approve_flag'] 	= 1;
				$data['verify_flag']	=  0;
				$data['checked_flag']	=  0;
			}
			######## SPECIAL APPROVAL RIGHTS GIVEN FOR DIRECT APPROVAL ##############
		}
		$data['invoice_url'] 			= (!empty($data)) ? url('api/company/invoice-pdf')."/".encode($invoice_id) : "";
		if(!empty($is_PO_approve) && ((($cost_type == CAPEX_PARAMETER) && ($data['is_capex_approve'] == 1)) || ($cost_type == OPEX_PARAMETER))) {
			$data['po_pdf_url'] 		= (!empty($is_PO_approve) && $po_id > 0) ? url('api/company/po-pdf')."/".encode($po_id) : "";
		} else {
			$data['po_pdf_url'] 		= "";
		}
		$data['state_code'] 			= (!empty($com_state_code)) ? $com_state_code : 0;
		$data['same_state_flag'] 		= ($same_state_flag) ? true : false;
		$data['company_logo']			= (isset($data->company_logo) && !empty($data->company_logo)) ? asset('storage/logo/' . $data->company_logo) :'';
		$data['isItemDescriptionEdit ']	= ITEM_EDIT_FLAG;
		$data['po_terms_condition']		= $terms_condition;
		$data['rcm_applicable']			= $rcm_applicable;
		$data['is_open_po']				= $is_open_po;
		$data['amendedCount']			= PoItemAmend::where('po_id',$po_id)->count();
		$poServiceArray 				=  (!empty($data->services))?explode(',',$data->services):[];
		$data['vendor_services'] 		= VendorServices::ServiceList($vendor_id,$poServiceArray);
		// added transporter po from LR documents - nishit 25-11-2025
		$data['transporter_po_from_lr'] = VendorPODocument::join('media_master', 'vendor_po_document.document', '=', 'media_master.id')
			->where('po_id', $po_id)
			->select('vendor_po_document.po_id', 'vendor_po_document.document', 'media_master.s3url')
			->get();
		return $data;
	}

	/*
	Use 	: For PO PDF Generate
	Date 	: 02 March 2022
	Author 	: Axay Shah
	*/	
	public static function GeneratePOPdf($po_id=0)
	{
		$result 				= [];
		$vendor_po_item 		= [];
		$vendor_po_document 	= [];
		$data 					= self::GetPODetailsByID($po_id);
		$invoice_id 			= VendorPOInvoiceMaster::where('po_id',$po_id)->value('id');
		$branch_type 			= (isset($data->branch_type) && (!empty($data->branch_type)) ? $data->branch_type : 0);
		$group_id 				= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : 0);
		$branch_id 				= (isset($data->branch_id) && (!empty($data->branch_id)) ? $data->branch_id : 0);
		$shipping_address_id	= (isset($data->shipping_address_id) && (!empty($data->shipping_address_id)) ? $data->shipping_address_id : 0);
		$is_invoice_generated	= (isset($data->is_invoice_generated) ? $data->is_invoice_generated : 0);
		$quotation_no 			= (isset($data->quotation_no) && (!empty($data->quotation_no)) ? $data->quotation_no : "");
		$quotation_id 			= (isset($data->quotation_id) && (!empty($data->quotation_id)) ? $data->quotation_id : 0);
		$requisition_no 		= (isset($data->requisition_no) && (!empty($data->requisition_no)) ? $data->requisition_no : "");
		$requisition_id 		= (isset($data->requisition_id) && (!empty($data->requisition_id)) ? $data->requisition_id : 0);
		$requisition_title 		= (isset($data->requisition_title) && (!empty($data->requisition_title)) ? $data->requisition_title : "");
		$created_at 			= (isset($data->created_at) && (!empty($data->created_at)) ? date('Y-m-d',strtotime($data->created_at)) : "");
		$approve_date 			= (isset($data->approved_at) && (!empty($data->approved_at)) ? date('Y-m-d',strtotime($data->approved_at)) : "");
		$is_approve 			= (isset($data->is_approve) ? $data->is_approve : 0);
		$approved_by_name 		= (isset($data->approved_by_name) && (!empty($data->approved_by_name)) ? $data->approved_by_name : "");
		$checked_by_name 		= (isset($data->checked_by_name) && (!empty($data->checked_by_name)) ? $data->checked_by_name : "");
		$verified_by_name 		= (isset($data->verified_by_name) && (!empty($data->verified_by_name)) ? $data->verified_by_name : "");
		$po_terms_condition 	= (isset($data->terms_condition) && (!empty($data->terms_condition)) ? $data->terms_condition : "");
		$rcm_applicable 		= (isset($data->rcm_applicable) && (!empty($data->rcm_applicable)) ? $data->rcm_applicable : 0);
		$is_PO_approve 			= (isset($data->is_approve) && (!empty($data->is_approve)) ? $data->is_approve : "");
		$company_id 			= (isset($data->company_id) && (!empty($data->company_id)) ? $data->company_id : 0);
		$head_user 				= '';
		$net_amount 			= (isset($data->net_amount) && (!empty($data->net_amount)) ? $data->net_amount : 0);
		$approve_flag 			= 0;
		$verify_flag 			= 0;
		$checked_flag 			= 0;
		$same_state_flag 		= 0;
		if(!empty($data))
		{
			$created_by_type	= (isset($data->created_by_type) && (!empty($data->created_by_type)) ? $data->created_by_type : 0);
			$created_by 		= (isset($data->created_by) && (!empty($data->created_by)) ? $data->created_by : 0);
			if($created_by_type == COMPANY_USER_TYPE) {
				$created_by_name= CompanyUser::where('companyuserid',$created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
			} else {
				$created_by_name= VendorMaster::where('id',$created_by)->value('name');
			}
			$data["create_by_name"] 	= (isset($created_by_name) && !empty($created_by_name)) ? $created_by_name : '';
			$data['approve_by_name'] 	= $approved_by_name;
			$data['checked_by_name'] 	= $checked_by_name;
			$data['verify_by_name'] 	= $verified_by_name;

			if($branch_type == COMPANY_USER_TYPE) {
				$branch_data 	= CompanyBranch::select("company_branches.*",
														"city_master.city as branch_city_name",
														"state_master.state_name as branch_state_name",
														"company_branches.zipcode as branch_zipcode",
														"country_master.country_name as branch_country_name",
														DB::raw("CONCAT(company_branches.address1,' ,',company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',company_branches.zipcode) as full_address"))
									->leftJoin("country_master","company_branches.country","=","country_master.country_id")
									->leftJoin("state_master","company_branches.state","=","state_master.state_id")
									->leftJoin("city_master","company_branches.city","=","city_master.city_id")
									->where('id',$branch_id)
									->first();
			} else {
				$branch_data 	= VendorBranches::select("vendor_branches.*",
														DB::raw("CONCAT(vendor_branches.address1,' ,', vendor_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',vendor_branches.zipcode) as full_address"))
									->leftJoin("country_master","vendor_branches.country","=","country_master.country_id")
									->leftJoin("state_master","vendor_branches.state","=","state_master.state_id")
									->leftJoin("city_master","vendor_branches.city","=","city_master.city_id")
									->where('id',$branch_id)
									->first();
			}
			$shipping_data 	= CompanyBranch::select("company_branches.*","city_master.city as branch_city_name","state_master.state_name as branch_state_name","company_branches.zipcode as branch_zipcode","country_master.country_name as branch_country_name",
				DB::raw("CONCAT(company_branches.address1,' ,',company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',company_branches.zipcode) as shipping_address"))
			->leftJoin("country_master","company_branches.country","=","country_master.country_id")
			->leftJoin("state_master","company_branches.state","=","state_master.state_id")
			->leftJoin("city_master","company_branches.city","=","city_master.city_id")
			->where('company_branches.id',$shipping_address_id)
			->first();
			$vendor_po_item 	= VendorPOItem::select('vendor_po_item.*','PM.title','PM.description as product_description','PM.is_approve as item_is_approve',
														'PM.cgst as product_cgst','PM.sgst as product_sgst','PM.igst as product_igst',
														'CP.para_value as uom_name',
													DB::raw("RemainInvoiceQty(vendor_po_item.id,vendor_po_item.po_id) as remain_qty"))
									->leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
									->leftjoin('company_parameter as CP','CP.para_id','vendor_po_item.uom')
									->where('vendor_po_item.po_id',$po_id)
									->get();

			if(!empty($vendor_po_item))
			{
				foreach($vendor_po_item as $vpi_key=>$vpi_value)
				{
					$cgst_amount								= (isset($vpi_value->cgst_amount) && (!empty($vpi_value->cgst_amount)) ? $vpi_value->cgst_amount : 0);
					$same_state_flag							= (isset($vpi_value->same_state_flag) && (!empty($vpi_value->same_state_flag)) ? $vpi_value->same_state_flag : 0);
					$sgst_amount								= (isset($vpi_value->sgst_amount) && (!empty($vpi_value->sgst_amount)) ? $vpi_value->sgst_amount : 0);
					$igst_amount								= (isset($vpi_value->igst_amount) && (!empty($vpi_value->igst_amount)) ? $vpi_value->igst_amount : 0);
					$gst_amount									= (isset($vpi_value->gst_amount) && (!empty($vpi_value->gst_amount)) ? $vpi_value->gst_amount : 0);
					$gross_amount								= (isset($vpi_value->gross_amount) && (!empty($vpi_value->gross_amount)) ? $vpi_value->gross_amount : 0);
					$net_amount									= (isset($vpi_value->net_amount) && (!empty($vpi_value->net_amount)) ? $vpi_value->net_amount : 0);
					$qty										= (isset($vpi_value->qty) && (!empty($vpi_value->qty)) ? $vpi_value->qty : 0);
					$remain_qty									= (isset($vpi_value->remain_qty) && (!empty($vpi_value->remain_qty)) ? $vpi_value->remain_qty : 0);
					$rate										= (isset($vpi_value->rate) && (!empty($vpi_value->rate)) ? $vpi_value->rate : 0);
					$cgst										= (isset($vpi_value->cgst) && (!empty($vpi_value->cgst)) ? $vpi_value->cgst : 0);
					$sgst										= (isset($vpi_value->sgst) && (!empty($vpi_value->sgst)) ? $vpi_value->sgst : 0);
					$igst										= (isset($vpi_value->igst) && (!empty($vpi_value->igst)) ? $vpi_value->igst : 0);
					$item_is_approve							= (isset($vpi_value->item_is_approve) ? $vpi_value->item_is_approve : "0");
					$vendor_po_item[$vpi_key]["cgst_title"] 	= "CGST";
					$vendor_po_item[$vpi_key]["sgst_title"] 	= "SGST";
					$vendor_po_item[$vpi_key]["igst_title"] 	= "IGST";
					$vendor_po_item[$vpi_key]["cgst_amount"] 	= $cgst_amount;
					$vendor_po_item[$vpi_key]["sgst_amount"] 	= $sgst_amount;
					$vendor_po_item[$vpi_key]["igst_amount"] 	= $igst_amount;
					$vendor_po_item[$vpi_key]["gst_amount"] 	= $gst_amount;
					$vendor_po_item[$vpi_key]["gross_amount"] 	= $gross_amount;
					$vendor_po_item[$vpi_key]["net_amount"] 	= $net_amount;
					$vendor_po_item[$vpi_key]["qty"] 			= $qty;
					$vendor_po_item[$vpi_key]["rate"] 			= $rate;
					$vendor_po_item[$vpi_key]["cgst"] 			= $cgst;
					$vendor_po_item[$vpi_key]["sgst"] 			= $sgst;
					$vendor_po_item[$vpi_key]["igst"] 			= $igst;
					$vendor_po_item[$vpi_key]["is_approve"] 	= $item_is_approve;
				}
			}

			$data['isItemDetail']	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnItemList,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$data['isItemAdd'] 		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnItemCreate,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$data['isItemApprove']	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnItemApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			$data['isItemDelete'] 	= false;
			$vendor_po_document		= VendorPODocument::where('po_id',$po_id)->get();
			foreach($vendor_po_document as $vd_key=>$vd_value) {
				$vendor_po_document[$vd_key]['document_url'] = (isset($vd_value->document) && (!empty($vd_value->document)) ? MediaMaster::getMediaFromStorageById($vd_value->document) : []);
			}
		}
		$CompanyHeadOfficeData= CompanyBranch::select(DB::raw("CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',zipcode) as com_register_office"),'company_branches.gst_no as com_register_gst_no')
									->where('company_id',$company_id)->where('is_head_qtr',1)
									->leftJoin("country_master", "company_branches.country", "=", "country_master.country_id")
									->leftJoin("state_master", "company_branches.state", "=", "state_master.state_id")
									->leftJoin("city_master", "company_branches.city", "=", "city_master.city_id")
									->first();
		$com_register_office 			= (isset($CompanyHeadOfficeData->com_register_office) && (!empty($CompanyHeadOfficeData->com_register_office)) ? $CompanyHeadOfficeData->com_register_office : "");
		$com_register_gst_no 			= (isset($CompanyHeadOfficeData->com_register_gst_no) && (!empty($CompanyHeadOfficeData->com_register_gst_no)) ? $CompanyHeadOfficeData->com_register_gst_no : "");
		$company_state_id				= (isset($branch_data->state) && (!empty($branch_data->state)) ? $branch_data->state : "");
		$com_state_code					= StateMaster::where('state_id',$company_state_id)->value('gst_state_code_id');
		$data['branch_address'] 		= (isset($branch_data->full_address) && (!empty($branch_data->full_address)) ? $branch_data->full_address : "");
		$data['branch_city_name'] 		= (isset($branch_data->branch_city_name) && (!empty($branch_data->branch_city_name)) ? $branch_data->branch_city_name : "");
		$data['branch_state_name'] 		= (isset($branch_data->branch_state_name) && (!empty($branch_data->branch_state_name)) ? $branch_data->branch_state_name : "");
		$data['branch_zipcode'] 		= (isset($branch_data->branch_zipcode) && (!empty($branch_data->branch_zipcode)) ? $branch_data->branch_zipcode : "");
		$data['branch_country_name'] 	= (isset($branch_data->branch_country_name) && (!empty($branch_data->branch_country_name)) ? $branch_data->branch_country_name : "");
		$data['branch_gst_no'] 			= (isset($branch_data->gst_no) && (!empty($branch_data->gst_no)) ? $branch_data->gst_no : "");
		$data['branch_cin_no'] 			= (isset($branch_data->cin_no) && (!empty($branch_data->cin_no)) ? $branch_data->cin_no : "");
		$data['branch_name'] 			= (isset($branch_data->ho_name) && (!empty($branch_data->ho_name)) ? $branch_data->ho_name : "");
		$data['branch_id'] 				= (isset($branch_data->id) && (!empty($branch_data->id)) ? $branch_data->id : "");
		$data['shipping_address'] 		= (isset($shipping_data->shipping_address) && (!empty($shipping_data->shipping_address)) ? $shipping_data->shipping_address : "");
		$data['vendor_po_item'] 		= $vendor_po_item;
		$data['is_edit'] 				= ($data->is_edit == 1) ? true : false;
		$data['documentList'] 			= $vendor_po_document;
		$data['created_date'] 			= $created_at;
		$data['quotation_no'] 			= $quotation_no;
		$data['quotation_id'] 			= $quotation_id;
		$data['requisition_no'] 		= $requisition_no;
		$data['requisition_id'] 		= $requisition_id;
		$data['requisition_title'] 		= $requisition_title;
		$data['approve_date'] 			= $approve_date;
		$data['com_register_office'] 	= $com_register_office;
		$data['com_register_gst_no'] 	= $com_register_gst_no;
		$data['is_invoice_generated']	= ($is_invoice_generated == 0) ? false: true;
		$data['approve_flag']			= $approve_flag;
		$data['verify_flag']			= $verify_flag;
		$data['checked_flag']			= $checked_flag;
		$data['invoice_url'] 			= (!empty($data)) ? url('api/company/invoice-pdf')."/".encode($invoice_id) ."/".encode($company_id): "";
		$data['po_pdf_url'] 			= (!empty($is_PO_approve) && $po_id > 0) ? url('api/company/po-pdf')."/".encode($po_id)."/".encode($company_id) : "";
		$data['state_code'] 			= (!empty($com_state_code)) ? $com_state_code : 0;
		$data['same_state_flag'] 		= $same_state_flag;
		$data['po_terms_condition']		= $po_terms_condition;
		$data['rcm_applicable']			= (($rcm_applicable == 1)?"Yes":"No");
		$company_logo_URL 				= "";
		$companyLogo 					= $data->company_logo;
		if($companyLogo > 0) {
			$companyLogoData = MediaMaster::find($companyLogo);
			if($companyLogoData) {
				$company_logo_URL = url('/')."/storage/".$companyLogoData->image_path."/".$companyLogoData->server_name;
			}
		}
		$data['company_logo'] 			= $company_logo_URL;
		return $data;
	}


	/*
	use 	: PO list
	Author 	: Hasmukhi
	date	: 16-02-2022
	*/
	public static function GetPODetailsByID($po_id=0)
	{
		$data 	= self::select(	'vendor_po.*',
								'VM.vendor_code','VM.name','VM.mobile',
								DB::raw("PT.para_value AS payment_terms_name"),
								DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
								DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by"),
								DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
								DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
								DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS create_by_name"),
								'QM.quotation_no',
								'QM.id as quotation_id',
								'requisition_master.requisition_no',
								'requisition_master.id as requisition_id',
								'requisition_master.title as requisition_title',
								'state_master.gst_state_code_id as ven_state_code',
								'VB.ho_name as vendor_branch_title',
								'VB.gst_no as vendor_gst_no',
								'company.company_logo',
								'company.company_name',
								DB::raw("REPLACE(CONCAT(VB.address,',',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',VB.zipcode),'-',' ') as vendor_branch_address"))
					->leftjoin('vendor_master as VM','VM.id','vendor_po.vendor_id')
					->leftjoin('company_master as company','company.id','vendor_po.company_id')
					->leftjoin('vendor_branches as VB','VB.id','vendor_po.vendor_branch_id')
					->leftJoin("country_master","VB.country","=","country_master.country_id")
					->leftJoin("state_master","VB.state","=","state_master.state_id")
					->leftJoin("city_master","VB.city","=","city_master.city_id")
					->leftjoin('quotation_master as QM','QM.id','vendor_po.quotation_id')
					->leftjoin('company_user as CREATER','CREATER.companyuserid','vendor_po.created_by')
					->leftjoin('requisition_master','QM.requisition_id','requisition_master.id')
					->leftjoin('company_user as APPROVER','vendor_po.approved_by','APPROVER.companyuserid')
					->leftjoin('company_user as CHECKER','vendor_po.checked_by','CHECKER.companyuserid')
					->leftjoin('company_user as VERIFIER','vendor_po.verify_by','VERIFIER.companyuserid')
					->leftjoin('company_parameter as PT','VM.payment_terms','PT.para_id')
					->where('vendor_po.id',$po_id)
					->first();
					
		return $data;
	}

	/*
	Use 	: po item data
	Date 	: 02 March 2022
	Author 	: Hasmukhi
	*/
	
	public static function poItemData($po_id=0)
	{
		$vendor_po_item = VendorPOItem::select('vendor_po_item.*','PM.title','PM.description as product_description','PM.is_approve as item_is_approve',
												'PM.cgst as product_cgst','PM.sgst as product_sgst','PM.igst as product_igst',
												'CP.para_value as uom_name',
												DB::raw("RemainInvoiceQty(vendor_po_item.item_id,vendor_po_item.po_id) as remain_qty"))
							->leftjoin('product_master as PM','PM.id','vendor_po_item.item_id')
							->leftjoin('company_parameter as CP','CP.para_id','vendor_po_item.uom')
							->where('vendor_po_item.po_id',$po_id)
							// ->orderBy('remain_qty','desc')
							->get();
		// echo "<pre>"; print_r($vendor_po_item); exit;	
		foreach($vendor_po_item as $vpi_key=>$vpi_value)
		{
			$cgst_amount								= (isset($vpi_value->cgst_amount) && (!empty($vpi_value->cgst_amount)) ? $vpi_value->cgst_amount : 0);
			$sgst_amount								= (isset($vpi_value->sgst_amount) && (!empty($vpi_value->sgst_amount)) ? $vpi_value->sgst_amount : 0);
			$igst_amount								= (isset($vpi_value->igst_amount) && (!empty($vpi_value->igst_amount)) ? $vpi_value->igst_amount : 0);
			$gst_amount									= (isset($vpi_value->gst_amount) && (!empty($vpi_value->gst_amount)) ? $vpi_value->gst_amount : 0);
			$gross_amount								= (isset($vpi_value->gross_amount) && (!empty($vpi_value->gross_amount)) ? $vpi_value->gross_amount : 0);
			$net_amount									= (isset($vpi_value->net_amount) && (!empty($vpi_value->net_amount)) ? $vpi_value->net_amount : 0);
			$product_cgst								= (isset($vpi_value->product_cgst) && (!empty($vpi_value->product_cgst)) ? $vpi_value->product_cgst : 0);
			$product_sgst								= (isset($vpi_value->product_sgst) && (!empty($vpi_value->product_sgst)) ? $vpi_value->product_sgst : 0);
			$product_igst								= (isset($vpi_value->product_igst) && (!empty($vpi_value->product_igst)) ? $vpi_value->product_igst : 0);
			$po_cgst									= (isset($vpi_value->cgst) && (!empty($vpi_value->cgst)) ? $vpi_value->cgst : 0);
			$po_sgst									= (isset($vpi_value->sgst) && (!empty($vpi_value->sgst)) ? $vpi_value->sgst : 0);
			$po_igst									= (isset($vpi_value->igst) && (!empty($vpi_value->igst)) ? $vpi_value->igst : 0);
			$qty										= (isset($vpi_value->qty) && (!empty($vpi_value->qty)) ? $vpi_value->qty : 0);
			$remain_qty									= (isset($vpi_value->remain_qty) && (!empty($vpi_value->remain_qty)) ? $vpi_value->remain_qty : 0);
			$rate										= (isset($vpi_value->rate) && (!empty($vpi_value->rate)) ? $vpi_value->rate : 0);
			$cgst										= (isset($vpi_value->cgst) && (!empty($vpi_value->cgst)) ? $vpi_value->cgst : 0);
			$sgst										= (isset($vpi_value->sgst) && (!empty($vpi_value->sgst)) ? $vpi_value->sgst : 0);
			$igst										= (isset($vpi_value->igst) && (!empty($vpi_value->igst)) ? $vpi_value->igst : 0);
			$igst										= (isset($vpi_value->igst) && (!empty($vpi_value->igst)) ? $vpi_value->igst : 0);
			$item_is_approve							= (isset($vpi_value->item_is_approve) ? $vpi_value->item_is_approve : "0");
			$vendor_po_item[$vpi_key]["cgst_title"] 	= "CGST";
			$vendor_po_item[$vpi_key]["sgst_title"] 	= "SGST";
			$vendor_po_item[$vpi_key]["igst_title"] 	= "IGST";
			$vendor_po_item[$vpi_key]["cgst_amount"] 	= $cgst_amount;
			$vendor_po_item[$vpi_key]["sgst_amount"] 	= $sgst_amount;
			$vendor_po_item[$vpi_key]["igst_amount"] 	= $igst_amount;
			$vendor_po_item[$vpi_key]["gst_amount"] 	= $gst_amount;
			$vendor_po_item[$vpi_key]["gross_amount"] 	= $gross_amount;
			$vendor_po_item[$vpi_key]["net_amount"] 	= $net_amount;
			$vendor_po_item[$vpi_key]["qty"] 			= $qty;
			$vendor_po_item[$vpi_key]["remain_qty"] 	= $remain_qty;
			$vendor_po_item[$vpi_key]["rate"] 			= $rate;
			$vendor_po_item[$vpi_key]["cgst"] 			= $product_cgst;
			$vendor_po_item[$vpi_key]["sgst"] 			= $product_sgst;
			$vendor_po_item[$vpi_key]["igst"] 			= $product_igst;
			$vendor_po_item[$vpi_key]["po_cgst"] 		= $po_cgst;
			$vendor_po_item[$vpi_key]["po_sgst"] 		= $po_sgst;
			$vendor_po_item[$vpi_key]["po_igst"] 		= $po_igst;
			$vendor_po_item[$vpi_key]["is_approve"] 	= $item_is_approve;
		}
		return $vendor_po_item;
	}

	/*
	Use 	: po document data
	Date 	: 02 March 2022
	Author 	: Hasmukhi
	*/
	public static function poDocumentData($po_id=0) 
	{
		$vendor_po_document	= VendorPODocument::where('po_id',$po_id)->get();
		foreach($vendor_po_document as $vd_key=>$vd_value) {
			$vendor_po_document[$vd_key]['document_url']	= (isset($vd_value->document) && (!empty($vd_value->document)) ? MediaMaster::getMediaFromStorageById($vd_value->document) : []);
		}
		return $vendor_po_document;
	}

	/*
	Use 	: po document data
	Date 	: 02 March 2022
	Author 	: Hasmukhi
	*/
	public static function invoiceDocumentData($po_id=0)
	{
		$vendor_po_document		= VendorPODocument::select('document')->where('po_id',$po_id)->get()->toArray();
		$invoice_document_data 	= [];
		$document_url 			= array();
		$counter 				= 0;
		if(!empty($vendor_po_document)) {
			foreach($vendor_po_document as $vd_key=>$vd_value) {
				$document_url_data = (isset($vd_value["document"]) && (!empty($vd_value["document"])) ? MediaMaster::getMediaFromStorageById($vd_value["document"]) : []);
				foreach($document_url_data as $d_key=>$d_value){
					$d_value['title'] 				= 'PO Document';
					$ic_value['id']					= '0';
					$document_url[$counter]			= $d_value;
					$counter++;
				}
			}
		}
		$invoice_document = VendorPOInvoiceMaster::where('po_id',$po_id)->first()->toArray();
		if(isset($invoice_document["invoice_copy"]) && !empty($invoice_document["invoice_copy"])) {
			$invoiceCopy = MediaMaster::getMediaFromStorageById($invoice_document["invoice_copy"]);
			foreach($invoiceCopy as $ic_key=>$ic_value){
				$ic_value['title']			= 'Invoice';
				$ic_value['id']				= '1';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["eway_bill"]) && !empty($invoice_document["eway_bill"])) {
			$ewayBill = MediaMaster::getMediaFromStorageById($invoice_document["eway_bill"]);
			foreach($ewayBill as $ic_key=>$ic_value) {
				$ic_value['title']			= 'E-way Bill';
				$ic_value['id']				= '2';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["delivery_chalan"]) && !empty($invoice_document["delivery_chalan"])) {
			$deliveryChalan = MediaMaster::getMediaFromStorageById($invoice_document["delivery_chalan"]);
			foreach($deliveryChalan as $ic_key=>$ic_value) {
				$ic_value['title']			= 'Delivery Challan';
				$ic_value['id']				= '3';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["built_in"]) && !empty($invoice_document["built_in"])) {
			$builtIn = MediaMaster::getMediaFromStorageById($invoice_document["built_in"]);
			foreach($builtIn as $ic_key=>$ic_value) {
				$ic_value['title']			= 'Bill-T';
				$ic_value['id']				= '4';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["webridge"]) && !empty($invoice_document["webridge"])) {
			$weBridge = MediaMaster::getMediaFromStorageById($invoice_document["webridge"]);
			foreach($weBridge as $ic_key=>$ic_value) {
				$ic_value['title']			= 'Way-Bridge Slip';
				$ic_value['id']				= '5';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["front_stamp"]) && !empty($invoice_document["front_stamp"])) {
			$frontStamp = MediaMaster::getMediaFromStorageById($invoice_document["front_stamp"]);
			foreach($frontStamp as $ic_key=>$ic_value) {
				$ic_value['title']			= 'Front Stamp';
				$ic_value['id']				= '6';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["back_stamp"]) && !empty($invoice_document["back_stamp"])) {
			$backStamp = MediaMaster::getMediaFromStorageById($invoice_document["back_stamp"]);
			foreach($backStamp as $ic_key=>$ic_value) {
				$ic_value['title']			= 'Back Stamp';
				$ic_value['id']				= '7';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		return $document_url;
	}

	/*
	Use 	: Invoice document data
	Date 	: 27 July 2022
	Author 	: Arun
	*/
	public static function singleinvoiceDocumentData($invoice_id=0)
	{
		$invoice_document_data 	= [];
		$document_url 			= array();
		$counter 				= 0;
		
		$invoice_document = VendorPOInvoiceMaster::where('id',$invoice_id)->first()->toArray();
		if(isset($invoice_document["invoice_copy"]) && !empty($invoice_document["invoice_copy"])) {
			// dd($invoice_document); //debug
			$invoiceCopy = MediaMaster::getMediaFromStorageById($invoice_document["invoice_copy"]);
			foreach($invoiceCopy as $ic_key=>$ic_value){
				$ic_value['title']			= 'Invoice';
				$ic_value['id']				= '1';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["eway_bill"]) && !empty($invoice_document["eway_bill"])) {
			$ewayBill = MediaMaster::getMediaFromStorageById($invoice_document["eway_bill"]);
			foreach($ewayBill as $ic_key=>$ic_value) {
				$ic_value['title']			= 'E-way Bill';
				$ic_value['id']				= '2';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["delivery_chalan"]) && !empty($invoice_document["delivery_chalan"])) {
			$deliveryChalan = MediaMaster::getMediaFromStorageById($invoice_document["delivery_chalan"]);
			foreach($deliveryChalan as $ic_key=>$ic_value) {
				$ic_value['title']			= 'Delivery Challan';
				$ic_value['id']				= '3';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["built_in"]) && !empty($invoice_document["built_in"])) {
			$builtIn = MediaMaster::getMediaFromStorageById($invoice_document["built_in"]);
			foreach($builtIn as $ic_key=>$ic_value) {
				$ic_value['title']			= 'Bill-T';
				$ic_value['id']				= '4';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["webridge"]) && !empty($invoice_document["webridge"])) {
			$weBridge = MediaMaster::getMediaFromStorageById($invoice_document["webridge"]);
			foreach($weBridge as $ic_key=>$ic_value) {
				$ic_value['title']			= 'Way-Bridge Slip';
				$ic_value['id']				= '5';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["front_stamp"]) && !empty($invoice_document["front_stamp"])) {
			$frontStamp = MediaMaster::getMediaFromStorageById($invoice_document["front_stamp"]);
			foreach($frontStamp as $ic_key=>$ic_value) {
				$ic_value['title']			= 'Front Stamp';
				$ic_value['id']				= '6';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		if(isset($invoice_document["back_stamp"]) && !empty($invoice_document["back_stamp"])) {
			$backStamp = MediaMaster::getMediaFromStorageById($invoice_document["back_stamp"]);
			foreach($backStamp as $ic_key=>$ic_value) {
				$ic_value['title']			= 'Back Stamp';
				$ic_value['id']				= '7';
				$document_url[$counter] 	= $ic_value;
				$counter++;
			}
		}
		$other_document	= VendorInvoiceDocument::where('invoice_id',$invoice_id)->get();
		if(!empty($other_document)){
			foreach($other_document as $vd_key=>$vd_value) {
				$other_value = (isset($vd_value->document) && (!empty($vd_value->document)) ? MediaMaster::getMediaFromStorageById($vd_value->document) : []);
				foreach($other_value as $ic_key=>$ic_value) {
					$ic_value['title']			= 'Other Document ';
					$ic_value['id']				= '8';
					$ic_value['document_id']	= $vd_value->document;
					$document_url[$counter] 	= $ic_value;
					$counter++;
				}
			}
		}
		return $document_url;
	}

	/*
	Use 	: PO Closed
	Date 	: 24 May 2022
	Author 	: Hasmukhi
	*/
	public static function POClose($request,$po_id)
	{
		$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		$remark 		= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : "");
		$POData 		= self::find($po_id);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		
		$po_data_id 	= 0;
		if(!empty($POData)) {
			$POData->status 		= PO_CLOSED_STATUS;
			$POData->is_close 		= $request->status;
			$POData->closed_by 		= $user_id;
			$POData->closed_remark 	= $remark;
			$POData->closed_at 		= CURRENTDATETIME();
			if($POData->save()) {
				$po_data_id 		= $POData->id;
				if(!empty($POData)) {
					$title 		= trans('message.PO_CLOSE_TITLE',['NO' => $POData->po_number]);
					$message 	= trans('message.PO_CLOSE_MESSAGE',['NO' => $POData->po_number]);
					$notification_action_id = (new PushNotificationAction)->actionPOApprove;
					$customeData = array("id" => (int)$po_data_id,"status"=>(int)$notification_action_id);
					PushNotification::sendPushNotificationToUser($user_id,$POData->vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$po_data_id,$notification_action_id,"vendor_po",$title,$message,$customeData);
				}
				SaveCompanyActionLog((new CompanyLog)->actionVendorPOClosed,$po_data_id,"Vendor PO closed","vendor_po",$user_id_data,$user_name_data);				
			}
		}
		return $po_data_id;
	}

	/*
	Use 	: PO MAterial Received
	Date 	: 24 May 2022
	Author 	: Hasmukhi
	*/
	public static function MaterialReceived($request,$po_id)
	{
		$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		$remark 		= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : "");
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
		$file_cnt 		= (isset($request->file_cnt) && (!empty($request->file_cnt)) ? $request->file_cnt : 0);
		$POData 		= self::find($po_id);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		
		$po_data_id 	= 0;
		if(!empty($POData)) {
			$POData->material_received			= $status;
			$POData->material_received_by		= $user_id;
			$POData->material_received_remark 	= $remark;
			$POData->material_received_at 		= CURRENTDATETIME();
			if($POData->save()) {
				$po_data_id 		= $POData->id;
				$po_no 				= $POData->po_number;
				$vendor_id			= $POData->vendor_id;
				######### MULTIPLE MEDIA UPLOAD - 18 AUG,2022 #########
				self::UploadMaterialImg($request,$po_data_id,$POData->company_id);
				######### MULTIPLE MEDIA UPLOAD - 18 AUG,2022 #########
				if($user_type ==  COMPANY_USER_TYPE) {
					if(!empty($POData)) {
						$title 		= trans('message.PO_MATERIAL_RECEIVED_TITLE',['NO' => $po_no]);
						$message 	= trans('message.PO_MATERIAL_RECEIVED_MESSAGE',['NO' => $po_no]);
						$notification_action_id = (new PushNotificationAction)->actionPOApprove;
						$customeData = array("id" => (int)$po_data_id,"status"=>(int)$notification_action_id);
						PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$po_data_id,$notification_action_id,"vendor_po",$title,$message,$customeData);
					}
				}
				SaveCompanyActionLog((new CompanyLog)->actionVendorPOMaterialReceived,$po_data_id,"Vendor PO Material Received","vendor_po",$user_id_data,$user_name_data);
			}
		}
		return $po_data_id;
	}

	/*
	Use 	: Resolved Query
	Date 	: 03 June 2022
	Author 	: Hasmukhi
	*/
	public static function resolvedGeneratedQuery($request)
	{
		$po_id 			= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : "");
		$vendor_id 		= self::where('id',$po_id)->value('vendor_id');
		$remark 		= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : "");
		$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		$request->request->add(['remark' 		=> $remark, 
								'po_id' 		=> $po_id,
								'user_id'		=> $user_id,
								'user_type'		=> $user_type,
								'vendor_id' 	=> $vendor_id,
								'to_user_type' 	=> VENDOR_TYPE,
								'is_resolved_remark'=>1]);
		$data  			= VendorPOQueryGenerateMaster::generateQuery($request);
		$POData 		= VendorPO::find($po_id);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		$po_data_id 	= 0;
		$POData->is_query_generate = $status;
		$POData->query_generate_by = $user_id;
		$POData->query_generate_at = CURRENTDATETIME();
		if($POData->save()){
			$po_data_id = $POData->id;
			$po_no 		= $POData->po_number;
			$title 		= trans('message.PO_QUERY_RESOLVED_TITLE',['NO' => $po_no]);
			$message 	= trans('message.PO_QUERY_RESOLVED_MESSAGE',['NO' => $po_no]);
			$notification_action_id = (new PushNotificationAction)->actionPOQueryResolved;
			$customeData = array("id" => (int)$po_data_id,"status"=>(int)$notification_action_id);
			PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$po_data_id,$notification_action_id,"vendor_po",$title,$message,$customeData);
			VendorPOQueryGenerateMaster::where('po_id',$po_id)->update(['is_resolved' => 1, 'resolved_at' => CURRENTDATETIME() ]);
			SaveCompanyActionLog((new CompanyLog)->actionPOQueryResolved,$po_data_id,"Vendor PO generated query resolved","vendor_po",$user_id_data,$user_name_data);
		}
		return $po_data_id;
	}

	/*
	Use 	: PO quotation data ID
	Date 	: 12 JUly 2022
	Author 	: Hasmukhi
	*/
	public static function quotationPOData($request,$quotation_ids=0,$count=false)
	{
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
		$quotation_ids 	= (isset($quotation_ids) && (!empty($quotation_ids)) ? $quotation_ids : []);
		$data 			= [];
		if(!is_array($quotation_ids) && (!empty($quotation_ids))) {
			$quotation_ids = explode(',',$quotation_ids);
		}
		$query 	= VendorPO::select('id','po_number')->whereIn('quotation_id',$quotation_ids);
		if($user_type == VENDOR_TYPE){
			$query->where('status',1);
		}
		if(!empty($quotation_ids)) {
			$result = $query->get();
			foreach($result as $key=>$value)
			{
				$data[$key]['po_id']	= isset($value->id)&&(!empty($value->id))?$value->id:0;
				$data[$key]['po_number']= isset($value->po_number)&&(!empty($value->po_number))?$value->po_number:"";
			}
		}
		
		return $data;
	}

	/*
	Use 	: get po number
	Date 	: 07 June 2022
	Author 	: Hasmukhi
	*/
	public static function getPONumber($po_id)
	{
		$po_number = self::where('id',$po_id)->value('po_number');
		return $po_number;
	}

	/*
	Use 	: Image upload for Material Receive
	Author 	: Arun Baghel
	Date 	: 18 Aug,2022
	*/
	public static function UploadMaterialImg($REQUEST,$PO_ID=0,$COMPANY_ID=0)
	{
		$CNT 	= (isset($REQUEST->file_cnt) && !empty($REQUEST->file_cnt)) ? $REQUEST->file_cnt : 0;
		$PATH 	= PO_MATERIAL_PATH."/".$PO_ID."/";
		if($CNT > 0){
			for($i=0;$i < $CNT;$i++){
				if($REQUEST->hasFile("file".$i)){
					$FILED_NAME 	= "file".$i;
					$MEDIA_DATA 	= MediaMaster::UploadMedia($REQUEST,$FILED_NAME,$PATH,0,$COMPANY_ID);
					$MEDIA_ID 		= ($MEDIA_DATA) ? $MEDIA_DATA->id : 0;
					if($MEDIA_ID > 0){
						MaterialReceiveMediaMaster::SaveMaterialMedia($PO_ID,$MEDIA_ID);
					}
				}
			}
		}
	}

	/*
	Use 	: PO Acceptance
	Date 	: 02 Sep 2022
	Author 	: Arun
	*/
	public static function poAcceptance($request,$po_id)
	{
		$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		$remark 		= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : "");
		$POData 		= self::find($po_id);
		$po_data_id 	= 0;
		if(!empty($POData)) {
			$POData->po_accepted			= $status;
			$POData->po_accepted_by			= $vendor_id;
			$POData->po_acceptance_remark 	= $remark;
			$POData->po_accepted_at 		= CURRENTDATETIME();
			if($POData->save()) {
				$po_data_id 	= $POData->id;
				$PO_NO 			= $POData->po_number;
				$CREATED_BY 	= $POData->created_by;
				$VENDOR_DATA 	= VendorMaster::find($vendor_id);
				$VENDOR_NAME 	= ($VENDOR_DATA) ? $VENDOR_DATA->name : "";
				$CONTACT_NO 	= ($VENDOR_DATA) ? $VENDOR_DATA->mobile : "";
				if($status == 1){
					$ToEmail 			= CompanyUser::where("companyuserid",$CREATED_BY)->value("email");
					if(!empty($ToEmail)){
						$FromEmail['Email'] = env("MAIL_FROM_ADDRESS");
						$FromEmail['Name'] 	= env("MAIL_FROM_NAME");
						$Subject 			= "PO Acknowledgement- #".$PO_NO;
						$sendEmail      	= Mail::send("vendor::email_template.po_acknoladgement",array("PO_NO"=>$PO_NO,"VENDOR_NAME"=>$VENDOR_NAME,"CONTACT_NO"=>$CONTACT_NO), function ($message) use ($ToEmail,$FromEmail,$Subject) {
							$message->from($FromEmail['Email'], $FromEmail['Name']);
							$message->to($ToEmail);
							$message->subject($Subject);
							
						});
					}
				}
			}
		}
		return $po_data_id;
	}

	/*
	Use 	: Login into LR via orange hrms code 
	Date 	: 17 Sep 2022
	Author 	: Arun
	*/
	public static function lrlogin($postdata){
		$ch 	= curl_init();
		$apiURL = LR_PO_LOGIN_URL;
		$curl 	= curl_init($apiURL);
		curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($postdata));
		
		$response = curl_exec($curl);
		return json_decode($response);
	}

	/*
	Use 	: LR PO approval curl
	Date 	: 14 Sep 2022
	Author 	: Arun
	*/
	public static function lrUpdatePOStatus($postdata,$token){
		$ch 	= curl_init();
		$apiURL = LR_PO_STATUS_UPDATE_URL;
		$curl 	= curl_init($apiURL);
		curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json' , $token ));
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($postdata));
		
		$response = curl_exec($curl);
		return json_decode($response);
	}

	/*
	use 	: PO list
	Author 	: Shubham
	date	: 16-02-2022
	*/
	public static function po_action_by_me_count($user_type=0,$user_id=0,$company_id=0,$location=0)
	{
		$user_ids = CompanyUser::where("assign_to",$user_id)->pluck('companyuserid')->toArray();
		array_push($user_ids,$user_id);
		$data =  UserActivityMatrixMaster::whereIn("user_id",$user_ids)->where("activity_flag",0)->where("current_active",1)->where("record_type",USER_ACTIVITY_MATRIX_PO);
		$data->join('vendor_po', function($join)
		 {
		   $join->on('vendor_po.id', '=', 'user_activity_matrix_master.record_id');
		});
		$data->where(function($data) use ($user_id) {
			$data->where(function($query) use ($user_id) {
				$query->where('vendor_po.status',0);
				$query->where(DB::raw("vendor_po.po_expiry"), '>', Carbon::now()->subDays(PO_EXTENDED_DAYS));
			});
			$data->orwhere(function($query) use ($user_id) {
				$query->where('vendor_po.status','!=',1);
				$query->where(DB::raw("vendor_po.po_expiry"), '>', Carbon::today());
			});
		});
		$data->where('vendor_po.status','!=',2); //Added for Removing Rejected PO @since 17-06-2025
		$data->where(DB::raw("vendor_po.is_close"), '!=', 1);
		if(!empty($location)){
			$data->where("vendor_po.shipping_address_id",$location);
		}
		$SQL = LiveServices::toSqlWithBinding($data,true);
		$result = $data->count();
		return $result;
	}

	/*
	use 	: PO list
	Author 	: Hardik
	date	: 08-01-2023
	*/
	public static function po_status_count($user_type=0,$user_id=0,$company_id=0,$location=0)
	{
		$head_user 		= '';
		$cost_type_user = '';
		$currentDate 	= DATE("Y-m-d");
		if($user_type == COMPANY_USER_TYPE){
			$head_user 		= CompanyUser::getUserData($user_id);
			$cost_type_user	= UserPriceMatrix::GetTypeWisePriceMatrixUser("",$user_id);
		}
		if($user_type == COMPANY_USER_TYPE) {
			$data 	= self::select(	DB::raw("count(0) as count"),
				DB::raw("
					SUM(CASE 
							WHEN (vendor_po.status = 0 and vendor_po.is_approve = 0 and vendor_po.is_close = 0 and vendor_po.po_expiry >= CURRENT_DATE()) THEN 1 ELSE 0
						END) AS po_pending_count,
					SUM(CASE 
							WHEN (vendor_po.status = 4 and vendor_po.is_checked = 1 and vendor_po.po_expiry >= CURRENT_DATE()) THEN 1 ELSE 0
						END) AS po_checked_count,
					SUM(CASE 
							WHEN (vendor_po.status = 5 and vendor_po.is_verify = 1 and vendor_po.po_expiry >= CURRENT_DATE()) THEN 1 ELSE 0
						END) AS po_verified_count,
					SUM(CASE 
							WHEN (vendor_po.is_approve = 1 and vendor_po.is_completed = 0 and vendor_po.po_expiry >= CURRENT_DATE()) THEN 1 ELSE 0
						END) AS po_approve_count,
			        SUM(CASE 
							WHEN (vendor_po.po_expiry >= CURRENT_DATE() and (vendor_po.status = 2 or vendor_po.is_approve = 2 or vendor_po.is_verify = 2 or vendor_po.is_checked = 2)) THEN 1 ELSE 0
						END) AS po_reject_count,
			        SUM(CASE 
							WHEN (vendor_po.is_close=1) THEN 1 ELSE 0
						END) AS po_closed_count,
			        SUM(CASE 
							WHEN (DATE_ADD(vendor_po.po_expiry , INTERVAL 60 DAY) < CURRENT_DATE() and vendor_po.status != 2 and vendor_po.is_approve != 2 and vendor_po.status != 3 and vendor_po.is_approve != 3 and vendor_po.is_completed != 1) THEN 1 ELSE 0
						END) AS po_expired_count,
			        SUM(CASE 
							WHEN (vendor_po.po_expiry >= '".Carbon::now()->subDays(PO_EXTENDED_DAYS)."' and vendor_po.po_expiry < '".Carbon::today()."' and vendor_po.status != 2 and vendor_po.is_approve = 1 and vendor_po.status != 3 and vendor_po.is_approve != 3 and vendor_po.is_completed != 1) THEN 1 ELSE 0
						END) AS po_extended_count,
			        SUM(CASE 
							WHEN (vendor_po.is_completed = 1) THEN 1 ELSE 0
						END) AS po_completed_count"))
			->join('vendor_master as VM','VM.id','vendor_po.vendor_id')
			->leftjoin('company_user as CREATER','CREATER.companyuserid','vendor_po.created_by')
			->where('vendor_po.company_id',$company_id);
			$group_id 			= CompanyUser::where('companyuserid',$user_id)->value('user_type');
			$isAdminRight		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnAdminRights,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
			if ($isAdminRight != true) {
			$data->where(function($query) use ($user_type,$user_id,$head_user,$cost_type_user) {
				if(!empty($head_user)){
					$query->orwhere('vendor_po.created_by',$user_id);
					$query->orWhereIn('CREATER.companyuserid',$head_user);
				}
				if($user_id == CAPEX_USER_ID) {
					$query->orwhere("vendor_po.cost_type",CAPEX_PARAMETER);
				}
			});
			}
			$allowed_locations = (!empty($location))?array($location):getAllowedLocations($user_id);
			if (!empty($allowed_locations)) {
				$data->where(function($query) use ($allowed_locations) {
					$query->WhereIn('vendor_po.shipping_address_id',$allowed_locations);
				});
			}
		} else {
			$data 	= self::select(	DB::raw("count(0) as count"),
						DB::raw("(CASE
									WHEN vendor_po.po_accepted = 0 THEN 0
									WHEN vendor_po.po_accepted = 1 THEN 1
								ELSE 6
							END) AS is_acknowledge"))
				->join('vendor_master as VM','VM.id','vendor_po.vendor_id')
				->leftjoin('company_user as CREATER','CREATER.companyuserid','vendor_po.created_by')
				->leftjoin('department','department.id','CREATER.department_id')
				->leftjoin('designation','designation.id','CREATER.designation_id')
				->where('vendor_po.company_id',$company_id)
				->where(DB::raw("vendor_po.is_approve"), '=', 1)
				->where(DB::raw("vendor_po.status"), '=', 1)
				->groupBy('vendor_po.po_accepted');
			$data->where(function($query) use ($user_type,$user_id) {
				$query->orWhere('vendor_po.created_by_type',$user_type);
				$query->orWhere('vendor_po.created_by',$user_id);
				$query->orWhere('vendor_po.vendor_id',$user_id);
			});
		}
		return $data->get()->toArray();
	}
	 /*
	use 	: SEND PO ACCEPTANCE REMINDER EMAIL TO VENDOR
	Author 	: AXAY SHAH
	date	: 16 DECEMBER 2022
	*/
	public static function SendPoAcceptanceReminderEmail(){
		$CURRENTDATE 				= date("Y-m-d");
		$TWO_DAY_AGO_DATE 			= date('Y-m-d', strtotime('-2 day', strtotime($CURRENTDATE)));
		$FOUR_DAY_AGO_DATE 			= date('Y-m-d', strtotime('-4 day', strtotime($CURRENTDATE)));
		$TWO_DAY_AGO_START_DATE 	= $TWO_DAY_AGO_DATE." 00:00:00";
		$TWO_DAY_AGO_END_DATE 		= $TWO_DAY_AGO_DATE." 23:59:00";
		$FOUR_DAY_AGO_START_DATE 	= $FOUR_DAY_AGO_DATE." 00:00:00";
		$FOUR_DAY_AGO_END_DATE 		= $FOUR_DAY_AGO_DATE." 23:59:00";
		$DATA 						= self::select("vendor_po.id","vendor_po.vendor_id","vendor_po.po_number","vendor_po.po_date","vendor_master.email","vendor_master.name")->where(array("vendor_po.status"=>1,"vendor_po.po_accepted"=>0))
									->where(function($q) use($TWO_DAY_AGO_START_DATE,$TWO_DAY_AGO_END_DATE,$FOUR_DAY_AGO_START_DATE,$FOUR_DAY_AGO_END_DATE){
											return $q->whereBetween("vendor_po.po_date",array($TWO_DAY_AGO_START_DATE,$TWO_DAY_AGO_END_DATE))
											->orWhereBetween("vendor_po.po_date",array($FOUR_DAY_AGO_START_DATE,$FOUR_DAY_AGO_END_DATE));
									})
									->leftJoin("vendor_master","vendor_po.vendor_id","=","vendor_master.id")
									->get()->toArray();
		if(!empty($DATA)){
			foreach($DATA AS $KEY => $VALUE){
				$PO_NO 				= $VALUE['po_number'];
				$PO_DATE 			= Date("Y-m-d",strtotime($VALUE['po_date']));
				$VENDOR_NAME 		= ucwords(strtolower($VALUE['name']));
				$ToEmail 			= $VALUE['email'];
				$FromEmail['Email'] = env("MAIL_FROM_ADDRESS");
				$FromEmail['Name'] 	= env("MAIL_FROM_NAME");
				$Subject 			= "REMINDER FOR PO ACCEPTANCE -#".$PO_NO;
				if(!empty($ToEmail)){
					$sendEmail      	= Mail::send("company::emails.po_acceptance_reminder",array("PO_NO"=>$PO_NO,"VENDOR_NAME"=>$VENDOR_NAME,"PO_DATE"=>$PO_DATE), function ($message) use ($ToEmail,$FromEmail,$Subject) {
						$message->from($FromEmail['Email'], $FromEmail['Name']);
						$message->to($ToEmail);
						$message->subject($Subject);
					});
				}
			}
		}
	}

	/*
	use 	: Advance PO list for web
	Author 	: Arun
	date	: 16-02-2022
	*/
	public static function advancePOListWeb($request,$user_type,$user_id)
	{
		$data 	= self::po_advance_list($request,$user_type,$user_id);
		return DataTables::of($data)
		->addIndexColumn()
		->editColumn('vendor_code',function($row) use ($user_type) {
			if($user_type == COMPANY_USER_TYPE) {
				$linktext = '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row->vendor_id)]).'" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.'"><b class="text-sm">'.$row->vendor_code.'</b></a>';
			} else {
				$linktext = '<span title="View Vendor Details" class="view-details text-sm">'.$row->vendor_code.'</span>';
			}
			return $linktext;
		})
		->editColumn('po_number',function($row) use ($user_type) {
			$routeVendorPODetail 	= ($user_type == COMPANY_USER_TYPE) ? route('company.users.po.view-po',['id'=>encode($row->id)]) : route('vendor.po.get-by-id',['id'=>encode($row->id)]);
			$linktext = '<a title="View PO Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeVendorPODetail.'"  data-title="'.__('company::vendor_po.po_no').'# '.$row->po_number.'"><b class="text-sm">'.$row->po_number.'</b></a>';
			return $linktext;
		})
		->editColumn('discount_amount',function($row) {
			if($row['is_open_po'] == 1){
				return "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='YES'>YES</span>";
			} else {
				return "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='NO'>NO</span>";
			}
		})
		->addColumn('is_approve_btn', function ($row) {
			if ($row['is_approve']==1) {
				return '<span class="badge badge-glow pandding-approval bg-success point-cursor" data-row="'.$row["id"].'">Approve</span>';
			} elseif($row['is_approve']==2) {
				return '<span class="badge badge-glow pandding-approval bg-danger point-cursor" data-row="'.$row["id"].'">Rejected</span>';
			}else{
				return '<span style="cursor:pointer" class="badge badge-glow pandding-approval bg-warning point-cursor" data-row="'.$row["id"].'">Pending</span>';
			}
		})
		->editColumn('cost_type',function($row) {
			$cost_type = "-";
			if (isset($row['cost_type']) && ($row['cost_type'] == CAPEX_PARAMETER)) {
				$cost_type  = "<span class='badge badge-glow bg-primary bg-darken-2' data-toggle='tooltip' title='Capex'>Cex.</span>";
			} else if($row['cost_type'] == OPEX_PARAMETER) {
				$cost_type  = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip' title='Opex'>Oex.</span>";
			}
			return $cost_type;
		})
		->addColumn('status_by',function($row) {
			$status_by = $row->create_by_name;
			if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2) || ($row['is_capex_approve'] == 2)) {
				if ($row['is_checked'] == 2) {
					$status_by = $row->checked_by_name;
				} else if ($row['is_verify'] == 2) {
					$status_by = $row->verified_by_name;
				} else if ($row['is_approve'] == 2) {
					$status_by = $row->approved_by_name;
				}  else if($row['is_capex_approve'] == 2) {
					$status_by = $row->capex_approved_by_name;
				}
			} else if (isset($row['is_capex_approve']) && ($row['is_capex_approve'] == 1)) {
				$status_by = $row->capex_approved_by_name;
			} else if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
				$status_by = $row->approved_by_name;
			} else if( isset($row['is_close']) && $row['is_close'] == 1) {
				$status_by = $row->approved_by_name;
			} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
				$status_by = $row->verified_by_name;
			} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
				$status_by = $row->checked_by_name;
			}
			return $status_by;
		})
		->addColumn('status_at',function($row) {
			$status_at = "-";
			if($row['created_at'] != "0000-00-00 00:00:00" && !empty($row['created_at'])) {
				$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['created_at']));
			}
			if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2) || ($row['is_capex_approve'] == 2)) {
				if ($row['is_checked'] == 2) {
					if($row['checked_at'] != "0000-00-00 00:00:00" && !empty($row['checked_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['checked_at']));
					}
				} else if ($row['is_verify'] == 2) {
					if($row['verify_at'] != "0000-00-00 00:00:00" && !empty($row['verify_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['verify_at']));
					}
				} else if ($row['is_approve'] == 2) {
					if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
					}
				} else if ($row['is_capex_approve'] == 2) {
					if($row['capex_approved_at'] != "0000-00-00 00:00:00" && !empty($row['capex_approved_at'])){
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['capex_approved_at']));
					}
				}
			} else if (isset($row['is_capex_approve']) && ($row['is_capex_approve'] == 1)) {
				if($row['capex_approved_at'] != "0000-00-00 00:00:00" && !empty($row['capex_approved_at'])){
					$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
				}
			} else if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
				if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])){
					$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
				}
			} else if( isset($row['is_close']) && $row['is_close'] == 1) {
				if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])){
					$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
				}
			} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
				if($row['verify_at'] != "0000-00-00 00:00:00" && !empty($row['verify_at'])){
					$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['verify_at']));
				}
			} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
				if($row['checked_at'] != "0000-00-00 00:00:00" && !empty($row['checked_at'])){
					$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['checked_at']));
				}
			}
			return $status_at;
		})
		->addColumn('status',function($row) {
			$c_status_name 		= '';
			$status_name = "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
			if (isset($row['is_capex_approve']) && ($row['is_approve'] == 1) && ($row['is_capex_approve'] == 0) && ($row['cost_type'] == CAPEX_PARAMETER)) {
				$c_status_name 	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Capex Approve Pending'>Capex Approve Pending</span>";
			}
			if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2) || ($row['is_capex_approve'] == 2)) {
				$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Rejected'>R</span>";
			} else if(isset($row['is_completed']) && $row['is_completed'] == 1){
				$status_name  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Completed'>COM</span>";
			} else if( isset($row['is_close']) && $row['is_close'] == 1) {
				$status_name  	= "<span class='badge badge-glow bg-dark' data-toggle='tooltip' title='Closed'>C</span>";
			} else if(isset($row['is_expired']) && $row['is_expired'] == 1 && $row['invoiceGenerateFlag'] != 1){
				$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Expired'>Ex</span>";
			} else if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
				$status_name  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Approved'>A</span>";
			} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
				$status_name  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Verified'>V</span>";
			} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
				$status_name  	= "<span class='badge badge-glow bg-info' data-toggle='tooltip' title='Checked'>CK</span>";
			}
			return $status_name.' '.$c_status_name;
		})
		->addColumn('po_accepted',function($row) {
			if(isset($row['po_accepted']) &&($row['po_accepted'] == 0)) {
				$status_name  	= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
			} else if (isset($row['po_accepted']) && ($row['po_accepted'] == 1)) {
				$status_name  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Accepted'>A</span>";
			} else if( isset($row['po_accepted']) && ($row['po_accepted']== 2)) {
				$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Decliend'>R</span>";
			} 
			return $status_name;
		})
		->addColumn('created_by_name',function ($row) {
			if($row["created_by_type"] == COMPANY_USER_TYPE){
				$created_by_name= CompanyUser::where('companyuserid',$row["created_by"])->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
			} else {
				$created_by_name= VendorMaster::where('id',$row["created_by"])->value('name');
			}
			return $created_by_name;
		})
		->addColumn('action', function ($row) use ($user_type,$user_id) {
			// $row->encid = encode($row['id']);
			$action = ['row' => $row,'user_type' => $user_type,'user_id' => $user_id];
			if($user_type == COMPANY_USER_TYPE){
				return view("company::po.advance-action", $action)->render();
			} else {
				return view("vendor::po.advance-action", $action)->render();
			}
		})
		->rawColumns(['state_country','vendor_code','discount_amount','po_accepted','is_approve_btn','status','po_number','action','cost_type'])
		->make(true);
	}

	/*
	use 	: PO list
	Author 	: Hasmukhi
	date	: 16-02-2022
	*/
	public static function po_advance_list($request,$user_type=0,$user_id=0,$fromPDFGeneration=0)
	{
		$is_approval 	= (isset($request->is_approval)) ?  $request->is_approval : "-1";
		$vendor_name 	= (isset($request->vendor_name) && (!empty($request->vendor_name)) ) ?  $request->vendor_name : "";
		$keyword 		= (isset($request->keyword) && (!empty($request->keyword)) ) ?  $request->keyword : "";
		$company_id 	= (isset($request->user->company_id) && (!empty($request->user->company_id)) ? $request->user->company_id : 0);
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$po_record_id 	= (isset($request->po_id) && !empty($request->po_id)) ? $request->po_id : 0;
		$company_id 	= (isset($request->company_id) && (!empty($request->company_id)) ? $request->company_id : $company_id);
		$quotation_no 	= (isset($request->quotation_no) && (!empty($request->quotation_no)) ? $request->quotation_no : "");
		$stage_name 	= (isset($request->stage_name) && (!empty($request->stage_name)) ? $request->stage_name : 0);
		$cost_type 		= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
		$head_user 		= '';
		$cost_type_user = '';
		if($user_type == COMPANY_USER_TYPE){
			$head_user 		= CompanyUser::getUserData($user_id);
			$cost_type_user	= UserPriceMatrix::GetTypeWisePriceMatrixUser("",$user_id);
		}
		$data 	= self::select(	'vendor_po.*',
								DB::raw("CP.para_value as cost_type_name"),
								'VM.vendor_code','VM.name','VM.mobile',
								DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
								DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by"),
								DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
								DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
								DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS create_by_name"),
								DB::raw("CONCAT(CLOSER.firstname,' ',CLOSER.lastname) AS closed_by_name"),
								DB::raw("CONCAT(CAPEX_USER.firstname,' ',CAPEX_USER.lastname) AS capex_approved_by_name"),
								"department.name as creater_department_name",
								"designation.name as creater_designation_name",
								"CREATER.mobile as creater_mobile",
								'QM.quotation_no',
								'QM.id as quotation_id',
								'requisition_master.requisition_no',
								//requisition_master.shipping_address_id',
								'requisition_master.id as requisition_id',
								'requisition_master.title as requisition_title',
								DB::raw("CONCAT(CB.address1,' ,',CB.address2,' ,',CB_CM.city,' ,',CB_SM.state_name,' ,',CB_CN.country_name,' ,',CB.zipcode) as full_address"),
								'CB.state',
								DB::raw("CONCAT(CBS.address1,' ,',CBS.address2,' ,',CBS_CM.city,' ,',CBS_SM.state_name,' ,',CBS_CN.country_name,' ,',CBS.zipcode) as shipping_address"),
								'CBS.ho_name as shipping_branch_name',
								'CB_SM.gst_state_code_id as com_state_code',
								'CB_CM.city as branch_city_name',
								'CB_CN.country_name as branch_country_name',
								'CB_SM.state_name as branch_state_name',
								'CB.gst_no as branch_gst_no',
								'CB.cin_no as branch_cin_no',
								'CB.zipcode as branch_zipcode',
								'CB.ho_name as branch_name',
								'state_master.gst_state_code_id as ven_state_code',
								'VB.ho_name as vendor_branch_title',
								'VB.gst_registered',
								'VB.gst_no as vendor_gst_no',
								'company.company_logo',
								'company.company_name',
								'requisition_master.requisition_no',
								'VB.address as vendor_branch_address_data',
								DB::raw("VB.address as vendor_branch_address"),
								DB::raw("CP_ADV.para_value as advance_type_name"),
								DB::raw("(
											CASE WHEN vendor_po.is_approve = 1 THEN 1
												WHEN (vendor_po.is_approve = 2 OR vendor_po.is_checked = 2 OR vendor_po.is_verify = 2) THEN 2
												WHEN vendor_po.is_verify = 1 THEN 5
												WHEN vendor_po.is_close = 1 THEN 3
												WHEN vendor_po.is_checked = 1 THEN 4
											ELSE 0
										END) AS status_name"),
								DB::raw("(CASE WHEN (vendor_po.is_approve > 0 OR vendor_po.is_checked > 0 OR vendor_po.is_verify > 0) THEN 0
									ELSE 1 END) AS is_edit"))
						->join('vendor_master as VM','VM.id','vendor_po.vendor_id')
						->leftjoin('company_branches as CB','CB.id','vendor_po.branch_id')
						->leftjoin('company_master as company','company.id','vendor_po.company_id')
						->leftjoin('vendor_branches as VB','VB.id','vendor_po.vendor_branch_id')
						->leftJoin("country_master","VB.country","=","country_master.country_id")
						->leftJoin("state_master","VB.state","=","state_master.state_id")
						->leftJoin("city_master","VB.city","=","city_master.city_id")
						->leftJoin("country_master as CB_CN","CB.country","=","CB_CN.country_id")
						->leftJoin("state_master as CB_SM","CB.state","=","CB_SM.state_id")
						->leftJoin("city_master as CB_CM","CB.city","=","CB_CM.city_id")
						->leftjoin('quotation_master as QM','QM.id','vendor_po.quotation_id')
						->leftjoin('company_user as CREATER','CREATER.companyuserid','vendor_po.created_by')
						->leftjoin('department','department.id','CREATER.department_id')
						->leftjoin('designation','designation.id','CREATER.designation_id')
						->leftjoin('company_parameter as CP_ADV','vendor_po.advance_type','CP_ADV.para_id')
						->leftJoin("requisition_master" ,function($SqlQuery) {
							$SqlQuery->on('QM.requisition_id','requisition_master.id');
						})
						->leftjoin('company_branches as CBS','CBS.id','vendor_po.shipping_address_id')
						->leftJoin("country_master as CBS_CN","CBS.country","=","CBS_CN.country_id")
						->leftJoin("state_master as CBS_SM","CBS.state","=","CBS_SM.state_id")
						->leftJoin("city_master as CBS_CM","CBS.city","=","CBS_CM.city_id")
						->leftjoin('company_user as APPROVER','vendor_po.approved_by','APPROVER.companyuserid')
						->leftjoin('company_user as CHECKER','vendor_po.checked_by','CHECKER.companyuserid')
						->leftjoin('company_user as VERIFIER','vendor_po.verify_by','VERIFIER.companyuserid')
						->leftjoin('company_user as CLOSER','vendor_po.closed_by','CLOSER.companyuserid')
						->leftjoin('company_user as CAPEX_USER','vendor_po.capex_approved_by','CAPEX_USER.companyuserid')
						->leftjoin('company_parameter as CP','CP.para_id',"vendor_po.cost_type")
						->where('vendor_po.company_id',$company_id);
		
		if($user_id == CAPEX_USER_ID) {
			$data->where("vendor_po.cost_type",CAPEX_PARAMETER);
		}
		$data->where(DB::raw("vendor_po.status"), '=', 1);
		$data->where(DB::raw("vendor_po.is_approve"), '=', 1);
		$data->where(DB::raw("vendor_po.po_accepted"), '=', 1);
		$data->where(DB::raw("vendor_po.advance_amount"), '>', 0);
		/*if(isset($is_approval)) {
			if($is_approval == 1) {
				$data->where(DB::raw("vendor_po.status"), '=', $is_approval);
			} else if($is_approval == 0) {
				$data->where(DB::raw("vendor_po.status"), '=', 0);
			} else if($is_approval == 4) {
				$data->where(DB::raw("vendor_po.status"), '=', 4);
			} else if($is_approval == 5) {
				$data->where(DB::raw("vendor_po.status"), '=', 5);
			} else if($is_approval == 2) {
				$data->where(DB::raw("vendor_po.status"), '=', $is_approval);
			} 
		}*/
		/*if($user_type == COMPANY_USER_TYPE) {
			$data->where(function($query) use ($user_type,$user_id,$head_user,$cost_type_user) {
				if(!empty($head_user)){
					$query->orwhere('vendor_po.created_by',$user_id);
					$query->orWhereIn('CREATER.companyuserid',$head_user);
				}
				if(!empty($cost_type_user)) {
					$query->orWhereIn('CREATER.companyuserid',$cost_type_user);
				}
			});
		} else {
			$data->where(function($query) use ($user_type,$user_id) {
				$query->orWhere('vendor_po.created_by_type',$user_type);
				$query->orWhere('vendor_po.created_by',$user_id);
				$query->orWhere('vendor_po.vendor_id',$user_id);

			});
		}*/
		if(!empty($cost_type)) {
			if($cost_type != ALL_PARAMETER) {
				$data->where(DB::raw("vendor_po.cost_type"), $cost_type);
			}
		}
		
		if($stage_name == CHECKER) {
			if (!empty($start_date) && !empty($end_date)) {
				$data->whereBetween('vendor_po.checked_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
			} elseif (!empty($start_date)) {
				$data->where('vendor_po.checked_at', ">=", $start_date." 00:00:00")
					->where("vendor_po.checked_at", "<=", $start_date." 23:59:59");
			} elseif (!empty($end_date)) {
				$data->where('vendor_po.checked_at', ">=", $end_date." 00:00:00")
						->where("vendor_po.checked_at", "<=", $end_date." 23:59:59");
			}
		} else if($stage_name == VERIFIER) {
			if (!empty($start_date) && !empty($end_date)) {
				$data->whereBetween('vendor_po.verify_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
			} elseif (!empty($start_date)) {
				$data->where('vendor_po.verify_at', ">=", $start_date." 00:00:00")
					->where("vendor_po.verify_at", "<=", $start_date." 23:59:59");
			} elseif (!empty($end_date)) {
				$data->where('vendor_po.verify_at', ">=", $end_date." 00:00:00")
						->where("vendor_po.verify_at", "<=", $end_date." 23:59:59");
			}
		} else if($stage_name == APPROVER) {
			if (!empty($start_date) && !empty($end_date)) {
				$data->whereBetween('vendor_po.approved_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
			} elseif (!empty($start_date)) {
				$data->where('vendor_po.approved_at', ">=", $start_date." 00:00:00")
					->where("vendor_po.approved_at", "<=", $start_date." 23:59:59");
			} elseif (!empty($end_date)) {
				$data->where('vendor_po.approved_at', ">=", $end_date." 00:00:00")
						->where("vendor_po.approved_at", "<=", $end_date." 23:59:59");
			}
		} else {
			if (!empty($start_date) && !empty($end_date)) {
				$data->whereBetween('vendor_po.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
			} elseif (!empty($start_date)) {
				$data->where('vendor_po.created_at', ">=", $start_date." 00:00:00")
					->where("vendor_po.created_at", "<=", $start_date." 23:59:59");
			} elseif (!empty($end_date)) {
				$data->where('vendor_po.created_at', ">=", $end_date." 00:00:00")
						->where("vendor_po.created_at", "<=", $end_date." 23:59:59");
			}
		}
		if (isset($request->po_number) && !empty($request->po_number)) {
			$data->where("vendor_po.po_number","LIKE","%".trim($request->po_number)."%");
		}
		if (isset($request->vendor_code) && !empty($request->vendor_code)) {
			$data->where("VM.vendor_code","LIKE","%".trim($request->vendor_code)."%");
		}
		if (isset($keyword) && !empty($keyword)) {
			$data->where(function($query) use ($keyword) {
				$query->where("VM.name","like","%".trim($keyword)."%");
				$query->orWhere("vendor_po.po_number","like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("QM.quotation_no"), 'like', "%{$keyword}%");
				$query->orWhere(DB::raw("requisition_master.requisition_no"), 'like', "%{$keyword}%");
			});
		}
		if (isset($request->is_open_po) && $request->is_open_po != "") {
			$data->where(DB::raw("vendor_po.is_open_po"),intval($request->is_open_po));
		}
		if (isset($request->rcm_applicable) && $request->rcm_applicable != "") {
			$data->where(DB::raw("vendor_po.rcm_applicable"),intval($request->rcm_applicable));
		}
		return $data;
	}

	/*
	Use 	: Invoice List
	Author 	: Arun
	Date	: 02 Nov 2022
	*/
	public static function paymentExportList($request,$user_type=0,$user_id=0,$po_id) {
		$group_id 		= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		$status_name	= 0;
		$head_user 		= '';
		if($user_type == COMPANY_USER_TYPE) {
			$head_user 	= CompanyUser::getUserData($user_id);
			if(isset($cost_type) && $cost_type == CAPEX_PARAMETER){
				$head_user[] = CAPEX_USER_ID;
			}
		}
		if(!empty($po_id)){
			$data 	= self::select(
				'vendor_po.*',
				'vendor_po.vendor_branch_id',
				'VM.vendor_code',
				'VM.name as vendor_name',
				'VM.mobile as vendor_mobile',
				'VM.email',
				'VM.ons_code',
				'VB.name_of_bank',
				'VB.branch_account_no as vendor_account_no',
				'VB.ifsc_code',
				'CP.para_value as cost_type',
				'vendor_po.updated_at'
				)
				->leftjoin('company_branches as CB','vendor_po.shipping_address_id',"CB.id")
				->leftjoin('vendor_master as VM','vendor_po.vendor_id',"VM.id")
				->leftjoin('vendor_banks as VB','VB.vendor_id',"VM.id")
				->leftjoin('company_parameter as CP','CP.para_id',"vendor_po.cost_type");

			if(!empty($po_id) && count($po_id) > 0){
				$data->whereIn("vendor_po.id", $po_id);
			}
		}
		
		//LiveServices::toSqlWithBinding($data);
		$data 	= $data->orderBy('vendor_po.id','desc')->get();
		
		return $data;
	}

	/*
	Use 	: Update status to LR
	Date 	: 02 Sep 2022
	Author 	: Arun
	*/
	public static function updateLRStatus($request,$po_id)
	{
		$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		$POData 		= self::find($po_id);
		$po_data_id 	= 0;
		if(!empty($POData)) {
			if($POData->sync_lr_status == 0)
			{
				/*-------- LR Po status update API --------*/
				$loginRequest = array("username"=>$request->user()->orange_hrms_code,"from_bams"=>1);
				$loginData = self::lrlogin($loginRequest);
				if(isset($loginData->data->token) && !empty($loginData->data->token))
				{
					$authorization = "authorization: Bearer ".$loginData->data->token;
					$postRequest = array("po_number"=>$POData->po_number,"lr_record_id"=>$POData->lr_record_id,"status"=>$POData->status);
					$res = self::lrUpdatePOStatus($postRequest,$authorization);
					if((isset($res->code) && $res->code == 200) && (isset($res->data) && $res->data == 1)){
						$POData->sync_lr_status			= $status;
						if($POData->save()) {
							$po_data_id 	= $POData->id;
						}
					}
				}
				/*--------------------------------------*/
			}
		}
		return $po_data_id;
	}

	/*
	Use 	: Get Ho approval flag
	Date 	: 01 March 2023
	Author 	: Arun
	*/
	public static function checkHoApproval($po_id,$user_id=0,$group_id=COMPANY_USER_TYPE,$MatrixData) {

		$ho_approval_flag 	= 0;
		if(PO_HO_VERIFICATION == true) {
			$user_department 	= CompanyUser::where('companyuserid',$user_id)->value('department_id');
			$allowedHoApproval 	= Department::where("id",$user_department)->where("status",1)->value("ho_approval");
			$is_department_ho_approve 		= self::checkHoApprovalDepartment($po_id);
			if($allowedHoApproval == 0 || $is_department_ho_approve == 0){
				return $ho_approval_flag;
			}
			$po_data 	= self::select('vendor_po.id',
									'vendor_po.is_checked',
									'vendor_po.is_verify',
									'vendor_po.is_approve',
									'vendor_po.is_ho_approve',
									'vendor_po.ho_approve_by',
									'vendor_po.is_approve',
									'vendor_po.is_capex_approve',
									'department.ho_approval',
									'company_user.department_id')
				->leftjoin('company_user','company_user.companyuserid','vendor_po.created_by')
				->leftjoin('department','department.id','company_user.department_id')
				->where('vendor_po.id',$po_id)
				->first();
			if($po_data->ho_approval == 1 && $po_data->is_approve != 2 && $po_data->is_verify != 2 && $po_data->is_ho_approve == 0) {
				$isHOApproveRight		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnHOApprovalRights,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				if($isHOApproveRight == true && in_array($user_id, $MatrixData)){
					$ho_approval_flag = 0;
				} else {
					//if($po_data->is_approve == 0 && isset($MatrixData[4]) &&  $user_id != $MatrixData[4] && $isHOApproveRight == true && $po_data->department_id == $user_department){
					if (((count($MatrixData)  == 2 && $po_data->is_approve != 1 && $user_id != $MatrixData[4]) || (count($MatrixData)  == 3 && $po_data->is_verify != 1 && $user_id != $MatrixData[3]) || (count($MatrixData)  == 4 && $po_data->is_checked == 1 && $user_id != $MatrixData[2])) && $isHOApproveRight == true && $po_data->department_id == $user_department) {
						$ho_approval_flag = 1;
					} elseif($po_data->is_verify == 0 && isset($MatrixData[3]) &&  $user_id == $MatrixData[3]){
						$ho_approval_flag = 2;
					} elseif($po_data->is_approve == 0 && isset($MatrixData[4]) &&  $user_id == $MatrixData[4]){
						$ho_approval_flag = 2;
					} elseif($user_id == CAPEX_USER_ID && $po_data->is_approve == 1 && $po_data->is_capex_approve == 0){
						$ho_approval_flag = 2;
					}
				}
			}
		}
		return $ho_approval_flag;
	}

	/*
	Use 	: Check Ho approval for user department
	Date 	: 03 March 2023
	Author 	: Arun
	*/
	public static function checkHoApprovalDepartment($po_id) {
		$Ho_approval_count 	= self::select('vendor_po.id',)
			->leftjoin('company_user','company_user.companyuserid','vendor_po.created_by')
			->leftjoin('company_user_branch_map','company_user_branch_map.company_user_id','company_user.companyuserid')
			->leftjoin('company_branches','company_branches.id','company_user_branch_map.branch_id')
			->leftjoin('department','department.id','company_user.department_id')
			->where('vendor_po.id',$po_id)
			->where('department.ho_approval',1)
			->where('company_user_branch_map.is_default',1)
			->where('company_branches.is_head_qtr','!=',1)
			->count();
		if (PO_HO_VERIFICATION == true) {
			return $Ho_approval_count;
		} else {
			return false;
		}
	}

	/*
	use 	: Assing PO to User
	Author 	: Hardik
	date	: 31/05/23
	*/
	public static function assignUser($request,$user_type,$user_id=0,$po_ids=0)
	{
		try {
			DB::beginTransaction();
			self::whereIn('id',$po_ids)->update(['assign_to'=>$request->assign_to,'updated_by'=>$user_id,'updated_by_type'=>$user_type]);

			CompanyUser::where('companyuserid',$request->user_id)->update(['assign_to'=>$request->assign_to]);

			DB::commit();
			return true;
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			DB::rollBack();
			return $e;
		}
	}

	/*
	Use 	: Vendor Po Ledger Report
	Date	: 25/09/2023
	Author 	: Arun Baghel
	*/
	public static function poLedgerReport($request,$user_type=0,$user_id=0,$count=0) {

		$vendor_code 			= (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : 0);
		$vendor_name 			= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : 0);
		$amount_filter 			= (isset($request->amount_filter) && (!empty($request->amount_filter)) ? $request->amount_filter : "");
		$amount 				= (isset($request->amount) && (!empty($request->amount)) ? $request->amount : "");
		
		$start_date 			= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : '';
		$end_date 				= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : '';

		$data 	= self::select(
					\DB::raw("SUM(vendor_po.gross_amount) as gross_amount"),
					\DB::raw("COUNT(vendor_po.id) as no_of_po"),
					"VM.id AS vendor_id",
					"VM.vendor_code",
    				"VM.name AS vendor_name",
    				"VM.is_msme_act",
			)
		->leftjoin('vendor_master as VM','vendor_po.vendor_id','VM.id')
		->where('vendor_po.status','!=',2)
		->groupBy('VM.id');

		if (!empty($start_date) && !empty($end_date)) {
			$data->whereBetween('vendor_po.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$data->where('vendor_po.created_at', ">=", $start_date." 00:00:00")
				->where("vendor_po.created_at", "<=", $start_date." 23:59:59");
		} elseif (!empty($end_date)) {
			$data->where('vendor_po.created_at', ">=", $end_date." 00:00:00")
					->where("vendor_po.created_at", "<=", $end_date." 23:59:59");
		}

		if(!empty($vendor_code)) {
			$data->Where("VM.vendor_code","like","%".$vendor_code."%");
		}

		if(!empty($vendor_name)) {
			$data->Where("VM.name","like","%".$vendor_name."%");
		}
		if(!empty($amount_filter) && !empty($amount)) {
			$data->having("gross_amount",$amount_filter,$amount);
		}
		$result         = [];
        if(isset($count) && $count == 1){
            $result = $data->get()->count();
        } else {
            $start      = ($request->start) ? $request->start : 0;
            $length     = ($request->length) ? $request->length : 10;
			if($count == 0) {
                $data   = $data->skip($start)->take($length);
            }
            $result = $data->orderBy('VM.is_msme_act','DESC')->orderBy('gross_amount','DESC')->get()->toArray();
        }
        return $result;
	}

	/*
	Use 	: Vendor Po List
	Date	: 25/09/2023
	Author 	: Arun Baghel
	*/
	public static function vendor_po_list($request) {
		$data 					= [];
		$vendor_id 				= (isset($request->id) && (!empty($request->id)) ? decode($request->id) : 0);
		$vendor_name 			= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : 0);
		$start_date 			= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : '';
		$end_date 				= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : '';
		if (!empty($vendor_id)) {
			$data 	= self::select(
						"vendor_po.id",
						"vendor_po.po_number",
						"vendor_po.gross_amount",
						"vendor_po.status",
						"vendor_po.is_checked",
						"vendor_po.checked_at",
						"vendor_po.is_verify",
						"vendor_po.verify_at",
						"vendor_po.is_ho_approve",
						"vendor_po.ho_approve_at",
						"vendor_po.is_approve",
						"vendor_po.approved_at",
						"vendor_po.is_close",
						"vendor_po.closed_at",
						"vendor_po.is_completed",
						"vendor_po.is_capex_approve",
						"vendor_po.capex_approved_at",
						"vendor_po.created_at",
						"vendor_po.updated_at",
						"vendor_po.updated_by",
						"vendor_po.updated_by_type",
						"vendor_po.cost_type",
						"VM.id AS vendor_id",
						"VM.vendor_code",
	    				"VM.name AS vendor_name",
	    				"VM.is_msme_act",
	    				DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS create_by_name"),
	    				DB::raw("CONCAT(UPDATOR.firstname,' ',UPDATOR.lastname) AS updated_by_name"),
	    				DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
						DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
						DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
						DB::raw("CONCAT(CLOSER.firstname,' ',CLOSER.lastname) AS closed_by_name"),
						DB::raw("CONCAT(CAPEX_USER.firstname,' ',CAPEX_USER.lastname) AS capex_approved_by_name"),
	    				DB::raw("DATE(vendor_po.created_at) AS created_date"),
	    				DB::raw("DATE(vendor_po.updated_at) AS updated_date")
				)
			->leftjoin('vendor_master as VM','vendor_po.vendor_id','VM.id')
			->leftjoin('company_user as CREATER','CREATER.companyuserid','vendor_po.created_by')
			->leftjoin('company_user as UPDATOR','UPDATOR.companyuserid','vendor_po.updated_by')
			->leftjoin('company_user as CHECKER','vendor_po.checked_by','CHECKER.companyuserid')
			->leftjoin('company_user as VERIFIER','vendor_po.verify_by','VERIFIER.companyuserid')
			->leftjoin('company_user as APPROVER','vendor_po.approved_by','APPROVER.companyuserid')
			->leftjoin('company_user as CLOSER','vendor_po.closed_by','CLOSER.companyuserid')
			->leftjoin('company_user as CAPEX_USER','vendor_po.capex_approved_by','CAPEX_USER.companyuserid')
			->where('vendor_po.vendor_id',$vendor_id)
			->where('vendor_po.status','!=',2);
			if (!empty($start_date) && !empty($end_date)) {
				$data->whereBetween('vendor_po.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
			} elseif (!empty($start_date)) {
				$data->where('vendor_po.created_at', ">=", $start_date." 00:00:00")
					->where("vendor_po.created_at", "<=", $start_date." 23:59:59");
			} elseif (!empty($end_date)) {
				$data->where('vendor_po.created_at', ">=", $end_date." 00:00:00")
						->where("vendor_po.created_at", "<=", $end_date." 23:59:59");
			}
			$data 	= 	$data->orderBy('vendor_po.created_at','asc')->get()->toArray();
		}
		return $data;
	}

	/**
	 * to fetch po number and status based on lr_record_id for LR.
	 * @author  JAIMIN PARIKH
	 * @since  06-11-2024
	 * @param mixed $request
	 * @return mixed
	 */
	public static function checkPOStatus($request){
		$ids			=	json_decode($request->ids);
		$data		=	self::select("lr_record_id","po_number","status")->whereIN("lr_record_id",$ids)->get()->toArray();
		return $data;
	}

	/*
	Use 	: Change Status
	Date 	: 13/12/2024
	Author 	: Nishit
	*/
	public static function ChangeStatus($request,$vendor_id) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		$VendorData 	= self::find($vendor_id);
		$change_by 		= UserNameByUserType($user_type);
		if (!empty($VendorData)) {
				$VendorData->status = 0;
				$VendorData->is_verify = 0;
				$VendorData->verify_by = null;
				$VendorData->verify_at = null;
				$VendorData->is_approve = 0;
				$VendorData->approved_by = null;
				$VendorData->approved_at = null;
				$VendorData->is_checked = 0;
				$VendorData->checked_by = null;
				$VendorData->checked_at = null;
				$VendorData->save();
				SaveCompanyActionLog((new CompanyLog)->actionVendorChangeStatus,$vendor_id,$request->remark,"vendor_po",$user_id_data,$user_name_data);
				return $VendorData->status;
		}
	}

	/*
	Use 	: Po  Extend  Day
	Date 	: 17/12/2024
	Author 	: Nishit
	*/
	public static function extendDay($request, $vendor_id) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id_data 	= UserIdByUserType($user_type);

		$vendorData = self::find($vendor_id);
		$user_name_data	= UserNameByUserType($user_type);
		if ($vendorData && !empty($vendorData->po_expiry)) {
			$date = new \DateTime($vendorData->po_expiry);
			$daysToAdd = (int) $request->input('day', 0); 
			$date->modify("+{$daysToAdd} days");
			$vendorData->po_expiry = $date->format('Y-m-d');
			$vendorData->save();
			SaveCompanyActionLog((new CompanyLog)->actionVendorPOEdit,$vendor_id,$request->remark,"vendor_po",$user_id_data,$user_name_data);
			return $vendorData->po_expiry;
		}
		return null; 
	}


		/*
	Use 	: Change Open PO
	Date 	: 27/12/2024
	Author 	: Nishit
	*/
	public static function OpenPo($request,$vendor_id) {
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		$VendorData 	= self::find($vendor_id);
		$change_by 		= UserNameByUserType($user_type);
		if (!empty($VendorData)) {
			if ($VendorData->is_open_po == 0) {
				$VendorData->is_open_po = 1;
				$VendorData->save();
				SaveCompanyActionLog((new CompanyLog)->actionVendorChangeStatus,$vendor_id,"vendor_po",$user_id_data,$user_name_data);
				return $VendorData->is_open_po;
			} else {
				$VendorData->is_open_po = 0;
				$VendorData->save();
				SaveCompanyActionLog((new CompanyLog)->actionVendorChangeStatus,$vendor_id,"vendor_po",$user_id_data,$user_name_data);
				return $VendorData->is_open_po;
			}
		}
	}
}
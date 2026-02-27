<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use DataTables;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\Entities\StateMaster;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorBranches;
use App\Models\MediaMaster;
use App\Models\MasterCodes;
use Modules\Company\Entities\RequisitionItemDetail;
use Modules\Company\Entities\RequisitionVendorDetail;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\QuotationItemDetail;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\RequisitionMediaMaster;
use Modules\Company\Entities\QuotationMediaMaster;
use App\Facades\LiveServices;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use App\Classes\SendSMS;
use App\Models\SendSMSAction;
use Modules\Company\Entities\CompanyLog;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class RequisitionMaster extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'requisition_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= 	true;

	public function getCreatedAtAttribute($date)
	{
		return date('Y-m-d H:i:s',strtotime($date));
	}
	public function getUpdatedAtAttribute($date)
	{
		 return date('Y-m-d H:i:s',strtotime($date));
	}
	/*
	use 	: store vendor branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function StoreRequsition($request,$id=0,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		try {
			$code_data 				= MasterCodes::getMasterCode(MASTER_CODES_REQUISITION);
			$requisition_no			= $code_data->prefix . LeadingZero($code_data->code_value + 1);
			$company_id 			= (isset($request->company_id) && (!empty($request->company_id)) ? $request->company_id : 0 );
			$title 					= (isset($request->title) && (!empty($request->title)) ? $request->title : NULL);
			$company_branch_id 		= (isset($request->company_branch_id) && (!empty($request->company_branch_id)) ? $request->company_branch_id : 0 );
			$shipping_address_id 	= (isset($request->shipping_address_id) && (!empty($request->shipping_address_id))?$request->shipping_address_id : 0);
			$cost_type 				= (isset($request->cost_type) && (!empty($request->cost_type))?$request->cost_type : 0);
			$terms_condition 		= (isset($request->terms_condition) && (!empty($request->terms_condition))?$request->terms_condition : NULL);
			$company_project_id 	= (isset($request->company_project_id) && (!empty($request->company_project_id))?$request->company_project_id : NULL);
			$user_id_data 			= UserIdByUserType($user_type);
			$user_name_data			= UserNameByUserType($user_type);
			$requisition_data_id 	= 0;
			$Requisition 			= new self;
			if (!empty($id)) {
				$Requisition	= self::find($id);
				$requisition_no = (isset($Requisition->requisition_no) && (!empty($Requisition->requisition_no)) ? $Requisition->requisition_no : "");
			}
			$Requisition->requisition_no		= $requisition_no;
			$Requisition->title					= $title;
			$Requisition->company_id 			= $company_id;
			$Requisition->company_project_id 	= $company_project_id;
			$Requisition->shipping_address_id 	= $shipping_address_id;
			$Requisition->company_branch_id		= !empty($company_branch_id)?$company_branch_id:$Requisition->company_branch_id;
			$Requisition->cost_type				= !empty($cost_type)?$cost_type:$Requisition->cost_type;
			$Requisition->terms_condition		= $terms_condition;
			$Requisition->created_by			= $user_id_data;
			$Requisition->updated_by			= $user_id_data;
			$Requisition->updated_by			= $user_id_data;
			if(!empty($id)) {
				$Requisition->updated_by		= $user_id_data;
			}
			if(DIRECT_APPROVAL == 1 && $Requisition->cost_type == OPEX_PARAMETER){
				$Requisition->is_approve 	= DIRECT_APPROVAL;
				$Requisition->approved_by 	= $user_id_data;
				$Requisition->approved_at 	= CURRENTDATETIME();
				$Requisition->stage 			= APPROVER;
				$Requisition->status 		= DIRECT_APPROVAL;
			}
			if($Requisition->save()) {
				$requisition_data_id 			= $Requisition->id;
				$req_no 						= $Requisition->requisition_no;
				$VenMsgParams 					= ["NO" => $req_no];
				RequisitionItemDetail::StoreRequsitionItem($request,$requisition_data_id,$user_id,$user_type);
				RequisitionVendorDetail::StoreRequsitionVendors($request,$requisition_data_id,$user_id,$user_type);
				$action_log 					= (!empty($id) ? (new CompanyLog)->actionRequisitionUpdate : (new CompanyLog)->actionRequisitionAdd);
				$remark 						= (!empty($id) ? "Requisition Updated" : "Requisition Created");
				SaveCompanyActionLog($action_log,$requisition_data_id,$remark,"requisition_master",$user_id_data,$user_name_data);
				######### MULTIPLE MEDIA UPLOAD - 18 AUG,2022 #########
				/*if($files=$request->file('quote_document')){
					$file_cnt = count($files);
					$request->request->add(['file_cnt' => $file_cnt]);
					foreach($files as $key => $file){
						$request->request->add(['file'.$key => $file]);
					}
				}
				if($request->file('file0')){
					prd($request->file('file0'));
				} else {
					prd($request->all());
				}*/
				self::UploadRequisitionImg($request,$requisition_data_id,$Requisition->company_id);
				######### MULTIPLE MEDIA UPLOAD - 18 AUG,2022 #########

				if (empty($id)) {
					MasterCodes::updateMasterCode(MASTER_CODES_REQUISITION, $code_data->code_value + 1);
					if(DIRECT_APPROVAL == 1){
						$requisitionVendorData 	= RequisitionVendorDetail::requisitionVendorList($request,$requisition_data_id);
						if($cost_type == OPEX_PARAMETER){
							if(!empty($requisitionVendorData)){
								foreach($requisitionVendorData as $key=>$value){
									$vendor_id 		= (isset($value->vendor_id) && (!empty($value->vendor_id)) ? $value->vendor_id : 0);
									$vendor_name 	= (isset($value->vendor_name) && (!empty($value->vendor_name)) ? $value->vendor_name : 0);
									$mobile 		= (isset($value->mobile) && (!empty($value->mobile)) ? $value->mobile : 0);
									$smsactionid 	= (new SendSMSAction)->approverequisition;
									$sms_text 		= trans('message.APPROVAL_OF_REQUISITION',["NAME"=> $vendor_name, "NO" => $requisition_no]);
									if(!empty($vendor_id)){
										$notification_action_id 	= (new PushNotificationAction)->actionRequisitionApproveToVendor;
										$title 		= trans('message.VENDOR_APPROVE_REQUISITION_TITLE');
										$message 	= trans('message.VENDOR_APPROVE_REQUISITION_MESSAGE',$VenMsgParams);
										$customeData = array("id" => $requisition_data_id,"status"=>$notification_action_id);
										SendSMS::sendMessage($vendor_id, $smsactionid,  $mobile, VENDOR_TYPE, APPROVAL_OF_REQUISITION,NULL, NULL, $sms_text);
										PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$requisition_data_id,$notification_action_id,"requisition_master",$title,$message,$customeData);
									}
								}
							}
						}
					}
					if(DIRECT_APPROVAL != 1 || ( DIRECT_APPROVAL == 1 && $Requisition->cost_type == CAPEX_PARAMETER)){
						$cost_type_user	= UserPriceMatrix::GetTypeWisePriceMatrixUser("",CAPEX_USER_ID);
						if(DIRECT_APPROVAL == 1 && $cost_type == CAPEX_PARAMETER){
							$cost_type_user = array(end($cost_type_user));
						}
						if(!empty($cost_type_user)){
							if(CAPEX_USER_ID != $user_id){
								$title_cu 		= trans('message.NEW_REQUISITION_TITLE');
								$message_cu 	= trans('message.NEW_REQUISITION_MESSAGE',['NO'=> $req_no ,'NAME' => $user_name_data]);
								$notification_action_id = (new PushNotificationAction)->actionRequisitionCreated;
								$customeData= array("id" => $requisition_data_id,"status"=>$notification_action_id);
								PushNotification::sendPushNotificationToUser($user_id,CAPEX_USER_ID,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$requisition_data_id,$notification_action_id,"requisition_master",$title_cu,$message_cu,$customeData);
							}
						}
					}
				}
			}
			return $requisition_data_id;
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}

	/*
	Use 	: Requisition List
	Date 	: 08 April 2022
	Author 	: Hasmukhi
	*/
	public static function getRequisitionList($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$is_approval 	= (isset($request->is_approval)) ?  $request->is_approval : "-1";
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
		$keyword 		= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");
		$branch_name 	= (isset($request->branch_name) && (!empty($request->branch_name)) ? $request->branch_name : "");
		$shipping_address_id 	= (isset($request->shipping_address_id) && (!empty($request->shipping_address_id)) ? $request->shipping_address_id : "");
		$stage_name 	= (isset($request->stage_name) && (!empty($request->stage_name)) ? $request->stage_name : "");
		$cost_type 		= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : "");
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)): "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$result 		= [];
		$vendor_id 		= 0;
		$vendor_branch_id=0;
		$group_id 		= 0;
		$head_user 		= "";
		$quotation_id 	= 0;
		$status_name 	= 0;
		$ItemData  		= [];
		$ItemDataCount	= 0;
		$isEditable 	= false;
		$count 			= 0;
		if($user_type == COMPANY_USER_TYPE){
			$head_user 	= CompanyUser::getUserData($user_id);
		}
		if($user_type == VENDOR_TYPE) {
			$vendor_id = $user_id;
		}
		$data = self::select(
				'requisition_master.*',

				'company.company_name',
				DB::raw("IF(company_project_master.project_title IS NULL,'-',company_project_master.project_title) AS project_title"),
				'company_branches.ho_name as company_branch_title',
				DB::raw("CP.para_value as cost_type_name"),
				DB::raw("CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',city_master.city,' ,',state_master.state_name,' ,',country_master.country_name,' ,',company_branches.zipcode) as company_branch_address"),
				'state_master.gst_state_code_id as branch_state_code_id',
				DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
				DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
				DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
				DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS created_by_name"),
				DB::raw("CONCAT(UPDATER.firstname,' ',UPDATER.lastname) AS updated_by_name"),
				"department.name as creater_department_name",
				"designation.name as creater_designation_name",
				"CREATER.mobile as creater_mobile",
				DB::raw("(CASE 
					WHEN requisition_master.is_approve = 1 THEN 1
					WHEN (requisition_master.is_approve = 2 OR requisition_master.is_checked = 2 OR requisition_master.is_verify = 2) THEN 2
					WHEN requisition_master.is_verify = 1 THEN 5
					WHEN requisition_master.is_closed = 1 THEN 3
					WHEN requisition_master.is_checked = 1 THEN 4
					ELSE 0
				END) AS status_name")
			)
		->leftjoin('company_master as company','company.id','requisition_master.company_id')
		->leftjoin('company_project_master','company_project_master.id','requisition_master.company_project_id')
		->leftjoin('company_user as CU','CU.companyuserid','requisition_master.created_by')
		->leftjoin('company_branches','company_branches.id','requisition_master.company_branch_id')
		->leftjoin('requisition_vendor_detail as RVD','RVD.requisition_id','requisition_master.id')
		->leftjoin('company_parameter as CP','CP.para_id',"requisition_master.cost_type")
		->leftjoin('vendor_master as VM','RVD.vendor_id','VM.id')
		->leftJoin("country_master", "company_branches.country", "=", "country_master.country_id")
		->leftJoin("state_master", "company_branches.state", "=", "state_master.state_id")
		->leftJoin("city_master", "company_branches.city", "=", "city_master.city_id")
		->leftjoin('company_user as CREATER','requisition_master.created_by','CREATER.companyuserid')
		->leftjoin('department','department.id','CREATER.department_id')
		->leftjoin('designation','designation.id','CREATER.designation_id')
		->leftjoin('company_user as UPDATER','requisition_master.updated_by','UPDATER.companyuserid')
		->leftjoin('company_user as APPROVER','requisition_master.approved_by','APPROVER.companyuserid')
		->leftjoin('company_user as CHECKER','requisition_master.checked_by','CHECKER.companyuserid')
		->leftjoin('company_user as VERIFIER','requisition_master.verify_by','VERIFIER.companyuserid');
		if(!empty($requisition_id)) {
			$data->where('requisition_master.id',$requisition_id);
		}
		if($user_type == COMPANY_USER_TYPE) {
			if(!empty($user_id) ) {
				$group_id = CompanyUser::where('companyuserid',$user_id)->value('user_type');

				$isAdminRight				= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnAdminRights,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				
				if ($isAdminRight != true) {
					if($user_id == CAPEX_USER_ID){
						$data->Where('requisition_master.cost_type',CAPEX_PARAMETER);
					} else {
						if(!empty($head_user) && (empty($requisition_id))){
							$data->where(function($query) use ($head_user,$user_id) {
								$query->where('requisition_master.created_by',$user_id);
								$query->orWhereIn('CU.companyuserid',$head_user);
							});
						}
					}
				}
				$allowed_locations = (!empty($shipping_address_id))?array($shipping_address_id):getAllowedLocations($user_id);
				if (!empty($allowed_locations)) {
					$data->where(function($query) use ($allowed_locations) {
						$query->WhereIn('requisition_master.shipping_address_id',$allowed_locations);
					});
				}
			}
		}
		if($user_type == VENDOR_TYPE) {
			$data->where('RVD.vendor_id',$vendor_id);
		}
		if (isset($request->requisition_no) && !empty($request->requisition_no)) {
			$data->where(DB::raw("requisition_no"), 'like', "%{$request->requisition_no}%");
		}
		if (isset($request->title) && !empty($request->title)) {
			$data->where(DB::raw("title"), 'like', "%{$request->title}%");
		}
		if($user_type == VENDOR_TYPE) {
			if(!empty($shipping_address_id)) {
				$data->Where("requisition_master.shipping_address_id",$shipping_address_id);
			}
		}
		if (isset($branch_name) && !empty($branch_name)) {
			$data->where(DB::raw("company_branches.ho_name"), 'like', "%{$branch_name}%");
		}
		if (!empty($cost_type)) {
			if($cost_type != ALL_PARAMETER) {
				$data->where(DB::raw("requisition_master.cost_type"), $cost_type);
			}
		}
		if (!empty($keyword)) {
			$data->where(function($query) use ($keyword) {
				$query->where(DB::raw("requisition_master.title"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("requisition_master.requisition_no"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("VM.name"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("company_project_master.project_title"),"like","%".trim($keyword)."%");
			});
		}
		if(isset($is_approval)) {
			if($is_approval == 1) {
				$data->where(DB::raw("requisition_master.is_approve"), '=', $is_approval);
			} else if($is_approval == 0) {
				$data->where(DB::raw("requisition_master.status"), '=', 0);
			} else if($is_approval == 4) {
				$data->where(DB::raw("requisition_master.status"), '=', 4);
			} else if($is_approval == 5) {
				$data->where(DB::raw("requisition_master.status"), '=', 5);
			} else if($is_approval == 2) {
				$data->where(DB::raw("requisition_master.status"), '=', $is_approval);
			} else {
			}
		}
		if(!empty($stage_name) && (($start_date) || ($end_date))){
			if($stage_name == CHECKER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('requisition_master.checked_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('requisition_master.checked_at', ">=", $start_date." 00:00:00")
						->where("requisition_master.checked_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('requisition_master.checked_at', ">=", $end_date." 00:00:00")
							->where("requisition_master.checked_at", "<=", $end_date." 23:59:59");
				}
			} else if($stage_name == VERIFIER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('requisition_master.verify_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->whereBetween('requisition_master.verify_at', [$start_date." 00:00:00", $start_date." 23:59:59"]);
				} elseif (!empty($end_date)) {
					$data->whereBetween('requisition_master.verify_at', [$end_date." 00:00:00", $end_date." 23:59:59"]);
				}
			} else if($stage_name == APPROVER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('requisition_master.approved_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->whereBetween('requisition_master.approved_at', [$start_date." 00:00:00", $start_date." 23:59:59"]);
				} elseif (!empty($end_date)) {
					$data->whereBetween('requisition_master.approved_at', [$end_date." 00:00:00", $end_date." 23:59:59"]);
				}
			} else if($stage_name == CREATER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('requisition_master.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->whereBetween('requisition_master.created_at', [$start_date." 00:00:00", $start_date." 23:59:59"]);
				} elseif (!empty($end_date)) {
					$data->whereBetween('requisition_master.created_at', [$end_date." 00:00:00", $end_date." 23:59:59"]);
				}
			}
		}
		if($web)
		{
			$data = $data->groupBy('requisition_master.id')->orderBy('requisition_master.id','desc')->get();
			$approve_flag 	= 0;
			$verify_flag 	= 0;
			$checked_flag 	= 0;
			$net_amount 	= 0;
			$ven_state_code = 0;
			foreach($data as $key=>$value)
			{
				$company_branch_id 			= (isset($value->company_branch_id) && (!empty($value->company_branch_id)) ? $value->company_branch_id : 0);
				$req_id 					= (isset($value->id) && (!empty($value->id)) ? $value->id : 0);
				$com_state_code				= (isset($value->branch_state_code_id) && (!empty($value->branch_state_code_id)) ? $value->branch_state_code_id : "");
				$created_by 				= (isset($value->created_by) && (!empty($value->created_by)) ? $value->created_by : 0);
				$net_amount 				= (isset($value->net_amount) && (!empty($value->net_amount)) ? $value->net_amount : 0);
				$VendorData  				= RequisitionVendorDetail::requisitionVendorList($result,$value["id"],$vendor_id);
				$data[$key]['vendorData'] 	= $VendorData;
				
				$MatrixData 				= UserPriceMatrix::GetLevelWiseMatrixList($value['created_by'],$net_amount);
				if(!empty($VendorData))
				{
					foreach($VendorData as $v_key=>$v_value)
					{
						$vendor_data_id 	= (isset($v_value->vendor_id) && (!empty($v_value->vendor_id)) ? $v_value->vendor_id : 0);
						$QuotationData 			= QuotationMaster::select('quotation_master.*')
							->where('vendor_id',$vendor_data_id)->where('requisition_id',$req_id)->first();
						$vendor_branch_id 		= (isset($QuotationData->vendor_branch_id) && (!empty($QuotationData->vendor_branch_id)) ? $QuotationData->vendor_branch_id : 0);
						$quotation_id 			= (isset($QuotationData->id) && (!empty($QuotationData->id)) ? $QuotationData->id : 0);
						$quote_term_condition	= (isset($QuotationData->terms_condition) && (!empty($QuotationData->terms_condition)) ? $QuotationData->terms_condition : "");
						$quotation_expiry	= (isset($QuotationData->expiry_date) && (!empty($QuotationData->expiry_date)) ? $QuotationData->expiry_date : 0);
						$quote_document 		= (isset($QuotationData->quote_document) && (!empty($QuotationData->quote_document)) ? MediaMaster::getMediaFromStorageById($QuotationData->quote_document) : []);
						$quote_document 	= QuotationMediaMaster::GetQuotationMediaData($quotation_id);
						$company_state_id	= CompanyBranch::where('id',$company_branch_id)->value('state');
						$com_state_code		= StateMaster::where('state_id',$company_state_id)->value('gst_state_code_id');
						$vendor_state_id	= VendorBranches::where('id',$vendor_branch_id)->value('state');
						$ven_state_code		= StateMaster::where('state_id',$vendor_state_id)->value('gst_state_code_id');
						$sameState 			= ($com_state_code == $ven_state_code) ? true : false;
						$request->request->add(['vendor_id'=>$vendor_data_id,'quotation_id' => $quotation_id]);
						$ItemData 			= RequisitionItemDetail::requisitionItemList($request,$value["id"]);
						$po_quotation_count = VendorPOItem::poItemDetail($request,true);
						$ItemDataCount 		= (!empty($ItemData)) ? count($ItemData) : 0;
						$data[$key]['vendorData'][$v_key]['vendor_branch_id'] 		= (!empty($vendor_branch_id) ? $vendor_branch_id : 0);
						$data[$key]['vendorData'][$v_key]['quotation_id'] 			= $quotation_id;
						$data[$key]['vendorData'][$v_key]['isSameState']			= $sameState;
						$data[$key]['vendorData'][$v_key]['itemData'] 				= $ItemData;
						$data[$key]['vendorData'][$v_key]['ItemDataCount'] 			= $ItemDataCount;
						$data[$key]['vendorData'][$v_key]['po_quotation_count'] 	= $po_quotation_count;
						$data[$key]['vendorData'][$v_key]['isEditable'] 			= (($po_quotation_count) == $ItemDataCount) ? false : true;
						$data[$key]['vendorData'][$v_key]['quote_document'] 		= $quote_document;
						$data[$key]['vendorData'][$v_key]['quote_term_condition']	= $quote_term_condition;
						$data[$key]['vendorData'][$v_key]['quotation_expiry'] 		= $quotation_expiry;
						$data[$key]['vendorData'][$v_key]['ItemRates'] 				= RequisitionItemDetail::requisitionItemList($request,$value["id"],true);
						if(isset($value['cost_type']) && $value['cost_type'] == CAPEX_PARAMETER){
							$data[$key]['isRequsitionApprove'] = true;
						} else {
							$data[$key]['isRequsitionApprove']							= ((ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnRequisitionApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) && ($created_by != $user_id) ) ? true : false;
						}
					}
				}
				$quotation_ids 		= QuotationMaster::where('requisition_id',$req_id)->pluck('id')->toArray();
				$quotationItemCount = QuotationItemDetail::whereIn('quotation_id',$quotation_ids)->count();
				$po_quotation_count = VendorPO::whereIn('quotation_id',$quotation_ids)->count();
				$isEditable 		= (($po_quotation_count) == $ItemDataCount) ? false : true;
				$po_item_sum 		= VendorPOItem::GetPoItemQtySum($quotation_ids);
				$req_item_sum 		= RequisitionItemDetail::where("requisition_id",$req_id)->sum('qty');
				$isEditable 		= (($po_item_sum) == $req_item_sum) ? 0 : 1;
				if($user_type == VENDOR_TYPE) {
					$po_item_sum 		= VendorPOItem::GetPoItemQtySum($quotation_ids);
					$req_item_sum 		= RequisitionItemDetail::where("requisition_id",$req_id)->sum('qty');
					$isEditable 		= (($po_item_sum) == $req_item_sum) ? 0 : 1;
				}

				$data[$key]['count']				= $count;
				$data[$key]['isEditable']			= $isEditable;
				$data[$key]['ItemDataCount']		= $ItemDataCount;
				$data[$key]['po_quotation_count']	= $po_quotation_count;
				$data[$key]['quotation_id']			= $quotation_id;
				if(DIRECT_APPROVAL == 1){
					if($value['is_approve'] == 0 && $value['cost_type'] == CAPEX_PARAMETER && $user_id == CAPEX_USER_ID){
						$approve_flag = 1;
					}
				} else {
					if(!empty($MatrixData)){
						foreach($MatrixData as $mat_key => $mat_val){
							if($value['approved_by'] == 0 && isset($MatrixData[4]) &&  $user_id == $MatrixData[4]){
								if(count($MatrixData) > 2 && $value['verify_by'] > 0 && $value['approved_by'] == 0){
									$approve_flag = 1;
								}elseif(count($MatrixData) <= 2 && $value['approved_by'] == 0){
									$approve_flag = 1;
								}
							}
							if($value['checked_by'] == 0 && isset($MatrixData[2]) && $user_id == $MatrixData[2] && count($MatrixData) > 2 && $value['verify_by'] == 0 && $value['approved_by'] == 0){
								$checked_flag = 1;
							}
							if($value['verify_by'] == 0 &&  isset($MatrixData[3]) &&  $user_id == $MatrixData[3] && count($MatrixData) == 3 && $value['approved_by'] == 0){
								$verify_flag = 1;
							}elseif($value['verify_by'] == 0 &&  isset($MatrixData[3]) &&  $user_id == $MatrixData[3] && count($MatrixData) > 2 && $value['approved_by'] == 0 && $value['checked_by'] > 0){
								$verify_flag = 1;
							}
						}
					}
				}
				
				$approved_by_name 	= (isset($value["approved_by_name"]) && (!empty($value["approved_by_name"])) ? $value["approved_by_name"] : "");
				$checked_by_name 	= (isset($value["checked_by_name"]) && (!empty($value["checked_by_name"])) ? $value["checked_by_name"] : "");
				$verified_by_name 	= (isset($value["verified_by_name"]) && (!empty($value["verified_by_name"])) ? $value["verified_by_name"] : "");
				$created_by_name 	= (isset($value["created_by_name"]) && (!empty($value["created_by_name"])) ? $value["created_by_name"] : "");
				$data[$key]["com_state_code"] 		= $com_state_code;
				$data[$key]["ven_state_code"] 		= $ven_state_code;
				$data[$key]["approve_flag"] 		= $approve_flag;
				$data[$key]['verify_flag'] 			= $verify_flag;
				$data[$key]['check_flag'] 			= $checked_flag;
				$data[$key]['create_by_name'] 		= $created_by_name;
				$data[$key]['approve_by_name'] 		= $approved_by_name;
				$data[$key]['checked_by_name'] 		= $checked_by_name;
				$data[$key]['verify_by_name'] 		= $verified_by_name;
				$data[$key]['req_doc'] 				= RequisitionMediaMaster::GetRequisitionMediaData($req_id);
				$data[$key]['shipping_address'] 	= CompanyBranch::GetCompanyBranchFullAddress($value["shipping_address_id"]);
				$data[$key]['total_po_linked'] 	 	= VendorPO::select("id as po_id","po_number")->whereIn("quotation_id",$quotation_ids)->whereIn("status",array(1,3))->get()->toArray();
				
			}
		} else {
			$data 					= $data->groupBy('requisition_master.id')->orderBy('requisition_master.id','desc')->paginate($limit)->toArray();
			$req_approve_rights		=  ((ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnRequisitionApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE)) ? true : false;
			$req_verify_rights		=  ((ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnRequisitionVerify,true,0,$group_id) == PERMISSION_ACCESS_CODE)) ? true : false;
			$req_check_rights		=  ((ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnRequisitionCheck,true,0,$group_id) == PERMISSION_ACCESS_CODE)) ? true : false;
			foreach($data['result'] as $key=>$value)
			{
				$req_id 							= (isset($value['id']) && (!empty($value['id'])) ? $value['id'] : 0);
				$req_terms_condition				= (isset($value['terms_condition']) && (!empty($value['terms_condition'])) ? $value['terms_condition'] : '');
				$company_branch_id 					= (isset($value["company_branch_id"]) && (!empty($value["company_branch_id"])) ? $value["company_branch_id"] : "");
				$created_by 						= (isset($value["created_by"]) && (!empty($value["created_by"])) ? $value["created_by"] : "");
				$is_approve 						= (isset($value["is_approve"]) ? $value["is_approve"] : 0);
				$status_name 						= (isset($value["status_name"]) ? $value["status_name"] : 0);
				$VendorData 						= RequisitionVendorDetail::requisitionVendorList($result,$value["id"],$vendor_id);
				$data['result'][$key]['vendorData'] = $VendorData;
				$quotation_id 						= 0;
				
				if(!empty($VendorData))
				{
					foreach($VendorData as $v_key=>$v_value)
					{
						$vendor_data_id 		= (isset($v_value->vendor_id) && (!empty($v_value->vendor_id)) ? $v_value->vendor_id : 0);
						$QuotationData 			= QuotationMaster::select('quotation_master.*')
							->where('vendor_id',$vendor_data_id)->where('requisition_id',$req_id)->first();
						$vendor_branch_id 		= (isset($QuotationData->vendor_branch_id) && (!empty($QuotationData->vendor_branch_id)) ? $QuotationData->vendor_branch_id : 0);
						$quotation_id 			= (isset($QuotationData->id) && (!empty($QuotationData->id)) ? $QuotationData->id : 0);
						$quote_term_condition	= (isset($QuotationData->terms_condition) && (!empty($QuotationData->terms_condition)) ? $QuotationData->terms_condition : "");
						$quotation_expiry	= (isset($QuotationData->expiry_date) && (!empty($QuotationData->expiry_date)) ? $QuotationData->expiry_date : 0);
						$quote_document 		= (isset($QuotationData->quote_document) && (!empty($QuotationData->quote_document)) ? MediaMaster::getMediaFromStorageById($QuotationData->quote_document) : []);
						$quote_document 		= QuotationMediaMaster::GetQuotationMediaData($quotation_id);
						$com_state_code			= CompanyBranch::GetGSTDisplayCodeForBranch($company_branch_id);
						$ven_state_code			= VendorBranches::GetGSTDisplayCodeForVendorBranch($vendor_branch_id);
						$sameState 				= ($com_state_code == $ven_state_code) ? true : false;
						$request->request->add(['vendor_id'=>$vendor_data_id,'quotation_id' => $quotation_id]);
						$VendorBranchData 		= VendorBranches::getBranchById($request,$vendor_data_id,$vendor_branch_id);
						$VendorBranchTitle 		= (isset($VendorBranchData->ho_name) && (!empty($VendorBranchData->ho_name)) ? $VendorBranchData->ho_name : "");
						$VendorBranchAddress	= (isset($VendorBranchData->full_address) && (!empty($VendorBranchData->full_address)) ? $VendorBranchData->full_address : "");
						$ItemData 				= RequisitionItemDetail::requisitionItemList($request,$value["id"]);
						$request->request->add(['user_type'=>$user_type]);
						$ItemDataCount 			= (!empty($ItemData)) ? count($ItemData) : 0;
						$data['result'][$key]['vendorData'][$v_key]['vendor_branch_id'] 	= (!empty($vendor_branch_id) ? $vendor_branch_id : 0);
						$data['result'][$key]['vendorData'][$v_key]['quotation_id'] 		= $quotation_id;
						$data['result'][$key]['vendorData'][$v_key]['vendor_branch_title']	= $VendorBranchTitle;
						$data['result'][$key]['vendorData'][$v_key]['Vendor_branch_address']= $VendorBranchAddress;
						$data['result'][$key]['vendorData'][$v_key]['isSameState']			= $sameState;
						$data['result'][$key]['vendorData'][$v_key]['quote_document'] 		= $quote_document;
						$data['result'][$key]['vendorData'][$v_key]['quote_term_condition'] = $quote_term_condition;
						$data['result'][$key]['vendorData'][$v_key]['quotation_expiry'] 	= $quotation_expiry;
						if(isset($quotation_expiry) && !empty($quotation_expiry) && (date('Y-m-d') > $quotation_expiry)){
							$data['result'][$key]['vendorData'][$v_key]['is_expired'] 		= 1;
						} else {
							$data['result'][$key]['vendorData'][$v_key]['is_expired'] 		= 0;
						}
						$data['result'][$key]['vendorData'][$v_key]['itemData'] 			= $ItemData;
						$data['result'][$key]['vendorData'][$v_key]['po_data'] 				= VendorPO::quotationPOData($request,$quotation_id);
						
					}
				}
				$quotation_ids 		= QuotationMaster::where('requisition_id',$req_id)->pluck('id')->toArray();
				$quotationItemCount = QuotationItemDetail::whereIn('quotation_id',$quotation_ids)->count();
				$po_quotation_count = VendorPO::whereIn('quotation_id',$quotation_ids)->count();
				$isEditable 		= (($po_quotation_count) == $ItemDataCount) ? false : true;
				$po_item_sum 		= VendorPOItem::GetPoItemQtySum($quotation_ids);
				$req_item_sum 		= RequisitionItemDetail::where("requisition_id",$req_id)->sum('qty');
				$isEditable 		= (($po_item_sum) == $req_item_sum) ? 0 : 1;
				if($user_type == VENDOR_TYPE) {
					$po_item_sum 		= VendorPOItem::GetPoItemQtySum($quotation_ids);
					$req_item_sum 		= RequisitionItemDetail::where("requisition_id",$req_id)->sum('qty');
					$isEditable 		= (($po_item_sum) == $req_item_sum) ? 0 : 1;
				}
				
				$data['result'][$key]['enc_requisition_id'] 	= encode($value["id"]);
				$data['result'][$key]['req_terms_condition'] 	= $req_terms_condition;
				$data['result'][$key]['quotation_id'] 			= (!empty($quotation_id) ? $quotation_id : 0);
				$data['result'][$key]['enc_quotation_id'] 		= (!empty($quotation_id) ? encode($quotation_id) : 0);
				if(isset($value['cost_type']) && $value['cost_type'] == CAPEX_PARAMETER){
					$data['result'][$key]['isRequsitionApprove'] = true;
				} else {
					$data['result'][$key]['isRequsitionApprove']	= ((ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnRequisitionApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) && ($created_by != $user_id) ) ? true : false;
				}
				
				$data['result'][$key]['isEditable']				= $isEditable;
				$data['result'][$key]['po_quotation_count']		= ($po_quotation_count);
				$data['result'][$key]['ItemDataCount']			= $ItemDataCount;
				$data['result'][$key]['isItemDescriptionEdit']	= true;
				$data['result'][$key]['po_data']				= VendorPO::quotationPOData($request,$quotation_ids);
				################## PRICE MATRIX LOGIC ##############
				$approve_flag 		= 0;
				$verify_flag 		= 0;
				$checked_flag 		= 0;
				$net_amount 		= 0;
				$Req_net_amt_data = RequisitionItemDetail::select(\DB::raw("SUM(qty * unit_rate) as net_amount"))->where("requisition_id",$value['id'])->groupBy("requisition_id")->get()->toArray();
				if(!empty($Req_net_amt_data)){
					$net_amount = $Req_net_amt_data[0]['net_amount'];
				}
				$data['result'][$key]['net_amount'] = $net_amount;
				if(DIRECT_APPROVAL == 1){
					if($value['is_approve'] == 0 && $value['cost_type'] == CAPEX_PARAMETER && $user_id == CAPEX_USER_ID){
						$approve_flag = 1;
					}
				} else {
					$MatrixData = UserPriceMatrix::GetLevelWiseMatrixList($value['created_by'],$net_amount);
					if(!empty($MatrixData)){
						foreach($MatrixData as $mat_key => $mat_val){
							if($value['approved_by'] == 0 && isset($MatrixData[4]) &&  $user_id == $MatrixData[4]){
								if(count($MatrixData) > 2 && $value['verify_by'] > 0 && $value['approved_by'] == 0){
									$approve_flag = 1;
								}elseif(count($MatrixData) <= 2 && $value['approved_by'] == 0){
									$approve_flag = 1;
								}
							}
							if($value['checked_by'] == 0 && isset($MatrixData[2]) && $user_id == $MatrixData[2] && count($MatrixData) > 2 && $value['verify_by'] == 0 && $value['approved_by'] == 0){
								$checked_flag = 1;
							}
							if($value['verify_by'] == 0 &&  isset($MatrixData[3]) &&  $user_id == $MatrixData[3] && count($MatrixData) == 3 && $value['approved_by'] == 0){
								$verify_flag = 1;
							}elseif($value['verify_by'] == 0 &&  isset($MatrixData[3]) &&  $user_id == $MatrixData[3] && count($MatrixData) > 2 && $value['approved_by'] == 0 && $value['checked_by'] > 0){
								$verify_flag = 1;
							}
						}
					}
				}
				$approved_by_name 	= (isset($value["approved_by_name"]) && (!empty($value["approved_by_name"])) ? $value["approved_by_name"] : "");
				$checked_by_name 	= (isset($value["checked_by_name"]) && (!empty($value["checked_by_name"])) ? $value["checked_by_name"] : "");
				$verified_by_name 	= (isset($value["verified_by_name"]) && (!empty($value["verified_by_name"])) ? $value["verified_by_name"] : "");
				$created_by_name 	= (isset($value["created_by_name"]) && (!empty($value["created_by_name"])) ? $value["created_by_name"] : "");
				$data['result'][$key]['create_by_name'] 		= $created_by_name;
				$data['result'][$key]['approve_by_name'] 		= $approved_by_name;
				$data['result'][$key]['checked_by_name'] 		= $checked_by_name;
				$data['result'][$key]['verify_by_name'] 		= $verified_by_name;
				$data['result'][$key]["approve_flag"] 			= ($approve_flag) ? $approve_flag : 0 ;
				$data['result'][$key]['verify_flag'] 			= ($verify_flag && $req_verify_rights) ? $verify_flag : 0;
				$data['result'][$key]['checked_flag'] 			= ($checked_flag && $req_check_rights) ? $checked_flag : 0;
				$data['result'][$key]['status_name'] 			= $status_name;
				$data['result'][$key]['req_doc'] 				= RequisitionMediaMaster::GetRequisitionMediaData($req_id);
				$data['result'][$key]['shipping_address'] 		= CompanyBranch::GetCompanyBranchFullAddress($value["shipping_address_id"]);
				$data['result'][$key]['total_po_linked'] 	 	= VendorPO::select("id as po_id","po_number")->whereIn("quotation_id",$quotation_ids)->whereIn("status",array(1,3))->get()->toArray();
				################## PRICE MATRIX LOGIC ##############
			}
		}
		return $data;
	}

	/*
	Use 	: Requisition List
	Date 	: 11 July 2022
	Author 	: Axay Shah
	*/
	public static function getRequisitionListV2($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{

		$is_approval 	= (isset($request->is_approval)) ?  $request->is_approval : "-1";
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : "");
		$keyword 		= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");
		$branch_name 	= (isset($request->branch_name) && (!empty($request->branch_name)) ? $request->branch_name : "");
		$stage_name 	= (isset($request->stage_name) && (!empty($request->stage_name)) ? $request->stage_name : "");
		$cost_type 		= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : "");
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)): "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$result 		= [];
		$vendor_id 		= 0;
		$vendor_branch_id=0;
		$group_id 		= 0;
		$head_user 		= "";
		$quotation_id 	= 0;
		$status_name 	= 0;
		$ItemData  		= [];
		$ItemDataCount	= 0;
		$isEditable 	= false;
		$count 			= 0;
		if($user_type == COMPANY_USER_TYPE){
			$head_user 	= CompanyUser::getUserData($user_id);
		}
		if($user_type == VENDOR_TYPE) {
			$vendor_id = $user_id;
		}
		$data = self::select(
			'requisition_master.*',
			'company.company_name',
			DB::raw("IF(company_project_master.project_title IS NULL,'-',company_project_master.project_title) AS project_title"),
			'company_branches.ho_name as company_branch_title',
			DB::raw("CP.para_value as cost_type_name"),
			DB::raw("CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',company_branches.zipcode) as company_branch_address"),
			'state_master.gst_state_code_id as branch_state_code_id',
			DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
			DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
			DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
			DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS created_by_name"),
			DB::raw("CONCAT(UPDATER.firstname,' ',UPDATER.lastname) AS updated_by_name"),
			DB::raw("(CASE WHEN requisition_master.is_approve = 1 THEN 1
					WHEN (requisition_master.is_approve = 2 OR requisition_master.is_checked = 2 OR requisition_master.is_verify = 2) THEN 2
					WHEN requisition_master.is_verify = 1 THEN 5
					WHEN requisition_master.is_closed = 1 THEN 3
					WHEN requisition_master.is_checked = 1 THEN 4
					ELSE 0
				END) AS status_name"),
		)
		->leftjoin('company_master as company','company.id','requisition_master.company_id')
		->leftjoin('company_project_master','company_project_master.id','requisition_master.company_project_id')
		->leftjoin('company_user as CU','CU.companyuserid','requisition_master.created_by')
		->leftjoin('company_branches','company_branches.id','requisition_master.company_branch_id')
		->leftjoin('requisition_vendor_detail as RVD','RVD.requisition_id','requisition_master.id')
		->leftjoin('company_parameter as CP','CP.para_id',"requisition_master.cost_type")
		->leftjoin('vendor_master as VM','RVD.vendor_id','VM.id')
		->leftJoin("country_master", "company_branches.country", "=", "country_master.country_id")
		->leftJoin("state_master", "company_branches.state", "=", "state_master.state_id")
		->leftJoin("city_master", "company_branches.city", "=", "city_master.city_id")
		->leftjoin('company_user as CREATER','requisition_master.created_by','CREATER.companyuserid')
		->leftjoin('company_user as UPDATER','requisition_master.updated_by','UPDATER.companyuserid')
		->leftjoin('company_user as APPROVER','requisition_master.approved_by','APPROVER.companyuserid')
		->leftjoin('company_user as CHECKER','requisition_master.checked_by','CHECKER.companyuserid')
		->leftjoin('company_user as VERIFIER','requisition_master.verify_by','VERIFIER.companyuserid');
		if(!empty($requisition_id)) {
			$data->where('requisition_master.id',$requisition_id);
		}
		if($user_type == COMPANY_USER_TYPE) {
			if(!empty($user_id) ) {
				$group_id = CompanyUser::where('companyuserid',$user_id)->value('user_type');
				
				if(!empty($head_user) && (empty($requisition_id))){
					$data->where(function($query) use ($head_user,$user_id) {
						$query->where('requisition_master.created_by',$user_id);
						$query->orWhereIn('CU.companyuserid',$head_user);
					});
				}
			}
		}
		if($user_type == VENDOR_TYPE) {
			$data->where('RVD.vendor_id',$vendor_id);
		}
		if (isset($request->requisition_no) && !empty($request->requisition_no)) {
			$data->where(DB::raw("requisition_no"), 'like', "%{$request->requisition_no}%");
		}
		if (isset($request->title) && !empty($request->title)) {
			$data->where(DB::raw("title"), 'like', "%{$request->title}%");
		}
		if (isset($branch_name) && !empty($branch_name)) {
			$data->where(DB::raw("company_branches.ho_name"), 'like', "%{$branch_name}%");
		}
		if (!empty($cost_type)) {
			if($cost_type != ALL_PARAMETER) {
				$data->where(DB::raw("requisition_master.cost_type"), $cost_type);
			}
		}
		if (!empty($keyword)) {
			$data->where(function($query) use ($keyword) {
				$query->where(DB::raw("requisition_master.title"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("requisition_master.requisition_no"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("VM.name"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("company_project_master.project_title"),"like","%".trim($keyword)."%");
			});
		}
		if(isset($is_approval)) {
			if($is_approval == 1) {
				$data->where(DB::raw("requisition_master.is_approve"), '=', $is_approval);
			} else if($is_approval == 0) {
				$data->where(DB::raw("requisition_master.status"), '=', 0);
			} else if($is_approval == 4) {
				$data->where(DB::raw("requisition_master.status"), '=', 4);
			} else if($is_approval == 5) {
				$data->where(DB::raw("requisition_master.status"), '=', 5);
			} else if($is_approval == 2) {
				$data->where(DB::raw("requisition_master.status"), '=', $is_approval);
			} else {
			}
		}
		if(!empty($stage_name) && (($start_date) || ($end_date))){
			if($stage_name == CHECKER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('requisition_master.checked_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->where('requisition_master.checked_at', ">=", $start_date." 00:00:00")
						->where("requisition_master.checked_at", "<=", $start_date." 23:59:59");
				} elseif (!empty($end_date)) {
					$data->where('requisition_master.checked_at', ">=", $end_date." 00:00:00")
							->where("requisition_master.checked_at", "<=", $end_date." 23:59:59");
				}
			} else if($stage_name == VERIFIER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('requisition_master.verify_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->whereBetween('requisition_master.verify_at', [$start_date." 00:00:00", $start_date." 23:59:59"]);
				} elseif (!empty($end_date)) {
					$data->whereBetween('requisition_master.verify_at', [$end_date." 00:00:00", $end_date." 23:59:59"]);
				}
			} else if($stage_name == APPROVER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('requisition_master.approved_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->whereBetween('requisition_master.approved_at', [$start_date." 00:00:00", $start_date." 23:59:59"]);
				} elseif (!empty($end_date)) {
					$data->whereBetween('requisition_master.approved_at', [$end_date." 00:00:00", $end_date." 23:59:59"]);
				}
			} else if($stage_name == CREATER) {
				if (!empty($start_date) && !empty($end_date)) {
					$data->whereBetween('requisition_master.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
				} elseif (!empty($start_date)) {
					$data->whereBetween('requisition_master.created_at', [$start_date." 00:00:00", $start_date." 23:59:59"]);
				} elseif (!empty($end_date)) {
					$data->whereBetween('requisition_master.created_at', [$end_date." 00:00:00", $end_date." 23:59:59"]);
				}
			}
		}
		########### NEW CHANGES START ##########	
		$result = array();
		$data 	= $data->groupBy('requisition_master.id')->orderBy('requisition_master.id','desc')->paginate($limit)->toArray();
		$req_approve_rights		=  ((ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnRequisitionApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE)) ? true : false;
			$req_verify_rights		=  ((ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnRequisitionVerify,true,0,$group_id) == PERMISSION_ACCESS_CODE)) ? true : false;
			$req_check_rights		=  ((ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnRequisitionCheck,true,0,$group_id) == PERMISSION_ACCESS_CODE)) ? true : false;
		if(isset($data['result']) && !empty($data)){
			foreach($data['result'] as $key=>$value)
			{
				$com_state_code	= (isset($value['branch_state_code_id']) && (!empty($value['branch_state_code_id'])) ? $value['branch_state_code_id'] : "");
				$net_amount 	= (isset($value['net_amount']) && !empty($value['net_amount']) ? $value['net_amount'] : 0);
				$req_id 		= (isset($value['id']) && (!empty($value['id'])) ? $value['id'] : 0);
				$company_branch_id 	= (isset($value["company_branch_id"]) && (!empty($value["company_branch_id"])) ? $value["company_branch_id"] : "");
				$created_by 	= (isset($value["created_by"]) && (!empty($value["created_by"])) ? $value["created_by"] : "");
				$is_approve 	= (isset($value["is_approve"]) ? $value["is_approve"] : 0);
				$status_name 	= (isset($value["status_name"]) ? $value["status_name"] : 0);
				$VendorData 	= RequisitionVendorDetail::requisitionVendorList($result,$req_id,$vendor_id);
				$data['result'][$key]['vendorData'] = $VendorData;
				$quotation_id 						= 0;
				if(!empty($VendorData))
				{
					foreach($VendorData as $v_key=>$v_value)
					{
						$vendor_data_id 		= (isset($v_value->vendor_id) && (!empty($v_value->vendor_id)) ? $v_value->vendor_id : 0);
						$QuotationData 			= QuotationMaster::where('vendor_id',$vendor_data_id)->where('requisition_id',$req_id)->first();
						$vendor_branch_id 		= (isset($QuotationData->vendor_branch_id) && (!empty($QuotationData->vendor_branch_id)) ? $QuotationData->vendor_branch_id : 0);
						$quotation_id 			= (isset($QuotationData->id) && (!empty($QuotationData->id)) ? $QuotationData->id : 0);
						$quote_term_condition	= (isset($QuotationData->terms_condition) && (!empty($QuotationData->terms_condition)) ? $QuotationData->terms_condition : "");
						$quotation_expiry		= (isset($QuotationData->expiry_date) && (!empty($QuotationData->expiry_date)) ? $QuotationData->expiry_date : "");
						$quote_document 		= (isset($QuotationData->quote_document) && (!empty($QuotationData->quote_document)) ? MediaMaster::getMediaFromStorageById($QuotationData->quote_document) : []);
						$com_state_code			= CompanyBranch::GetGSTDisplayCodeForBranch($company_branch_id);
						$ven_state_code			= VendorBranches::GetGSTDisplayCodeForVendorBranch($vendor_branch_id);
						$sameState 				= ($com_state_code == $ven_state_code) ? true : false;
						$quotation_id 			= QuotationMaster::where('vendor_id',$vendor_data_id)->where('requisition_id',$req_id)->value('id');
						$request->request->add(['vendor_id'=>$vendor_data_id,'quotation_id' => $quotation_id]);

						### for web ####
						
						$ItemData 				= RequisitionItemDetail::requisitionItemList($request,$req_id);
						$po_quotation_count	 	= VendorPOItem::poItemDetail($request,true);
						$ItemDataCount 			= (!empty($ItemData)) ? count($ItemData) : 0;
						### for web ###
						$VendorBranchData 		= VendorBranches::getBranchById($request,$vendor_data_id,$vendor_branch_id);
						$VendorBranchTitle 		= (isset($VendorBranchData->ho_name) && (!empty($VendorBranchData->ho_name)) ? $VendorBranchData->ho_name : "");
						$VendorBranchAddress 	= (isset($VendorBranchData->full_address) && (!empty($VendorBranchData->full_address)) ? $VendorBranchData->full_address : "");
						$data['result'][$key]['vendorData'][$v_key]['vendor_branch_id'] 	= (!empty($vendor_branch_id) ? $vendor_branch_id : 0);
						$data['result'][$key]['vendorData'][$v_key]['quotation_id'] 		= $quotation_id;
						$data['result'][$key]['vendorData'][$v_key]['vendor_branch_title']	= $VendorBranchTitle;
						$data['result'][$key]['vendorData'][$v_key]['Vendor_branch_address']= $VendorBranchAddress;
						$data['result'][$key]['vendorData'][$v_key]['isSameState']			= $sameState;
						$data['result'][$key]['vendorData'][$v_key]['itemData'] 			= $ItemData;	
						$data['result'][$key]['vendorData'][$v_key]['quote_document'] 		= $quote_document;	
						$data['result'][$key]['vendorData'][$v_key]['quote_term_condition'] = $quote_term_condition;
						$data['result'][$key]['vendorData'][$v_key]['quotation_expiry'] 	= $quotation_expiry;
						$data['result'][$key]['vendorData'][$v_key]['quotation_expiry'] 	= $quotation_expiry;
						if(isset($quotation_expiry) && !empty($quotation_expiry) && (date('Y-m-d') > $quotation_expiry)){
							$data['result'][$key]['vendorData'][$v_key]['is_expired'] 		= 1;
						} else {
							$data['result'][$key]['vendorData'][$v_key]['is_expired'] 		= 0;
						}
						$data['result'][$key]['vendorData'][$v_key]['ItemRates'] 			= RequisitionItemDetail::requisitionItemList($request,$value["id"],true);
						
						if(isset($value['cost_type']) && $value['cost_type'] == CAPEX_PARAMETER){
							$data['result'][$key]['isRequsitionApprove'] = true;
						} else {
							$data['result'][$key]['isRequsitionApprove']						= ((ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnRequisitionApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) && ($created_by != $user_id) ) ? true : false;	
						}					
						
					}
				}
				$quotation_ids 		= QuotationMaster::where('requisition_id',$req_id)->pluck('id')->toArray();
				$quotationItemCount = QuotationItemDetail::whereIn('quotation_id',$quotation_ids)->count();
				$po_quotation_count = VendorPO::whereIn('quotation_id',$quotation_ids)->count();
				$isEditable 		= (($po_quotation_count) == $ItemDataCount) ? false : true;
				$isEditable 		= (($po_quotation_count) == $ItemDataCount) ? false : true;
				$po_item_sum 		= VendorPOItem::GetPoItemQtySum($quotation_ids);
				$req_item_sum 		= RequisitionItemDetail::where("requisition_id",$req_id)->sum('qty');
				$isEditable 		= (($po_item_sum) == $req_item_sum) ? 0 : 1;
				if($user_type == VENDOR_TYPE) {
					// $quotation_ids 	= QuotationMaster::where('requisition_id',$req_id)->pluck('id')->toArray();
					// $po_quotation_id= VendorPO::whereIn('quotation_id',$quotation_ids)->count();
					// $isEditable 	= ($po_quotation_id < 1) ? true : false	;
					$po_item_sum 		= VendorPOItem::GetPoItemQtySum($quotation_ids);
					$req_item_sum 		= RequisitionItemDetail::where("requisition_id",$req_id)->sum('qty');
					$isEditable 		= (($po_item_sum) == $req_item_sum) ? false : true;
				}
				
				$data['result'][$key]['count']					= $count;
				$data['result'][$key]['isEditable']				= true;
				$data['result'][$key]['enc_requisition_id'] 	= encode($value["id"]);
				$data['result'][$key]['quotation_id'] 			= (!empty($quotation_id) ? $quotation_id : 0);
				$data['result'][$key]['enc_quotation_id'] 		= (!empty($quotation_id) ? encode($quotation_id) : 0);
				if(isset($value['cost_type']) && $value['cost_type'] == CAPEX_PARAMETER){
					$data['result'][$key]['isRequsitionApprove'] = true;
				} else {
					$data['result'][$key]['isRequsitionApprove']	= ((ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnRequisitionApprove,true,0,$group_id) == PERMISSION_ACCESS_CODE) && ($created_by != $user_id) ) ? true : false;	
				}
				
				$data['result'][$key]['po_quotation_count']		= ($po_quotation_count);
				$data['result'][$key]['ItemDataCount']			= $ItemDataCount;
				$data['result'][$key]['isItemDescriptionEdit']	= true;
				################## PRICE MATRIX LOGIC ##############
				$approve_flag 		= 0;
				$verify_flag 		= 0;
				$checked_flag 		= 0;
				$net_amount 		= 0;
				$Req_net_amt_data = RequisitionItemDetail::select(\DB::raw("SUM(qty * unit_rate) as net_amount"))->where("requisition_id",$value['id'])->groupBy("requisition_id")->get()->toArray();
				if(!empty($Req_net_amt_data)){
					$net_amount = $Req_net_amt_data[0]['net_amount'];
				}
				$data['result'][$key]['net_amount'] = $net_amount;
				if((DIRECT_APPROVAL == 1) && ($user_id == CAPEX_USER_ID) && ($value['approved_by'] == 0)){
					$approve_flag = 1;
				} else {
					$MatrixData = UserPriceMatrix::GetLevelWiseMatrixList($value['created_by'],$net_amount);
					if(!empty($MatrixData)){
						foreach($MatrixData as $mat_key => $mat_val){
							if($value['approved_by'] == 0 && isset($MatrixData[4]) &&  $user_id == $MatrixData[4]){
								if(count($MatrixData) > 2 && $value['verify_by'] > 0 && $value['approved_by'] == 0){
									$approve_flag = 1;
								}elseif(count($MatrixData) <= 2 && $value['approved_by'] == 0){
									$approve_flag = 1;
								}
							}
							if($value['checked_by'] == 0 && isset($MatrixData[2]) && $user_id == $MatrixData[2] && count($MatrixData) > 2 && $value['verify_by'] == 0 && $value['approved_by'] == 0){
								$checked_flag = 1;
							}
							if($value['verify_by'] == 0 &&  isset($MatrixData[3]) &&  $user_id == $MatrixData[3] && count($MatrixData) == 3 && $value['approved_by'] == 0){
								$verify_flag = 1;
							}elseif($value['verify_by'] == 0 &&  isset($MatrixData[3]) &&  $user_id == $MatrixData[3] && count($MatrixData) > 2 && $value['approved_by'] == 0 && $value['checked_by'] > 0){
								$verify_flag = 1;
							}
						}
					}
				}
				$approved_by_name 	= (isset($value["approved_by_name"]) && (!empty($value["approved_by_name"])) ? $value["approved_by_name"] : "");
				$checked_by_name 	= (isset($value["checked_by_name"]) && (!empty($value["checked_by_name"])) ? $value["checked_by_name"] : "");
				$verified_by_name 	= (isset($value["verified_by_name"]) && (!empty($value["verified_by_name"])) ? $value["verified_by_name"] : "");
				$created_by_name 	= (isset($value["created_by_name"]) && (!empty($value["created_by_name"])) ? $value["created_by_name"] : "");
				$data['result'][$key]['create_by_name'] 		= $created_by_name;
				$data['result'][$key]['approve_by_name'] 		= $approved_by_name;
				$data['result'][$key]['checked_by_name'] 		= $checked_by_name;
				$data['result'][$key]['verify_by_name'] 		= $verified_by_name;
				$data['result'][$key]["approve_flag"] 			= ($approve_flag) ? $approve_flag : 0 ;
				$data['result'][$key]['verify_flag'] 			= ($verify_flag && $req_verify_rights) ? $verify_flag : 0;
				$data['result'][$key]['checked_flag'] 			= ($checked_flag && $req_check_rights) ? $checked_flag : 0;
				$data['result'][$key]['status_name'] 			= $status_name;
				$data['result'][$key]["com_state_code"] 		= $com_state_code;
				$data['result'][$key]["ven_state_code"] 		= $ven_state_code;
				$data['result'][$key]['checked_flag'] 			= ($checked_flag && $req_check_rights) ? $checked_flag : 0;
				################## PRICE MATRIX LOGIC ##############
			}
		}
		############ NEW CHANGES START #########
		if($web){
			$data =  $data['result'];
		}
		return $data;
	}

	


	/*
	Use 	: Requisition List
	Date 	: 11 July 2022
	Author 	: Axay Shah
	*/
	public static function getRequisitionDetailsByID($request)
	{
		$is_approval 	= (isset($request->is_approval)) ?  $request->is_approval : "-1";
		$requisition_id = (isset($request->requisition_id)) ?  $request->requisition_id : 0;
		$data 			= self::select(
				'requisition_master.*',
				'company_branches.ho_name as company_branch_title',
				DB::raw("IF(company_project_master.project_title IS NULL,'-',company_project_master.project_title) AS project_title"),
				DB::raw("CP.para_value as cost_type_name"),
				DB::raw("CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',company_branches.zipcode) as company_branch_address"),
				'state_master.gst_state_code_id as branch_state_code_id',
				DB::raw("(CASE WHEN requisition_master.is_approve = 1 THEN 1
							WHEN (requisition_master.is_approve = 2 OR requisition_master.is_checked = 2 OR requisition_master.is_verify = 2) THEN 2
							WHEN requisition_master.is_verify = 1 THEN 5
							WHEN requisition_master.is_closed = 1 THEN 3
							WHEN requisition_master.is_checked = 1 THEN 4
						ELSE 0
					END) AS status_name"),
			)
		->join('company_branches','company_branches.id','requisition_master.company_branch_id')
		->leftjoin('company_project_master','company_project_master.id','requisition_master.company_project_id')
		->join('company_parameter as CP','CP.para_id',"requisition_master.cost_type")
		->leftJoin("country_master", "company_branches.country", "=", "country_master.country_id")
		->leftJoin("state_master", "company_branches.state", "=", "state_master.state_id")
		->leftJoin("city_master", "company_branches.city", "=", "city_master.city_id")
		->where('requisition_master.id',$requisition_id)
		->first();

		$result = array();
		$result = $data;
		if(!empty($data)){
			$vendorData 			= RequisitionVendorDetail::GetVendorListForRequisition($requisition_id);
			$result->vendorData 	= $vendorData;
			if(!empty($vendorData)){
				foreach($vendorData as $vk => $vk_value){
					if(isset($vk_value['quotation_expiry']) && !empty($vk_value['quotation_expiry']) && (date('Y-m-d') > $vk_value['quotation_expiry'])){
						$vendorData[$vk]['is_expired'] = 1;
					} else {
						$vendorData[$vk]['is_expired'] = 0;
					}
					$vendorData[$vk]['itemData'] = RequisitionItemDetail::requisitionItem($requisition_id,$vk_value['vendor_id']);
				}
			}
			$data->req_doc 				= RequisitionMediaMaster::GetRequisitionMediaData($requisition_id);
			$data->shipping_address 	= CompanyBranch::GetCompanyBranchFullAddress($data->shipping_address_id);
		}
		return $result;
	}


	/*
	@name 	: getRequisitionListForWeb
	@use 	: get Requisition List for Web Portal
	@since 	: 07 May 2022
	@author : Hasmukhi Patel
	*/
	public static function getRequisitionListForWeb($request,$user_id=0,$user_type)
	{
		$RequisitionList = self::getRequisitionList($request,$user_id,$user_type);
		return DataTables::of($RequisitionList)
				->addIndexColumn()
				->editColumn('requisition_no',function($row) use ($user_type){
					$routeRequisitionDetail 	= (($user_type == COMPANY_USER_TYPE) ? route('company.users.requsition.show',['requisition_id'=>encode($row['id'])]) : route('vendor.requsition.show',['requisition_id'=>encode($row['id'])]));
					$linktext = '<a title="View Requisition Details" class="text-primary view-details text-sm" data-toggle="tooltip" onclick="javascript:return modalForm(this);" data-url="'.$routeRequisitionDetail.'" data-service-type="W" data-title="'.__('company::requisition.requisition_num_title').'# '.$row['requisition_no'].'"><b class="text-sm">'.$row['requisition_no'].'</b></a>';
					return $linktext;
				})
				->addColumn('action', function ($row) use ($user_id,$user_type) {
					if($user_type == COMPANY_USER_TYPE) {
						$action = ['row' => $row, "user_type" => $user_type, "isEditable" => $row['isEditable'],'user_id' => $user_id];
						return view("company::requisition.action", $action)->render();
					} else {
						$quotation_id 	= QuotationMaster::where('requisition_id',$row['id'])->where('vendor_id',$user_id)->value('id');
						$quotation_ids 	= QuotationMaster::where('requisition_id',$row['id'])->pluck('id')->toArray();
						$po_quotation_id= VendorPO::whereIn('quotation_id',$quotation_ids)->count();
						$quotation_id 	= (isset($quotation_id) && (!empty($quotation_id)) ? $quotation_id : 0);
						$action 		= [ 'row' 			=> $row, 
											"user_type" 	=> $user_type,
											'quotation_id'	=> $quotation_id,
											'user_id' 		=> $user_id,
											'po_quotation_id'=>$po_quotation_id,
											'quotation_id' 	=> $quotation_id,
											'isEditable' 	=> ($row['isEditable'] == 1) ? true : false,
										];
						return view("vendor::requisition.action", $action)->render();
					}
				})
				->addColumn('checked_date',function($row) {
					$checked_date 		= "-";
					if($row['checked_at'] != "0000-00-00 00:00:00" && !empty($row['checked_at'])){
						$checked_date 	= date(LIST_DATE_FORMAT,strtotime($row['checked_at']));
					} 
					return $checked_date;
				})
				->addColumn('verify_date',function($row) {
					$verify_date 		= "-";
					if($row['verify_at'] != "0000-00-00 00:00:00" && !empty($row['verify_at'])){
						$verify_date = date(LIST_DATE_FORMAT,strtotime($row['verify_at']));
					} 
					return $verify_date;
				})
				->addColumn('created_date',function($row) {
					$created_date 		= "-";
					if($row['created_at'] != "0000-00-00 00:00:00" && !empty($row['created_at'])){
						$created_date 	= date(LIST_DATE_FORMAT,strtotime($row['created_at']));
					} 
					return $created_date;
				})
				->addColumn('approved_date',function($row) {
					$approved_date 		= "-";
					if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])){
						$approved_date 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
					} 
					return $approved_date;
				})
				->addColumn('status_by',function($row) {
					$status_by = $row['created_by_name'];
					if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
						$status_by =  $row['approved_by_name'];
					} else if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2)) {
						if ($row['is_checked'] == 2) {
							$status_by =  $row['checked_by_name'];
						} else if ($row['is_verify'] == 2) {
							$status_by =  $row['verified_by_name'];
						} else if ($row['is_approve'] == 2) {
							$status_by =  $row['approved_by_name'];
						}
					}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
						$status_by =  $row['approved_by_name'];
					} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
						$status_by =  $row['verified_by_name'];
					} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
						$status_by =  $row['checked_by_name'];
					}
					return $status_by;
				})
				->addColumn('status_at',function($row) {
					$status_at = "-";
					if($row['created_at'] != "0000-00-00 00:00:00" && !empty($row['created_at'])) {
						$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['created_at']));
					}
					if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
						if($row['approved_at'] != "0000-00-00 00:00:00" && !empty($row['approved_at'])){
							$status_at 	= date(LIST_DATE_FORMAT,strtotime($row['approved_at']));
						}
					} else if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2)) {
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
						}
					}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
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
					$status_name = "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
					if (isset($row['is_approve']) && ($row['is_approve'] == 1)) {
						$status_name  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Approved'>A</span>";
					} else if($row['is_checked'] == 2 || ($row['is_verify'] == 2) || ($row['is_approve'] == 2)) {
						$status_name  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Rejected'>R</span>";
					}  else if( isset($row['is_closed']) && $row['is_closed'] == 1) {
						$status_name  	= "<span class='badge badge-glow bg-dark' data-toggle='tooltip' title='CLosed'>C</span>";
					} else if( isset($row['is_verify']) && $row['is_verify'] == 1) {
						$status_name  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Verify'>V</span>";
					} else if( isset($row['is_checked']) && $row['is_checked'] == 1) {
						$status_name  	= "<span class='badge badge-glow bg-info' data-toggle='tooltip' title='Check'>CK</span>";
					}
					return $status_name;
				})
				->editColumn('cost_type',function($row) {
					$cost_type = "-";
					if (isset($row['cost_type']) && ($row['cost_type'] == CAPEX_PARAMETER)) {
						$cost_type  = "<span class='badge badge-glow bg-primary bg-darken-2' data-toggle='tooltip' title='CAPEX'>Cex.</span>";
					} else if($row['cost_type'] == OPEX_PARAMETER) {
						$cost_type  = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip' title='OPEX'>Oex.</span>";
					}
					return $cost_type;
				})
				->rawColumns(['status', 'action','requisition_no','cost_type'])
				->make(true);
	}

	/*
	Use 	: Approve Requisition
	Date 	: 08 April 2022
	Author 	: Hasmukhi
	*/
	public static function approveRequisition($request,$requisition_id=0,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$RequisitonData 		= self::find($requisition_id);
		$user_id_data 			= UserIdByUserType($user_type);
		$user_name_data			= UserNameByUserType($user_type);
		$requisition_data_id 	= 0;
		$title 					= '';
		$message 				= '';
		$title_cu				= '';
		$message_cu				= '';
		$approve_flag 			= (isset($request->approve_flag) && (!empty($request->approve_flag)) ? $request->approve_flag : 0);
		$remark 				= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$mobile 				= (isset($request->mobile) && (!empty($request->mobile)) ? $request->mobile : "");
		$verify_flag 			= (isset($request->verify_flag) && (!empty($request->verify_flag)) ? $request->verify_flag : 0);
		$checked_flag 			= (isset($request->checked_flag) && (!empty($request->checked_flag)) ? $request->checked_flag : 0);
		$status 				= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		if(!empty($RequisitonData)) {
			$requisition_no 	= $RequisitonData->requisition_no;
			$requisition_id 	= $RequisitonData->id;
			$created_by 		= $RequisitonData->created_by;
			$net_amount 		= $RequisitonData->net_amount;
			$MsgParams 			= ["NO" => $requisition_no,'NAME' => $user_name_data];
			$VenMsgParams 		= ["NO" => $requisition_no];
			$TitleParams 		= ["NO" => $requisition_no];
			if($approve_flag == 1) {
				$RequisitonData->is_approve 	= $status;
				$RequisitonData->approved_by 	= $user_id;
				$RequisitonData->approved_at 	= CURRENTDATETIME();
				$RequisitonData->stage 			= APPROVER;
				$RequisitonData->status 		= $status;
				$RequisitonData->remark 		= $remark;
				$title_cu 		= ($status == 1) ? trans('message.APPROVE_REQUISITION_TITLE',$TitleParams) :  trans('message.REJECT_REQUISITION_TITLE',$TitleParams);
				$message_cu 	= ($status == 1) ? trans('message.APPROVE_REQUISITION_MESSAGE',$MsgParams) :   trans('message.REJECT_REQUISITION_MESSAGE',$MsgParams);

				$remark 		= ($status == 1) ? "Requisition approved" : "Requisition rejected";
				
				SaveCompanyActionLog((new CompanyLog)->actionRequisitionApprove,$requisition_id,$remark,"requisition_master",$user_id_data,$user_name_data);
			} else if($verify_flag == 1) {
				$RequisitonData->is_verify 		= $status;
				$RequisitonData->verify_by 		= $user_id;
				$RequisitonData->verify_at 		= CURRENTDATETIME();
				$RequisitonData->stage 			= VERIFIER;
				$RequisitonData->status 		= 4;
				if($status == 2) {
					$RequisitonData->status 	= $status;
					$RequisitonData->remark 	= $remark;
				}
				$title_cu 		= ($status == 1) ? trans('message.APPROVE_VERIFY_REQUISITION_TITLE',$TitleParams) :  trans('message.REJECT_REQUISITION_TITLE',$TitleParams);
				$message_cu 	= ($status == 1) ? trans('message.APPROVE_VERIFY_REQUISITION_MESSAGE',$MsgParams) :   trans('message.REJECT_REQUISITION_MESSAGE',$MsgParams);
				$remark 		= ($status == 1) ? "Requisition verified" : "Requisition rejected";
				
				SaveCompanyActionLog((new CompanyLog)->actionRequisitionVerify,$requisition_id,$remark,"requisition_master",$user_id_data,$user_name_data);
			} else if($checked_flag ==  1) {
				$RequisitonData->is_checked 	= $status;
				$RequisitonData->checked_by 	= $user_id;
				$RequisitonData->checked_at 	= CURRENTDATETIME();
				$RequisitonData->stage 			= CHECKER;
				$RequisitonData->status 		= 5;
				if($status == 2) {
					$RequisitonData->status		= $status;
					$RequisitonData->remark 	= $remark;
				}
				$title_cu 		= ($status == 1) ? trans('message.APPROVE_CHECK_REQUISITION_TITLE',$TitleParams) :  trans('message.REJECT_REQUISITION_TITLE',$TitleParams);
				$message_cu 	= ($status == 1) ? trans('message.APPROVE_CHECK_REQUISITION_MESSAGE',$MsgParams) :   trans('message.REJECT_REQUISITION_MESSAGE',$MsgParams);
				$remark 		= ($status == 1) ? "Requisition checked" : "Requisition rejected";
				
				SaveCompanyActionLog((new CompanyLog)->actionRequisitionCheck,$requisition_id,$remark,"requisition_master",$user_id_data,$user_name_data);
			}
			if($RequisitonData->save()) {
				$requisition_data_id 	= $RequisitonData->id;
				$requisitionVendorData 	= RequisitionVendorDetail::requisitionVendorList($request,$requisition_id);
				if(!empty($requisitionVendorData)){
					if($approve_flag == 1 && $status == 1) {
						foreach($requisitionVendorData as $key=>$value){
							$vendor_id 		= (isset($value->vendor_id) && (!empty($value->vendor_id)) ? $value->vendor_id : 0);
							$vendor_name 	= (isset($value->vendor_name) && (!empty($value->vendor_name)) ? $value->vendor_name : 0);
							$mobile 		= (isset($value->mobile) && (!empty($value->mobile)) ? $value->mobile : 0);
							$smsactionid 	= (new SendSMSAction)->approverequisition;
							$sms_text 		= trans('message.APPROVAL_OF_REQUISITION',["NAME"=> $vendor_name, "NO" => $requisition_no]);
							if(!empty($vendor_id)){
								$notification_action_id 	= (new PushNotificationAction)->actionRequisitionApproveToVendor;
								$title 		= ($status == 1) ? trans('message.VENDOR_APPROVE_REQUISITION_TITLE') :  trans('message.REJECT_REQUISITION_TITLE',$TitleParams);
								$message 	= ($status == 1) ? trans('message.VENDOR_APPROVE_REQUISITION_MESSAGE',$VenMsgParams) :   trans('message.REJECT_REQUISITION_MESSAGE',$MsgParams);
								$customeData = array("id" => $requisition_id,"status"=>$notification_action_id);
								SendSMS::sendMessage($vendor_id, $smsactionid,  $mobile, VENDOR_TYPE, APPROVAL_OF_REQUISITION,NULL, NULL, $sms_text);
								PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$requisition_id,$notification_action_id,"requisition_master",$title,$message,$customeData);
							}
						}
					}
				}
				############# SEND PUSH NOTIFICATION - 16 MAY 2022 ######
				$notification_action_id = (new PushNotificationAction)->actionRequisitionApprove;
				$customeData 			= array("id" => $requisition_id,"status"=>$notification_action_id);
				$PushData 				= UserPriceMatrix::GetLevelWiseMatrixList($created_by,$net_amount);
				if(!empty($PushData)){
					foreach($PushData as $key => $value){
						if($value != $user_id){
							$customeData = array("id" => $requisition_id,"status"=>$notification_action_id);
							PushNotification::sendPushNotificationToUser($user_id,$value,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$requisition_id,$notification_action_id,"requisition_master",$title_cu,$message_cu,$customeData);
						}
					}
				}
				############# SEND PUSH NOTIFICATION - 16 MAY 2022 ######
			}
		}
		return $requisition_data_id;
	}



	/*
	Use 	: Verify Requisition
	Date 	: 08 April 2022
	Author 	: Hasmukhi
	*/
	public static function verifyRequisition($request,$requisition_id=0,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$RequisitonData 		= self::find($requisition_id);
		$user_id_data 			= UserIdByUserType($user_type);
		$user_name_data			= UserNameByUserType($user_type);
		$requisition_data_id 	= 0;
		if(!empty($RequisitonData)) {
			$RequisitonData->is_verify 			= $request->status;
			$RequisitonData->verified_by 		= $user_id;
			$RequisitonData->verified_by_type 	= $user_type;
			$RequisitonData->verified_at 		= CURRENTDATETIME();
			if($RequisitonData->save()) {
				$requisition_data_id = $RequisitonData->id;

			}
		}
		return $requisition_data_id;
	}

	/*
	Use 	: get requisition number
	Date 	: 07 June 2022
	Author 	: Hasmukhi
	*/
	public static function getRequisitionNumber($requisition_id) {
		$requisition_no = self::where('id',$requisition_id)->value('requisition_no');
		return $requisition_no;
	}

	/*
	Use 	: Requisition item Data
	Date 	: 01 Auguest 2022
	Author 	: Axay Shah
	*/
	public static function requisitionByIdToGeneratePO($request)
	{
		$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
		$temp_item_id 	= (isset($request->temp_item_id) && (!empty($request->temp_item_id)) ? $request->temp_item_id : "");
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : "");
		$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : "");

		if(!is_array($temp_item_id)){
			$temp_item_id = (explode(",",$temp_item_id));
		}
		
		$data 	= self::select(
				'requisition_master.*',
				'company_branches.ho_name as company_branch_title',
				DB::raw("IF(company_project_master.project_title IS NULL,'-',company_project_master.project_title) AS project_title"),
				DB::raw("CP.para_value as cost_type_name"),
				DB::raw("CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',company_branches.zipcode) as company_branch_address"),
				'state_master.gst_state_code_id as branch_state_code_id',
				DB::raw("(CASE WHEN requisition_master.is_approve = 1 THEN 1
							WHEN (requisition_master.is_approve = 2 OR requisition_master.is_checked = 2 OR requisition_master.is_verify = 2) THEN 2
							WHEN requisition_master.is_verify = 1 THEN 5
							WHEN requisition_master.is_closed = 1 THEN 3
							WHEN requisition_master.is_checked = 1 THEN 4
						ELSE 0
					END) AS status_name"),
				DB::raw("VM.vendor_code"),
				DB::raw("VM.name as vendor_name"),
				DB::raw("VM.email as vendor_email"),
				DB::raw("VM.mobile as vendor_mobile"),
				'VM.regional_segment'
			)
		->join('company_branches','company_branches.id','requisition_master.company_branch_id')
		->leftjoin('company_project_master','company_project_master.id','requisition_master.company_project_id')
		->join('requisition_vendor_detail','requisition_master.id','requisition_vendor_detail.requisition_id')
		->leftjoin('vendor_master as VM','requisition_vendor_detail.vendor_id','VM.id')
		->join('company_parameter as CP','CP.para_id',"requisition_master.cost_type")
		->leftJoin("country_master", "company_branches.country", "=", "country_master.country_id")
		->leftJoin("state_master", "company_branches.state", "=", "state_master.state_id")
		->leftJoin("city_master", "company_branches.city", "=", "city_master.city_id")
		->where('requisition_master.id',$requisition_id)
		->first();
		if($data){
			$vendorData 					= VendorMaster::find($vendor_id);
			$data->vendor_name 				= ($vendorData) ? $vendorData->name 		: "";
			$data->vendor_email 			= ($vendorData) ? $vendorData->email 		: "";
			$data->vendor_mobile 			= ($vendorData) ? $vendorData->mobile 		: "";
			$data->vendor_code 				= ($vendorData) ? $vendorData->vendor_code 	: "";
			$QuotationData 					= QuotationMaster::where("vendor_id",$vendor_id)->where("requisition_id",$requisition_id)->first();
			$vendor_branch_id 				= ($QuotationData) ? $QuotationData->vendor_branch_id : 0;
			$quotation_id 					= ($QuotationData) ? $QuotationData->id : 0;
			$vendor_branch_data 			= VendorBranches::GetVendorBranchByID($vendor_branch_id);
			$data->vendor_branch_id 		= ($vendor_branch_id > 0) ? $vendor_branch_id : 0;
			$data->vendor_branch_title 		= (!empty($vendor_branch_data)) ? $vendor_branch_data['ho_name'] : "";
			$data->vendor_branch_address 	= (!empty($vendor_branch_data)) ? $vendor_branch_data['address']: "";
			$data->gst_registerd 			= (!empty($vendor_branch_data)) ? $vendor_branch_data['gst_registered']: "";
			$data->shipping_address 		= CompanyBranch::GetCompanyBranchFullAddress($data->shipping_address_id);
			$data->req_doc 					= RequisitionMediaMaster::GetRequisitionMediaData($data->id);
			$quot_product 					= array();
			if($QuotationData){
				$quot_product 	= QuotationItemDetail::select("quotation_item_detail.*","CP.para_value as uom_name")
				->leftjoin('company_parameter as CP','CP.para_id','quotation_item_detail.uom')
				->where("quotation_item_detail.quotation_id",$quotation_id)
				->whereIn("quotation_item_detail.temp_item_id",$temp_item_id)
				->where("quotation_item_detail.requisition_id",$requisition_id)
				->get()
				->toArray();
				if(!empty($quot_product)){
					foreach($quot_product as $qk => $qv){
						$quotation_id_array = QuotationMaster::where("requisition_id",$requisition_id)->pluck("id")->toArray();
						$po_item_sum_qty 	= VendorPOItem::GetPoItemQtySum($quotation_id_array,$qv['item_id'],$qv['temp_item_id']);
						$quot_product[$qk]['remain_qty'] = ($po_item_sum_qty > 0) ? ($qv['qty'] - $po_item_sum_qty) : $qv['qty'];
						$quot_product[$qk]['orderd_qty'] = ($po_item_sum_qty > 0) ? $po_item_sum_qty  : 0;
					}
				}
			}
			$data->quote_document 	= QuotationMediaMaster::GetQuotationMediaData($quotation_id);
			$data->itemData 		= $quot_product; 
		}
		return $data;
	}

	/*
	Use 	: Image upload for requisition
	Author 	: Axay Shah
	Date 	: 18 Aug,2022
	*/
	public static function UploadRequisitionImg($REQUEST,$REQUISITION_ID=0,$COMPANY_ID=0){
		$CNT 	= (isset($REQUEST->file_cnt) && !empty($REQUEST->file_cnt)) ? $REQUEST->file_cnt : 0;
		$PATH 	= REQUISITION_PATH."/".$REQUISITION_ID."/";
		if($files=$REQUEST->file('quote_document')){
			foreach($files as $key => $image){
				$imageName  = "media-".sha1(time().rand()). '.' . $image->getClientOriginalExtension();
				$uploadPath = (isset($PATH) && (!empty($PATH)) ? $PATH : "");
				if(!is_dir(storage_path('app/public/'.$uploadPath))) {
					mkdir(storage_path('app/public/'.$uploadPath),0777,true);
				}
				$mime_type 	= $image->getClientOriginalExtension();
				$image->move(storage_path('app/public/'.$uploadPath),$imageName);
				$type 		= 0;
				$user_id 	= 0;
				$mediaData = MediaMaster::create(array(    
					'server_name'	=> $imageName,
					'image_path' 	=> $uploadPath,
					'original_name'	=> $image->getClientoriginalName(),
					'user_id'		=> $user_id,
					'media_type'	=> $type,
					'mime_type' 	=> $mime_type,
					'company_id' 	=> $COMPANY_ID)
				);
				$MEDIA_ID 		= ($mediaData) ? $mediaData->id : 0;
				if($MEDIA_ID > 0){
					RequisitionMediaMaster::SaveRequisitionMedia($REQUISITION_ID,$MEDIA_ID);
				}
			}
		}
		if($CNT > 0){
			for($i=0;$i < $CNT;$i++){
				if($REQUEST->hasFile("file".$i)){
					$FILED_NAME 	= "file".$i;
					$MEDIA_DATA 	= MediaMaster::UploadMedia($REQUEST,$FILED_NAME,$PATH,0,$COMPANY_ID);
					$MEDIA_ID 		= ($MEDIA_DATA) ? $MEDIA_DATA->id : 0;
					if($MEDIA_ID > 0){
						RequisitionMediaMaster::SaveRequisitionMedia($REQUISITION_ID,$MEDIA_ID);
					}
				}
			}
		}
	}

	public static function requisition_status_count($user_type=0,$user_id=0)
	{
		if($user_type == COMPANY_USER_TYPE){
			$head_user 		= CompanyUser::getUserData($user_id);
			$cost_type_user	= UserPriceMatrix::GetTypeWisePriceMatrixUser("",$user_id);
		}
		$data 	= self::select(
				DB::raw("count(*) as count"),
				DB::raw("(
							CASE WHEN requisition_master.is_approve = 1 THEN 1
								WHEN requisition_master.is_approve = 2 THEN 2
								WHEN requisition_master.is_approve = 0 THEN 0
							ELSE 6
						END) AS status_name"),
			)
		->leftjoin('company_user as CREATER','CREATER.companyuserid','requisition_master.created_by')
		->groupBy('status_name');
		
		if($user_id == CAPEX_USER_ID){
			$data->where("requisition_master.cost_type",CAPEX_PARAMETER);
		}
		if($user_type == COMPANY_USER_TYPE) {

			$data->where(function($query) use ($user_type,$user_id,$head_user,$cost_type_user) {
				if(!empty($head_user)){
					$query->orwhere('requisition_master.created_by',$user_id);
					$query->orWhereIn('CREATER.companyuserid',$head_user);
				}
			});

		}
		// LiveServices::toSqlWithBinding($data);
		return $data->get()->toArray();
	}
}
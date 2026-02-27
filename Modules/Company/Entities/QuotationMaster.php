<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\Entities\StateMaster;
use App\Models\MediaMaster;
use App\Models\MasterCodes;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\RequisitionItemDetail;
use Modules\Company\Entities\RequisitionVendorDetail;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\QuotationMediaMaster;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\CompanyUser;
use App\Facades\LiveServices;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use App\Classes\SendSMS;
use App\Models\SendSMSAction;
use DataTables;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class QuotationMaster extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'quotation_master';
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
	use 	: store quotation
	Author 	: Hasmukhi
	date	: 14 April 2022
	*/
	public static function StoreQuotation($request,$id=0,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		try {
			$code_data 				= MasterCodes::getMasterCode(MASTER_CODES_QUOTATION);
			$quotation_no			= $code_data->prefix . LeadingZero($code_data->code_value + 1);
			$requisition_id 		= (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0 );
			$quotation_expiry 		= (isset($request->quotation_expiry) && (!empty($request->quotation_expiry)) ? $request->quotation_expiry : 0 );
			$vendor_id 				= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0 );
			$vendor_branch_id 		= (isset($request->vendor_branch_id) && (!empty($request->vendor_branch_id)) ? $request->vendor_branch_id : 0 );
			$company_branch_id 		= (isset($request->company_branch_id) && (!empty($request->company_branch_id)) ? $request->company_branch_id : 0 );
			$terms_condition 		= (isset($request->terms_condition) && (!empty($request->terms_condition)) ? $request->terms_condition : NULL );
			//$quotation_day 			= CompanyParameter::where('para_id',$quotation_expiry)->value('para_value');
			/*$Date = date('Y-m-d');
			$quotation_expire_date = date('Y-m-d', strtotime($Date. ' + '.$quotation_day.''));*/
			$company_user_id 		= RequisitionMaster::where('id',$requisition_id)->value('created_by');
			$company_id 			= RequisitionMaster::where('id',$requisition_id)->value('company_id');
			$user_id_data 			= UserIdByUserType($user_type);
			$user_name_data			= UserNameByUserType($user_type);
			$quotation_data_id 		= 0;
			$Quotation 				= new self;
			if (!empty($id)) {
				$Quotation			= self::find($id);
				$quotation_no 		= (isset($Quotation->quotation_no) && (!empty($Quotation->quotation_no)) ? $Quotation->quotation_no : "");
			} else {
				$Quotation->quotation_no		= $quotation_no;
				$Quotation->requisition_id		= $requisition_id;

			}
			//$Quotation->expiry_in_day		= $quotation_expiry;
			$Quotation->expiry_date			= $quotation_expiry;
			$Quotation->vendor_id			= $vendor_id;
			$Quotation->vendor_branch_id	= $vendor_branch_id;
			$Quotation->terms_condition		= $terms_condition;
			$Quotation->created_by			= $user_id_data;
			$Quotation->updated_by			= $user_id_data;
			if(!empty($id)) {
				$Quotation->updated_by		= $user_id_data;
			}
			//prd($Quotation);
			if($Quotation->save()){
				$quotation_data_id 			= $Quotation->id;
				$quotation_data_no 			= $Quotation->quotation_no;
				$vendor_data 				= VendorMaster::where('id',$vendor_id)->first();
				$vendor_name 				= (isset($vendor_data->name) && (!empty($vendor_data->name)) ? $vendor_data->name : "");
				$vendor_mobile 				= (isset($vendor_data->mobile) && (!empty($vendor_data->mobile)) ? $vendor_data->mobile : "");
				$vendor_gst_registerd 		= (isset($vendor_data->gst_registerd) && (!empty($vendor_data->gst_registerd)) ? $vendor_data->gst_registerd : 0);
				$requisition_no				= RequisitionMaster::getRequisitionNumber($requisition_id);
				if (empty($id)) {
					VendorMaster::where('id',$vendor_id)->update(['terms_condition' => $terms_condition]);
					MasterCodes::updateMasterCode(MASTER_CODES_QUOTATION, $code_data->code_value + 1);
				}
				$storage_path 	= 'quotation/' . $quotation_data_id;
				/*if($request->hasFile('quote_document')) {
					$flag 				= true;
					$quote_document		= $request->file('quote_document');
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $quote_document, 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					self::where('id',$quotation_data_id)->update(['quote_document'=>$media_business_img->id]);
				}*/
				######## MULTIPLE IMAGE UPLOAD CODE ############
				self::UploadQuotationMedia($request,$quotation_data_id,$company_id);
				########## MULTIPLE IMAGE UPLOAD ########
				$smsactionid 				= (new SendSMSAction)->submissionOfQuotation;
				$sms_text 					= trans('message.QUOTE_SUBMISSION',['NAME' => $vendor_name]);			
				$notification_action_id 	= (new PushNotificationAction)->actionQuotationCreate;
				$title 						= trans('message.CREATE_QUOTATION_TITLE');
				$message 					= trans('message.CREATE_QUOTATION_MESSAGE',['NO' => $requisition_no , 'NAME' => $vendor_name]);
				$customeData 				= array("id" => $quotation_data_id,"status"=>$notification_action_id);
				
				PushNotification::sendPushNotificationToUser($vendor_id,$company_user_id,VENDOR_TYPE,COMPANY_USER_TYPE,$quotation_data_id,$notification_action_id,"quotation_master",$title,$message,$customeData);
				SendSMS::sendMessage($vendor_id, $smsactionid,  $vendor_mobile, VENDOR_TYPE, SUBMISSION_OF_QUOTATION,NULL, NULL, $sms_text);
				QuotationItemDetail::StoreQuotationItem($request,$quotation_data_id,$user_id,$user_type,$vendor_gst_registerd);
				SaveCompanyActionLog((new CompanyLog)->actionVendorQuotationAdd,$quotation_data_id,"Quotation created","quotation_master",$user_id_data,$user_name_data,'',VENDOR_TYPE);
			}
			return $quotation_data_id;
		}catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		} 
	}

	/*
	Use 	: Quotation List
	Date 	: 08 April 2022
	Author 	: Hasmukhi
	*/
	public static function getQuotationList($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? $request->quotation_id : 0);
		$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
		$shipping_address_id = (isset($request->shipping_address_id) && (!empty($request->shipping_address_id)) ? $request->shipping_address_id : "");
		$keyword 		= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)): "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$result 		= [];
		$vendor_id 		= 0;
		$head_user 		= "";
		if($user_type == COMPANY_USER_TYPE) {
			$head_user 	= CompanyUser::getUserData($user_id);
		}
		if($user_type == VENDOR_TYPE) {
			$vendor_id = $user_id;
		}
		$data = self::select('quotation_master.*','company.company_name',
								'company.company_email',
								'VM.name as vendor_name',
								'VM.email as vendor_email',
								'VM.mobile as vendor_mobile',
								'VM.regional_segment',
								'VM.gst_registerd as gst_registerd',
								'VM.is_msme_act',
								'RM.shipping_address_id as shipping_address_id',
								'RM.company_branch_id as company_branch_id',
								'RM.cost_type as requisition_cost_type',
								'RM.title as requisition_title',
								'RM.requisition_no as requisition_no',
								'RM.is_approve as requsition_approve',
								'VB.ho_name as vendor_branch_title',
								'VB.gst_no as vendor_gst_no',
								DB::raw("CONCAT(VB.address,',',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',VB.zipcode) as vendor_branch_address"),
								'company_branches.ho_name as company_branch_title',
								DB::raw("CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',company_branches.zipcode) as company_branch_address"))
						->leftjoin('requisition_master as RM','RM.id','quotation_master.requisition_id')
						->leftjoin('vendor_po as VP','VP.quotation_id','quotation_master.id')
						->leftjoin('company_master as company','company.id','RM.company_id')
						->leftjoin('company_branches','company_branches.id','RM.company_branch_id')
						->leftjoin('vendor_master as VM','quotation_master.vendor_id','VM.id')
						->leftjoin('vendor_branches as VB','quotation_master.vendor_branch_id','VB.id')
						->leftJoin("country_master","VB.country","=","country_master.country_id")
						->leftJoin("state_master","VB.state","=","state_master.state_id")
						->leftJoin("city_master","VB.city","=","city_master.city_id")
						->leftjoin('company_user as CU','CU.companyuserid','RM.created_by');
		if(!empty($quotation_id)) {
			$data->where('quotation_master.id',$quotation_id);
		}
		if($user_type == VENDOR_TYPE && !empty($user_id)) {
			$data->where('quotation_master.created_by',$user_id);
		} else {
			if(!empty($user_id)) {
				$group_id = CompanyUser::where('companyuserid',$user_id)->value('user_type');
				$isAdminRight				= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnAdminRights,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
				if ($isAdminRight != true) {
					$data->where(function($query) use ($head_user,$user_id) {
						$query->where('RM.created_by',$user_id);
						$query->orWhereIn('CU.companyuserid',$head_user);
					});
				}
				$allowed_locations = getAllowedLocations($user_id);
				if (!empty($allowed_locations)) {
					$data->where(function($query) use ($allowed_locations) {
						//$query->whereIn('RM.company_branch_id',$allowed_locations);
						$query->WhereIn('RM.shipping_address_id',$allowed_locations);
					});
				}
			}
		}
		if(!empty($requisition_id)) {
			$data->where('quotation_master.requisition_id',$requisition_id);
		}
		if(!empty($shipping_address_id)) {
			$data->Where("RM.shipping_address_id",$shipping_address_id);
		}
		if (!empty($keyword)) {
			$data->where(function($q) use ($keyword) {
				$q->where(DB::raw("RM.title"),"like","%".trim($keyword)."%");
				$q->orWhere(DB::raw("quotation_master.quotation_no"),"like","%".trim($keyword)."%");
				$q->orWhere(DB::raw("VM.name"),"like","%".trim($keyword)."%");
				$q->orWhere(DB::raw("VP.po_number"), 'like', "%{$keyword}%");
				$q->orWhere(DB::raw("RM.requisition_no"), 'like', "%{$keyword}%");
			});
		}
		//LiveServices::toSqlWithBinding($data);
		if (!empty($start_date) && !empty($end_date)) {
			$data->whereBetween('quotation_master.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$data->whereBetween('quotation_master.created_at', [$start_date." 00:00:00", $start_date." 23:59:59"]);
		} elseif (!empty($end_date)) {
			$data->whereBetween('quotation_master.created_at', [$end_date." 00:00:00", $end_date." 23:59:59"]);
		}

		if (isset($request->quotation_no) && !empty($request->quotation_no)) {
			$data->where(DB::raw("quotation_master.quotation_no"), 'like', "%{$request->quotation_no}%");
		}
		if (isset($request->requisition_no) && !empty($request->requisition_no)) {
			$data->where(DB::raw("RM.requisition_no"), 'like', "%{$request->requisition_no}%");
		}
		if (isset($request->vendor_name) && !empty($request->vendor_name)) {
			$data->where(DB::raw("VM.name"), 'like', "%{$request->vendor_name}%");
		}
		if (isset($request->keyword) && !empty($request->keyword)) {
			$data->where(function($query) use ($keyword) {
				$query->Where(DB::raw("quotation_master.quotation_no"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("VM.name"),"like","%".trim($keyword)."%");
			});
		}
		
		if($web == 1) {
			$data = $data->groupBy('quotation_master.id')->orderBy('quotation_master.id','desc')->get();
		} else {
			$data = $data->groupBy('quotation_master.id')->orderBy('quotation_master.id','desc')->paginate($limit)->toArray();

			foreach($data['result'] as $key=>$value) {
				$company_branch_id 	= (isset($value["company_branch_id"]) && (!empty($value["company_branch_id"])) ? $value["company_branch_id"] : "");
				$vendor_branch_id 	= (isset($value["vendor_branch_id"]) && (!empty($value["vendor_branch_id"])) ? $value["vendor_branch_id"] : "");
				$quotation_id 		= (isset($value["id"]) && (!empty($value["id"])) ? $value["id"] : "");
				$company_state_id	= CompanyBranch::where('id',$company_branch_id)->value('state');
				$vendor_state_id	= VendorBranches::where('id',$vendor_branch_id)->value('state');
				$com_state_code		= StateMaster::where('state_id',$company_state_id)->value('gst_state_code_id');
				$ven_state_code		= StateMaster::where('state_id',$vendor_state_id)->value('gst_state_code_id');
				$sameState 			= ($com_state_code == $ven_state_code) ? true : false;
				$vendor_id 			= (isset($value['vendor_id']) && (!empty($value['vendor_id'])) ? $value['vendor_id'] : 0);
				$po_quotation_id	= VendorPO::where('quotation_id',$quotation_id)->count();
				$ItemData 			= QuotationItemDetail::quotationItemList($request,$quotation_id);
				$quote_document 	= (isset($value["quote_document"]) && (!empty($value["quote_document"])) ? MediaMaster::getMediaFromStorageById($value["quote_document"]) : []);
				$quote_document 	= QuotationMediaMaster::GetQuotationMediaData($quotation_id);
				$ItemDataCount 		= (!empty($ItemData)) ? count($ItemData) : 0;
				$request->request->add(['quotation_id' => $quotation_id,'user_type'=>$user_type]);
				$po_quotation_count = VendorPOItem::poItemDetail($request,true);
				$isEditable 		= (($po_quotation_count) == $ItemDataCount) ? false : true;
				$data['result'][$key]['enc_quotation_id'] 	= encode($quotation_id);
				$data['result'][$key]['sameState'] 			= $sameState;
				$data['result'][$key]['itemFlag'] 			= $isEditable;
				$data['result'][$key]['quotationPDFUrl'] 	= (!empty($data)) ? url('api/company/quotation-pdf')."/".encode($value['id']) : "";
				$data['result'][$key]['itemData'] 			= $ItemData;
				$data['result'][$key]['quote_doc'] 			= $quote_document;
				$data['result'][$key]['po_data'] 			= VendorPO::quotationPOData($request,$quotation_id);
				$data['result'][$key]['shipping_address'] 	= CompanyBranch::GetCompanyBranchFullAddress($value['shipping_address_id']);
				if(isset($value['expiry_date']) && !empty($value['expiry_date']) && (date('Y-m-d') > $value['expiry_date'])){
					$data['result'][$key]['is_expired'] = 1;
				} else {
					$data['result'][$key]['is_expired'] = 0;
				}
			}
		}
		return $data;
	}

	/*
	Use 	: Quotation List on Web
	Date 	: 16 May 2022
	Author 	: Hasmukhi
	*/
	public static function getQuotationListWeb($request,$user_id,$user_type){

		$data 	= self::getQuotationList($request,$user_id,$user_type);
		return DataTables::of($data)
			->addIndexColumn()
			->editColumn('quotation_no',function($row) use ($user_type){
				$routeQuotationDetail 	= (($user_type == COMPANY_USER_TYPE) ? route('company.users.quotation.view-quotation',['id'=>encode($row->id)]) : route('vendor.quotation.view-quotation',['id'=>encode($row->id)]));
				$linktext = '<a title="View Quotation Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeQuotationDetail.'" data-service-type="W" data-title="'.__('company::quotation.quotation_no').'# '.$row->quotation_no.'"><b class="text-sm">'.$row->quotation_no.'</b></a>';
				return $linktext;
			})->editColumn('requisition_no',function($row) use ($user_type) {
				$routeReqDetail 		= (!empty($user_type == COMPANY_USER_TYPE) ? route('company.users.requsition.show',['requisition_id'=>encode($row->requisition_id)]) : route('vendor.requsition.show',['id'=>encode($row->requisition_id)]));
				$linktext 				= '<a title="View Requsition" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeReqDetail.'" data-service-type="W" data-title="'.__('company::requisition.requisition_no').'# '.$row->requisition_no.'"><b>'.$row->requisition_no.'</b></a>';
				return $linktext;
			})->editColumn('vendor_name',function($row) use ($user_type) {
				if ($row->is_msme_act == 1) {
					$text 	= $row->vendor_name.' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
				} else {
					$text = $row->vendor_name;
				}
				return $text;
			})->addColumn('create_date',function($row){
				return date(LIST_DATE_FORMAT,strtotime($row['created_at']));
			})->addColumn('update_date',function($row){
				return date(LIST_DATE_FORMAT,strtotime($row['updated_at']));
			})->addColumn('action',function($row) use ($user_type){
				$action = ['row' => $row];
				return view("company::quotation.action", $action)->render();				
			})->rawColumns(['quotation_no','requisition_no','vendor_name', 'action'])
			->make(true);
	}

	/*
	Use 	: Quotation PDF
	Date 	: 21 April 2022
	Author 	: Hasmukhi
	*/
	public static function getQuotationPDF($request)
	{
		$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id)) ? decode($request->quotation_id) : 0);
		$requisition_id = (isset($request->requisition_id) && (!empty($request->requisition_id)) ? $request->requisition_id : 0);
		$result 		= [];
		$vendor_id 		= 0;
		$data = self::select('quotation_master.*','company.company_name',
								'company.id as company_data_id',
								'company.company_email',
								'company.company_logo',
								'company_branches.gst_no as branch_gst_no',
								'company_branches.cin_no as branch_cin_no',
								'company_branches.ho_name as branch_name',
								'company_branches.ho_name as company_branch_title',
								'country_master.country_name as branch_country_name',
								'state_master.state_name as branch_state_name' ,
								'city_master.city as branch_city_name',
								'company_branches.zipcode as branch_zipcode',
								'VM.name as vendor_name',
								'VM.email as vendor_email',
								'VM.mobile as vendor_mobile',
								'VB.gst_no as vendor_gst_no',
								'VM.cin_no as vendor_cin_no',
								'RM.company_branch_id as company_branch_id',
								'RM.id as requisition_id',
								'RM.title as requisition_title',
								'RM.requisition_no as requisition_no',
								'VB.ho_name as vendor_branch_title',
								'VP.quotation_id as vendor_quotation_id',
								'RM.shipping_address_id',
								DB::raw("CONCAT(VB.address,',',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',VB.zipcode) as vendor_address"),
								DB::raw("CONCAT(company_branches.address1,', ',company_branches.address2,'  ,',cbc.city,', ',cbs.state_name,', ',company_branches.zipcode) as branch_address"),
								DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
								DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
								DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
								DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS create_by_name"))
						->leftjoin('requisition_master as RM','RM.id','quotation_master.requisition_id')
						->leftjoin('company_master as company','company.id','RM.company_id')
						->leftjoin('company_branches','company_branches.id','RM.company_branch_id')
						->leftJoin("state_master as cbs","company_branches.state","=","cbs.state_id")
						->leftJoin("city_master as cbc","company_branches.city","=","cbc.city_id")
						->leftjoin('vendor_master as VM','quotation_master.vendor_id','VM.id')
						->leftjoin('vendor_branches as VB','quotation_master.vendor_branch_id','VB.id')
						->leftJoin("country_master","VB.country","=","country_master.country_id")
						->leftJoin("state_master","VB.state","=","state_master.state_id")
						->leftJoin("city_master","VB.city","=","city_master.city_id")
						->leftJoin("vendor_po as VP","VP.quotation_id","=","quotation_master.id")
						->leftjoin('company_user as APPROVER','VP.approved_by','APPROVER.companyuserid')
						->leftjoin('company_user as CHECKER','VP.checked_by','CHECKER.companyuserid')
						->leftjoin('company_user as VERIFIER','VP.verify_by','VERIFIER.companyuserid')
						->leftjoin('company_user as CREATER','CREATER.companyuserid','VP.created_by');
		if(!empty($quotation_id)) {
			$data->where('quotation_master.id',$quotation_id);
		}
		if(!empty($requisition_id)) {
			$data->where('quotation_master.requisition_id',$requisition_id);
		}
		$data 				= $data->groupBy('quotation_master.id')->orderBy('quotation_master.id','desc')->first();
		$company_id 		= (isset($data->company_data_id) && (!empty($data->company_data_id)) ? $data->company_data_id : "");
		$company_branch_id 	= (isset($data->company_branch_id) && (!empty($data->company_branch_id)) ? $data->company_branch_id : "");
		$shipping_address_id 	= (isset($data->shipping_address_id) && (!empty($data->shipping_address_id)) ? $data->shipping_address_id : "");
		$vendor_branch_id 	= (isset($data->vendor_branch_id) && (!empty($data->vendor_branch_id)) ? $data->vendor_branch_id : "");
		$company_state_id	= CompanyBranch::where('id',$company_branch_id)->value('state');
		$vendor_state_id	= VendorBranches::where('id',$vendor_branch_id)->value('state');
		$com_state_code		= StateMaster::where('state_id',$company_state_id)->value('gst_state_code_id');
		$ven_state_code		= StateMaster::where('state_id',$vendor_state_id)->value('gst_state_code_id');
		$approved_by_name 	= (isset($data->approved_by_name) && (!empty($data->approved_by_name)) ? $data->approved_by_name : "");
		$checked_by_name 	= (isset($data->checked_by_name) && (!empty($data->checked_by_name)) ? $data->checked_by_name : "");
		$verified_by_name 	= (isset($data->verified_by_name) && (!empty($data->verified_by_name)) ? $data->verified_by_name : "");
		$create_by_name 	= (isset($data->create_by_name) && (!empty($data->create_by_name)) ? $data->create_by_name : "");
		$terms_condition 	= (isset($data->terms_condition) && (!empty($data->terms_condition)) ? $data->terms_condition : "");
		$sameState 			= ($com_state_code == $ven_state_code) ? true : false;
		
		$CompanyHeadOfficeData	= CompanyBranch::select(DB::raw("CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',zipcode) as com_register_office"),'company_branches.gst_no as com_register_gst_no')
			->where('company_id',$company_id)
			->where('is_head_qtr',1)
			->leftJoin("country_master", "company_branches.country", "=", "country_master.country_id")
			->leftJoin("state_master", "company_branches.state", "=", "state_master.state_id")
			->leftJoin("city_master", "company_branches.city", "=", "city_master.city_id")
			->first();
		$shipping_data	= CompanyBranch::select(DB::raw("CONCAT(company_branches.address1,' ,', company_branches.address2,' ,',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',zipcode) as shipping_address"),'company_branches.gst_no as com_register_gst_no')
			->where('company_branches.id',$shipping_address_id)
			->leftJoin("country_master", "company_branches.country", "=", "country_master.country_id")
			->leftJoin("state_master", "company_branches.state", "=", "state_master.state_id")
			->leftJoin("city_master", "company_branches.city", "=", "city_master.city_id")
			->first();
		$com_register_office 	= (isset($CompanyHeadOfficeData->com_register_office) && (!empty($CompanyHeadOfficeData->com_register_office)) ? $CompanyHeadOfficeData->com_register_office : "");
		$com_register_gst_no 	= (isset($CompanyHeadOfficeData->com_register_gst_no) && (!empty($CompanyHeadOfficeData->com_register_gst_no)) ? $CompanyHeadOfficeData->com_register_gst_no : "");
		$company_logo_URL 		= "";
		$shipping_address= (isset($shipping_data->shipping_address) && (!empty($shipping_data->shipping_address)) ? $shipping_data->shipping_address : "");
		$companyLogo 			= $data->company_logo;
		if($companyLogo > 0) {
			$companyLogoData = MediaMaster::find($companyLogo);
			if($companyLogoData) {
				$company_logo_URL = url('/')."/storage/".$companyLogoData->image_path."/".$companyLogoData->server_name;
			}
		}
		$data->company_logo			= $company_logo_URL;
		$vendor_id 					= (isset($data->vendor_id) && (!empty($data->vendor_id)) ? $data->vendor_id : 0);
		$vendor_name 				= (isset($data->vendor_name) && (!empty($data->vendor_name)) ? $data->vendor_name : 0);
		$quote_document 			= (isset($data->quote_document) && (!empty($data->quote_document)) ? MediaMaster::getMediaFromStorageById($data->quote_document) : []);
		$data->shipping_address 	= $shipping_address;
		$data->enc_quotation_id 	= encode($data->id);
		$data->same_state_flag		= $sameState;
		$data->approved_by_name		= $approved_by_name;
		$data->checked_by_name		= $checked_by_name;
		$data->verified_by_name		= $verified_by_name;
		$data->create_by_name		= $create_by_name;
		$data->vendor_name 			= $vendor_name;
		$data->com_register_office 	= $com_register_office;
		$data->com_register_gst_no 	= $com_register_gst_no;
		$data->terms_condition 		= $terms_condition;
		$data->quote_doc  			= $quote_document;
		$data->itemData 			= QuotationItemDetail::quotationItemList($request,$data->id,$vendor_id);		
		return $data;
	}

	/*
	Use 	: get Quotation Details
	Date 	: 21 April 2022
	Author 	: Hasmukhi
	*/
	public static function getQuotationDetails($request)
	{
		$quotation_id 	= (isset($request->quotation_id) && (!empty($request->quotation_id))?$request->quotation_id:0);
		$result 		= [];
		$vendor_id 		= 0;
		$data = self::select(	'quotation_master.*',
								'company.company_name',
								'company.id as company_data_id',
								'company.company_email',
								'company.company_logo',
								'company_branches.gst_no as branch_gst_no',
								'company_branches.cin_no as branch_cin_no',
								'company_branches.ho_name as branch_name',
								'company_branches.ho_name as company_branch_title',
								'country_master.country_name as branch_country_name',
								'state_master.state_name as branch_state_name' ,
								'city_master.city as branch_city_name',
								'company_branches.zipcode as branch_zipcode',
								'VM.name as vendor_name',
								'VM.email as vendor_email',
								'VM.mobile as vendor_mobile',
								'VM.regional_segment',
								'VB.gst_no as vendor_gst_no',
								'RM.company_branch_id as company_branch_id',
								'RM.shipping_address_id',
								'RM.id as requisition_id',
								'RM.title as requisition_title',
								'RM.requisition_no as requisition_no',
								'RM.company_project_id',
								'RM.cost_type as requisition_cost_type',
								'VB.ho_name as vendor_branch_title',
								'VP.quotation_id as vendor_quotation_id',
								DB::raw("CONCAT(VB.address,',',country_master.country_name,' ,',state_master.state_name,' ,',city_master.city,' ,',VB.zipcode) as vendor_address"),
								DB::raw("CONCAT(company_branches.address1,' ,', company_branches.address2) as branch_address"),
								DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
								DB::raw("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) AS checked_by_name"),
								DB::raw("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) AS verified_by_name"),
								DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS create_by_name"))
						->leftjoin('requisition_master as RM','RM.id','quotation_master.requisition_id')
						->leftjoin('company_master as company','company.id','RM.company_id')
						->leftjoin('company_branches','company_branches.id','RM.company_branch_id')
						->leftjoin('vendor_master as VM','quotation_master.vendor_id','VM.id')
						->leftjoin('vendor_branches as VB','quotation_master.vendor_branch_id','VB.id')
						->leftJoin("country_master","VB.country","=","country_master.country_id")
						->leftJoin("state_master","VB.state","=","state_master.state_id")
						->leftJoin("city_master","VB.city","=","city_master.city_id")
						->leftJoin("vendor_po as VP","VP.quotation_id","=","quotation_master.id")
						->leftjoin('company_user as APPROVER','VP.approved_by','APPROVER.companyuserid')
						->leftjoin('company_user as CHECKER','VP.checked_by','CHECKER.companyuserid')
						->leftjoin('company_user as VERIFIER','VP.verify_by','VERIFIER.companyuserid')
						->leftjoin('company_user as CREATER','CREATER.companyuserid','VP.created_by');
		if(!empty($quotation_id)) {
			$data->where('quotation_master.id',$quotation_id);
		}
		if(!empty($requisition_id)) {
			$data->where('quotation_master.requisition_id',$requisition_id);
		}
		$data = $data->groupBy('quotation_master.id')->orderBy('quotation_master.id','desc')->first();
		if($data){
			$company_id 			= $data->company_id;
			$company_branch_id 		= $data->company_branch_id;
			$vendor_branch_id 		= $data->vendor_branch_id;
			$com_state_code			= CompanyBranch::GetGSTDisplayCodeForBranch($company_branch_id);
			$ven_state_code			= VendorBranches::GetGSTDisplayCodeForVendorBranch($vendor_branch_id);
			$sameState 				= ($com_state_code == $ven_state_code) ? true : false;
			$approved_by_name 		= $data->approved_by_name;
			$checked_by_name 		= $data->checked_by_name;
			$verified_by_name 		= $data->verified_by_name;
			$create_by_name 		= $data->create_by_name;
			$vendor_id 				= $data->vendor_id;
			$vendor_name 			= $data->vendor_name;
			$data->same_state_flag	= $sameState;
			$data->enc_quotation_id = encode($data->id);
			$comRegOffice 			= "";
			$comRegGSTNo 			= "";
			$ComRegOffData			= CompanyBranch::GetCompanyRegisterOffice($company_id,0,1);
			if(!empty($ComRegOffData)){
				$comRegOffice 		= $ComRegOffData->com_register_office;
				$comRegGSTNo 		= $ComRegOffData->com_register_gst_no;
			}
			$data->com_register_office 	= $comRegOffice;
			$data->com_register_gst_no 	= $comRegGSTNo;
			$company_logo_URL 		= "";
			$companyLogo 			= $data->company_logo;
			if($companyLogo > 0) {
				$companyLogoData = MediaMaster::find($companyLogo);
				if($companyLogoData) {
					$company_logo_URL = url('/')."/storage/".$companyLogoData->image_path."/".$companyLogoData->server_name;
				}
			}
			$data->company_logo	= $company_logo_URL;
			//$data->quote_doc 	= (isset($data->quote_document) && (!empty($data->quote_document)) ? MediaMaster::getMediaFromStorageById($data->quote_document) : array());
			$data->quote_doc 	= QuotationMediaMaster::GetQuotationMediaData($quotation_id);
			
			$itemData 			= QuotationItemDetail::quotationItemList($request,$data->id,$vendor_id);
			$data->itemData 	= $itemData;
			$ItemDataCount 		= (!empty($ItemData)) ? count($ItemData) : 0;
			$po_quotation_count = VendorPOItem::poItemDetail($request,true);
			$isEditable 		= (($po_quotation_count) == $ItemDataCount) ? true : true;
			$data->item_flag 	= 1;
		}
		return $data;
	}

	/*
	Use 	: get quotation number
	Date 	: 07 June 2022
	Author 	: Hasmukhi
	*/
	public static function getQuotationNumber($quotation_id) {
		$quotation_no = self::where('id',$quotation_id)->value('quotation_no');
		return $quotation_no;
	}

	/*
	Use 	: upload media for quOtation
	Author 	: Axay Shah
	Date 	: 18 Aug,2022
	*/
	public static function UploadQuotationMedia($REQUEST,$QUOTATION_ID=0,$COMPANY_ID=0){
		$CNT 	= (isset($REQUEST->file_cnt) && !empty($REQUEST->file_cnt)) ? $REQUEST->file_cnt : 0;
		$PATH 	= QUOTATION_PATH."/".$QUOTATION_ID."/";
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
					QuotationMediaMaster::SaveQuotationMedia($QUOTATION_ID,$MEDIA_ID);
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
						QuotationMediaMaster::SaveQuotationMedia($QUOTATION_ID,$MEDIA_ID);
					}
				}
			}
		}
	}

	/*
	Use 	: Get total Quotation Count
	Date 	: 06/01/2023
	Author 	: Hardik
	*/
	public static function getQuotationCount($user_id=0,$user_type=0)
	{
		$vendor_id 		= 0;
		$head_user 		= "";
		if($user_type == COMPANY_USER_TYPE) {
			$head_user 	= CompanyUser::getUserData($user_id);
		}
		if($user_type == VENDOR_TYPE) {
			$vendor_id = $user_id;
		}
		$data = self::select('quotation_master.*')
						->leftjoin('requisition_master as RM','RM.id','quotation_master.requisition_id')
						->leftjoin('company_user as CU','CU.companyuserid','RM.created_by');
		if($user_type == VENDOR_TYPE && !empty($user_id)) {
			$data->where('quotation_master.created_by',$user_id);
		} else {
			if(!empty($user_id)) {
				$data->where(function($query) use ($head_user,$user_id) {
					$query->where('RM.created_by',$user_id);
					$query->orWhereIn('CU.companyuserid',$head_user);
				});
				// $allowed_locations = getAllowedLocations($user_id);
				// if (!empty($allowed_locations)) {
				// 	$data->where(function($query) use ($allowed_locations) {
				// 		//$query->whereIn('RM.company_branch_id',$allowed_locations);
				// 		$query->WhereIn('RM.shipping_address_id',$allowed_locations);
				// 	});
				// }
			}
		}
		$totalcount 	= 		$data->count();
		return $totalcount;
	}

}

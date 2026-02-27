<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use DataTables;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Facades\LiveServices;

class CompanyLog extends Model
{
    protected $table    					= "company_log";
    protected $guarded 	    					= ['log_id'];

	public $actionVendorRegister						= 1;
	public $actionVendorEdit						= 2;
	public $actionVendorApprove						= 3;
	public $actionVendorBranchApprove					= 44;
	public $actionVendorBranchCreate					= 45;
	public $actionVendorBranchEdit						= 46;
	public $actionVendorBranchChnageStatus					= 47;
	public $actionVendorChangeStatus					= 4;
	public $actionVendorGenerateInvoice					= 71;

	public $actionItemCreate						= 5;
	public $actionItemUpdate						= 6;
	public $actionItemApprove						= 7;
	public $actionItemChangeStatus						= 8;

	//PO
	public $actionVendorPOCreate						= 9;
	public $actionVendorPOEdit						= 10;
	public $actionVendorPOApprove						= 11;
	public $actionVendorPOChangeStatus					= 12;
	public $actionVendorPOVerify						= 37;
	public $actionVendorPOChecked						= 39;
	public $actionVendorPOClosed						= 70;
	public $actionVendorPOMaterialReceived					= 67;
	public $actionPOQueryGenerate 						= 68;
	public $actionPOQueryResolved 						= 69;

	//Invoice
	public $actionInvoiceGenerate   					= 13;
	public $actionInvoiceApprove   						= 14;
	public $actionVendorInvoiceVerify					= 38;
	public $actionVendorInvoiceChecked					= 40;
	public $actionVendorInvoiceAudited					= 66;
	public $actionVendorInvoiceRejected					= 48;
	public $actionInvoiceUpdate   						= 49;
	public $actionInvoiceUploaded   					= 65;
	public $actionVendorHardCopyReceived   					= 50;
	public $actionInvoiceRejectedFromAccounting   				= 51;
	public $actionInvoiceStoreAccounting   					= 52;
	public $actionUploadPaymentSheet   					= 53;
	
	public $actionLogout 							= 15;
	public $actionParameterCreate						= 16;
	public $actionparameterEdit						= 17;
	public $actionParameterChangeStatus					= 18;
	public $actionCompanyBranchCreate					= 19;
	public $actionCompanyBranchEdit						= 20;
	public $actionCompanyBranchChangeStatus					= 21;
	public $actionInvoiceQueryGenerate					= 64;

	//Vendor
	public $actionVendorBasicDetailStore					= 22;
	public $actionVendorGstDataStore					= 23;
	public $actionVendorPANCINDataStore					= 24;
	public $actionVendorBankDataStore					= 25;
	public $actionVendorMAMEDataStore					= 26;
	public $actionVendorContactDataStore					= 27;
	public $actionVendorBasicDetailUpdate					= 28;
	public $actionVendorGstDataUpdate					= 29;
	public $actionVendorPANCINDataUpdate					= 30;
	public $actionVendorBankDataUpdate					= 31;
	public $actionVendorMAMEDataUpdate					= 32;
	public $actionVendorContactDataUpdate					= 33;
	public $actionVendorSendReference					= 54;

	//Branch
	public $actionVendorBranchStore						= 55;
	public $actionVendorBranchUpdate					= 56;
	public $actionVendorBranchChangeStatus					= 57;

	public $actionBranchStore						= 60;
	public $actionBranchUpdate						= 61;
	public $actionBranchDelete						= 62;

	//User
	public $actionCompanyUserStore						= 58;
	public $actionCompanyUserUpdate						= 59;

	//Pettycash
	public $actionPettyCashEnable						= 75;
	public $actionCompanyUserBalanceAdd					= 76;
	public $actionPettyCashStore 						= 77;
	public $actionPettyCashUpdate 						= 78;
	public $actionPettyCashUpdateStatus 					= 79;

	//Requisition
	public $actionRequisitionAdd						= 34;
	public $actionRequisitionUpdate						= 35;
	public $actionRequisitionDelete						= 36;
	public $actionRequisitionApprove					= 41;
	public $actionRequisitionVerify						= 42;
	public $actionRequisitionCheck						= 43;

	//Requisition
	public $actionVendorQuotationAdd					= 63;
	//Department
	public $actionDepartmentCreate						= 72;
	public $actionDepartmentUpdate						= 73;
	public $actionDepartmentDelete						= 74;

	//Designation
	public $actionDesignationCreate						= 80;
	public $actionDesignationUpdate						= 81;
	public $actionDesignationDelete						= 82;

	//Role
	public $actionRoleCreate						= 83;
	public $actionRoleUpdate						= 84;
	public $actionRoleDelete						= 85;

	//Matrix
	public $actionMatrixUpdate							= 86;
	public $actionMatrixCreate							= 87;
	public $actionMatrixDelete							= 88;

	//Bank
	public $actionBankChangeStatus						= 89;

	//CompanyProject
	public $actionCompanyProjectCreate				= 90;
	public $actionCompanyProjectUpdate				= 91;
	public $actionCompanyProjectDelete				= 92;



	public static function writelog($userid, $actionid, $actionvalue="", $request_from="",$remark="", $action_value_table="", $requested_by="")
	{
		// pr($actionvalue);exit();
		$CustomerLog 	= array("log_ip"			=> getUserIp(),
							"log_date"				=> NOW(),
							"log_user_id"			=> $userid,
							"request_from"			=> $request_from,
							"requested_by"			=> $requested_by,
							"action_id"				=> $actionid,
							"action_value"			=> $actionvalue,
							"action_value_table"	=> $action_value_table,
							"remark"				=> $remark);
		$Log 		= self::create($CustomerLog);
		return $Log;
	}

	/*
	Use 	: Log Query
	Date 	: 17/01/2023
	Author 	: Hardik
	*/
	public static function getLogQuery($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$query 			= self::select('company_log.*',
							DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS requested_by_name"),'VM.name AS vendorName','cla.id as company_log_action_id','cla.action_desc')
							->leftjoin("company_user as CREATER",function($q){
								$q->on("company_log.log_user_id","CREATER.companyuserid")->where("company_log.requested_by",1);
							})
							->leftjoin("vendor_master as VM",function($q){
								$q->on("company_log.log_user_id","VM.id")->where("company_log.requested_by",2);
							})
							->leftjoin('company_log_action as cla','company_log.action_id','cla.action_id');
							// ->where('company_log.log_date', '>=', Carbon::today()->subDays(30));
		if(isset($request->action_by) && !empty($request->action_by)){
			$query->where(function($q) use ($request){
				$q->where(DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname)"), 'LIKE', "%{$request->action_by}%");
				$q->orWhere(DB::raw("VM.name"), 'LIKE', "%{$request->action_by}%");
			});
		}
		if(isset($request->user_type) && !empty($request->user_type)){
			$query->where(DB::raw("requested_by"), '=', "{$request->user_type}");
		}
		if(isset($request->request_from) && $request->request_from!=''){
			$query->where(DB::raw("request_from"), '=', "{$request->request_from}");
		}
		if(isset($request->action) && !empty($request->action)){
			$query->where(DB::raw("cla.id"), '=', "{$request->action}");
		}
		if (!empty($start_date) && !empty($end_date)) {
			$query->whereBetween('log_date', [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$query->where('log_date', ">=", $start_date." 00:00:00")
				->where("log_date", "<=", $start_date." 23:59:59");
		} elseif (!empty($end_date)) {
			$query->where('log_date', ">=", $end_date." 00:00:00")
					->where("log_date", "<=", $end_date." 23:59:59");
		}

		//LiveServices::toSqlWithBinding($query);
		return $query;
	}

	public static function getLogList($request,$user_id=0,$user_type=0,$count=0,$isFromExport=false){
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);

		$data 			= self::getLogQuery($request,$user_id,$user_type)->orderBy('company_log.log_id','desc');

		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if($count == 0 && !$isFromExport) {
				$data 	= $data->skip($start)->take($length)->get();
			} elseif($isFromExport){
				$data 	= $data->get();
			}

			foreach($data as $key=>$value) {
				$data[$key]['log_id'] 				= $value['log_id'];
				$data[$key]['log_ip'] 				= $value['log_ip'];
				$data[$key]['log_date'] 			= $value['log_date'];
				$data[$key]['user_type'] 			= $value['requested_by'];
				$data[$key]['request_from'] 		= $value['request_from'];
				$data[$key]['requested_by'] 		= ($value['requested_by']==1)?$value['requested_by_name']:$value['vendorName'];
				$data[$key]['action_id'] 			= $value['action_id'];
				$data[$key]['action'] 				= $value['action_desc'];
				$data[$key]['action_value'] 		= $value['action_value'];
				$data[$key]['remark'] 				= $value['remark'];
			}
			$result  = 	$data;
		}
		return $result;
	}

	/*
	Use 	: Log List on Web
	Date 	: 18/01/2023
	Author 	: Hardik
	*/
	public static function getLogListWeb($request,$user_id,$user_type){
		$data 			= self::getLogList($request,$user_id,$user_type);
		$totalRecord 	= self::getLogList($request,$user_id,$user_type,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord
			])
			->addIndexColumn()
			->addColumn('log_date',function($row) {
				$log_date 		= "-";
				if($row['log_date'] != "0000-00-00 00:00:00" && !empty($row['log_date'])){
					$log_date 	= date(LIST_DATE_FORMAT,strtotime($row['log_date']));
				} 
				return $log_date;
			})
			->addColumn('request_from',function($row) {
				$request_from 		= "-";
				if($row['request_from']==0) {
					$request_from 	= 'Mobile';
				} else if($row['request_from']==1) {
					$request_from 	= 'Web';
				}
				return $request_from;
			})
			->addColumn('user_type',function($row) {
				$user_type 		= "-";
				if($row['user_type']==1) {
					$user_type 	= 'Company';
				} else if($row['user_type']==2) {
					$user_type 	= 'Vendor';
				}
				return $user_type;
			})
			->editColumn('requested_by',function($row) {
				if($row['user_type']== 'Vendor' && empty($row['requested_by'])) {
					return 'Vendor';
				}
				return $row['requested_by'];
			})
			->addColumn('action_value_name',function($row) {
				$actionValueQuery 	= DB::table($row->action_value_table)->where('id',$row->action_value);
				$action_value_name 	= "-";
				switch($row->action_value_table) {
					case 'vendor_po_invoice_master' :
						$action_value_name	= $actionValueQuery->value('invoice_reference_no');
						break;
					case 'vendor_po' :
						$action_value_name	= $actionValueQuery->value('po_number');
						break;
					case 'requisition_master' :
						$action_value_name	= $actionValueQuery->value('requisition_no');
						break;
					case 'quotation_master' :
						$action_value_name	= $actionValueQuery->value('quotation_no');
						break;
					case 'vendor_master' :
						$action_value_name	= $actionValueQuery->value('vendor_code');
						break;
					case 'company_branches' :
						$action_value_name	= $actionValueQuery->value('ho_name');
						break;
					case 'vendor_branches' :
						$action_value_name	= $actionValueQuery->value('ho_name');
						break;
					case 'company_parameter' :
						$action_value_name	= $actionValueQuery->value('para_value');
						break;
					case 'company_user' :
						$action_value_name	= DB::table($row->action_value_table)->where('companyuserid',$row->action_value)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
						break;
					case 'company_user' :
						$action_value_name	= DB::table($row->action_value_table)->where('companyuserid',$row->action_value)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
						break;
					default:
						$action_value_name	= $row->action_value;
				}
				if($row->action_value_table=="vendor_master") {
					$linktext = '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row->action_value)]).'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$action_value_name.'"><b class="text-sm">'.$action_value_name.'</b></a>';
					return $linktext;
				} else if($row->action_value_table=="vendor_po") {
					$linktext = '<div class="tooltips"><a data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.users.po.view-po',['id'=>encode($row->action_value)]).'"  data-title="'.__('company::vendor_po.po_no').'# '.$action_value_name.'"><b class="text-sm">'.$action_value_name.'</b></a></div>';
					return $linktext;
				} else if($row->action_value_table=="vendor_po_invoice_master") {
					$routeVendorInvDetail 	= route("company.po.invoice.detail",["id"=>encode($row->action_value)]);
					$linktext 				= '<a title="View Invoice Details" data-toggle="tooltip" class="text-primary view-details text-sm"  href="'.$routeVendorInvDetail.'" target="_blank" ><b class="text-sm">'.$action_value_name.'</b></a>';
					return $linktext;
				} else if($row->action_value_table=="requisition_master") {
					$routeRequisitionDetail 	= route('company.users.requsition.show',['requisition_id'=>encode($row->action_value)]);
					$linktext 					= '<a title="View Requisition Details" class="text-primary view-details text-sm" data-toggle="tooltip" onclick="javascript:return modalForm(this);" data-url="'.$routeRequisitionDetail.'" data-service-type="W" data-title="'.__('company::requisition.requisition_num_title').'# '.$action_value_name.'"><b class="text-sm">'.$action_value_name.'</b></a>';
					return $linktext;
				} else if($row->action_value_table=="quotation_master") {
					$routeQuotationDetail 	= route('company.users.quotation.view-quotation',['id'=>encode($row->action_value)]);
					$linktext 				= '<a title="View Quotation Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeQuotationDetail.'" data-service-type="W" data-title="'.__('company::quotation.quotation_no').'# '.$action_value_name.'"><b class="text-sm">'.$action_value_name.'</b></a>';
					return $linktext;
				} else {
					return $action_value_name;
				}

			})
			->rawColumns(['log_date','request_from','user_type','action_value_name'])
			->make(true);
	}

	/*
	Use 	: Log Query
	Date 	: 17/01/2024
	Author 	: Arun
	*/
	public static function getAuditQuery($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$query 			= DB::table('audits')->select('audits.*',
							DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS requested_by_name"),'VM.name AS vendorName')
							->leftjoin("company_user as CREATER",function($q){
								$q->on("audits.user_id","CREATER.companyuserid");
							})
							->leftjoin("vendor_master as VM",function($q){
								$q->on("audits.user_id","VM.id");
							});
		if(isset($request->action_by) && !empty($request->action_by)){
			$query->where(function($q) use ($request){
				$q->where(DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname)"), 'LIKE', "%{$request->action_by}%");
				$q->orWhere(DB::raw("VM.name"), 'LIKE', "%{$request->action_by}%");
			});
		}
		if(isset($request->user_type) && !empty($request->user_type)){
			if($request->user_type == 1) {
				$text = 'CompanyUser';
				$query->where(DB::raw("audits.user_type"), 'LIKE', "%{$text}%");
			} elseif ($request->user_type == 2) {
				$text = 'VendorMaster';
				$query->where(DB::raw("audits.user_type"), 'LIKE', "%{$text}%");
			}
		}
		if(isset($request->audit_type) && !empty($request->audit_type)){
			$query->where(DB::raw("audits.auditable_type"), 'LIKE', "%{$request->audit_type}%");
		}
		if(isset($request->request_from) && $request->request_from!=''){
			$query->where(DB::raw("request_from"), '=', "{$request->request_from}");
		}
		if (!empty($start_date) && !empty($end_date)) {
			$query->whereBetween('audits.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$query->where('audits.created_at', ">=", $start_date." 00:00:00")
				->where("audits.created_at", "<=", $start_date." 23:59:59");
		} elseif (!empty($end_date)) {
			$query->where('audits.created_at', ">=", $end_date." 00:00:00")
					->where("audits.created_at", "<=", $end_date." 23:59:59");
		}
		//LiveServices::toSqlWithBinding($query);
		return $query;
	}

	public static function getAuditList($request,$user_id=0,$user_type=0,$count=0){
		$limit 			= 100;
		$data 			= self::getAuditQuery($request,$user_id,$user_type)->orderBy('audits.id','desc');

		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->count();
		} else {
			$data 	= $data->limit($limit)->get();
			foreach($data as $key=>$value) {
				$data[$key]->id 				= 		$value->id;
				$data[$key]->ip_address 		= $value->ip_address;
				$data[$key]->user_type 			= $value->user_type;
				$data[$key]->event 				= $value->event;
				$data[$key]->requested_by 		= ($value->user_type == "Modules\Admin\Entities\CompanyUser")? $value->requested_by_name : $value->vendorName;
				// $data[$key]->requested_by 		= "Test";
				$data[$key]->auditable_id 		= $value->auditable_id;
				$data[$key]->old_values 		= $value->old_values;
				$data[$key]->new_values 		= $value->new_values;
				$data[$key]->url 				= $value->url;
				$data[$key]->created_at 		= $value->created_at;
			}
			$result  = 	$data;
		}
		return $result;
	}

	/*
	Use 	: Log List on Web
	Date 	: 18/01/2024
	Author 	: Arun
	*/
	public static function getAuditListWeb($request,$user_id,$user_type){
		$data 			= self::getAuditList($request,$user_id,$user_type);
		return DataTables::of($data)
			->addIndexColumn()
			->addColumn('created_at',function($row) {
				$created_at 		= "-";
				if($row->created_at != "0000-00-00 00:00:00" && !empty($row->created_at)){
					$created_at 	= date(LIST_DATE_FORMAT,strtotime($row->created_at));
				} 
				return $created_at;
			})
			->addColumn('user_type',function($row) {
				$user_type 		= "-";
				if($row->user_type=="Modules\Admin\Entities\CompanyUser") {
					$user_type 	= 'Company';
				} else if($row->user_type=="Modules\Company\Entities\VendorMaster") {
					$user_type 	= 'Vendor';
				}
				return $user_type;
			})
			->editColumn('requested_by',function($row) {
				if($row->user_type== 'Vendor' && empty($row->requested_by)) {
					return 'Vendor';
				}
				return $row->requested_by;
			})
			->rawColumns(['created_at','user_type','requested_by'])
			->make(true);
	}
}
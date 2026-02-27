<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\VendorInvoiceDocument;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\StateMaster;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\PoGrnMaster;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\VendorInvoiceItemDetail;
use App\Models\MasterCodes;
use Carbon\Carbon;
use Modules\Company\Entities\CompanyLog;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Company\Entities\AccountingExportSheetDetailMaster;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use App\Facades\LiveServices;
use App\Classes\SendSMS;
use App\Models\SendSMSAction;
use DataTables;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use Mail;
class ReportMaster extends Model implements Auditable
{
	use AuditableTrait;

	/*
	Use 	: Invoice List on Web
	Author 	: Arun
	Date	: 16 Jan 2023
	*/
	public static function invoiceListWeb($request,$user_type=0,$user_id=0) {

		$data 			= VendorPOInvoiceMaster::invoiceList($request,$user_type,$user_id);
		$totalRecord 	= VendorPOInvoiceMaster::invoiceList($request,$user_type,$user_id,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" => $totalRecord,
				"recordsFiltered" => $totalRecord,
			])
			->addIndexColumn()
			->editColumn('invoice_reference_no',function($row) use($user_type) {
				$routeVendorInvDetail	= ($user_type == COMPANY_USER_TYPE) ? route("company.po.invoice.detail",["id"=>encode($row["invoice_id"])]) : route("vendor.po.invoice.detail",["id"=>encode($row["invoice_id"])]);
				$linktext 				= '<a title="View Invoice Details" data-toggle="tooltip" class="text-primary view-details text-sm"  href="'.$routeVendorInvDetail.'" target="_blank" ><b class="text-sm">'.$row->invoice_reference_no.'</b></a>';
				return $linktext;
			})
			->editColumn('vendor_code',function($row) use($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					$linktext 			= '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row->vendor_id)]).'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.'"><b class="text-sm">'.$row->vendor_code.'</b></a>';
				} else {
					$linktext 			= '<span title="View Vendor Details" class="view-details text-sm">'.$row->vendor_code.'</span>';
				}
				return $linktext;
			})
			->editColumn('name',function($row) use ($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					if ($row['is_msme_act'] == 1) {
						$text = $row['vendor_name'].' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
					} else {
						$text = $row['vendor_name'];
					}
				} else {
					$text = $row['vendor_name'];
				}
				return $text;
			})
			->editColumn('ons_code',function($row) use($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					$linktext 			= '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row->vendor_id)]).'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$row->ons_code.'"><b class="text-sm">'.$row->ons_code.'</b></a>';
				} else {
					$linktext 			= '<span title="View Vendor Details" class="view-details text-sm">'.$row->vendor_code.'</span>';
				}
				return $linktext;
			})
			->editColumn('po_number',function($row) use($user_type) {
				$routeVendorPODetail 		= ($user_type == COMPANY_USER_TYPE) ? route('company.users.po.view-po',['id'=>encode($row['po_id'])]) : route('vendor.po.get-by-id',['id'=>encode($row['po_id'])]);
				if(isset($row->po_number) && !empty($row->po_number)){
					$linktext 					= '<a title="View PO Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeVendorPODetail.'" data-service-type="W" data-title="PO No. # '.$row->po_number.'"><b class="text-sm">'.$row->po_number.'</b></a>';
				} else {
					$linktext = '-';
				}
				return $linktext;
			})
			->editColumn('remaining_amt',function($row) use($user_type) {
				return number_format($row['remaining_amt'],2);
			})
			->addColumn('invoice_created_date',function($row) {
				return date(LIST_DATE_FORMAT,strtotime($row['invoice_created_date']));
			})
			->addColumn('payment_date_lable',function($row) {
				if($row['payment_date'] >= Carbon::now()->toDateString() || $row['payment_status'] == 2){
					$payment_date = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip'>".$row['payment_date']."</span>";
				} else {
					$payment_date = "<span class='badge badge-glow bg-danger bg-lighten-2' data-toggle='tooltip'>".$row['payment_date']."</span>";
				}
				return $payment_date;
			})
			->addColumn('payment_status',function($row) {
				$payment_status 	= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>Pending</span>";
				if (isset($row['payment_status']) && ($row['payment_status'] == 1)) {
					$payment_status  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Partial Paid'>Partial Paid</span>";
				} else if(isset($row['payment_status']) && ($row['payment_status'] == 2)) {
					$payment_status  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Paid'>Paid</span>";
				} 
				return $payment_status;
			})
			->addColumn('action', function ($row) use ($user_type,$user_id) {
					// $row->encid = encode($row['id']);
					$action = ['row' => $row,'user_type' => $user_type,'user_id' => $user_id];
					if($user_type == COMPANY_USER_TYPE){
						return view("company::reports.ledger-action", $action)->render();
					} else {
						return view("vendor::reports.ledger-action", $action)->render();
					}
				})
			->rawColumns(['invoice_reference_no','state_country','po_number','vendor_code','name','ons_code', 'payment_date_lable','payment_status','action'])
			->make(true);
	}

	public static function tat_list($request,$user_type=0,$user_id=0,$count=0) {
		$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$companyuserid 	= (isset($request->user->companyuserid) && (!empty($request->user->companyuserid)) ? $request->user->companyuserid : "");
		$group_id 		= (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
		$data 			= VendorPOInvoiceMaster::PaymentTatReport($request,$user_type,$user_id)->orderBy('vendor_po_invoice_master.id','desc');
		$head_user 		= '';		
		$status_name 	= 0;
		$total_amount 	= 0;
		$result 		= [];

		if(isset($count) && $count == 1){
			$data = $data->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;

			if(isset($request->export) && (!empty($request->export))) {
				$length 	= $data->count();
			}

			if($web) {
				$data 	= $data->skip($start)->take($length)->get();
			} else {
				$limit  = (isset($request->export) && (!empty($request->export)) ? $data->count() : $limit);
				$data 	= $data->paginate($limit);
			}
			if(!empty($data)) {
				foreach($data as $key=>$value) {
					$payment_date 		= "";
					$payment_by 		= "";
					$payment_duration 	= "";
					$payment_data 		= InvoicePaymentMapping::select(
						"invoice_payment_mapping.ons_paid_date",
						"invoice_payment_mapping.created_by",
						\DB::raw("CONCAT(ACOM.firstname,' ',ACOM.lastname) as payment_by_name"),
						"invoice_payment_mapping.created_at as payment_date"
					)
					->leftjoin('company_user as ACOM','invoice_payment_mapping.created_by','ACOM.companyuserid')
					->where("invoice_payment_mapping.is_invoice",1)
					->where("invoice_payment_mapping.invoice_id",$value['invoice_id'])
					->where("invoice_payment_mapping.status",1)
					->orderBy("invoice_payment_mapping.id","DESC")
					->first();

					if(!empty($payment_data)){
						$payment_date 	= $payment_data->payment_date;
						$payment_by 	= $payment_data->payment_by_name;
						$payment_duration 	= DIFF_IN_DAYS($value['approve_at'],$payment_date);
					}
					$data[$key]["payment_date"] 	= $payment_date;
					$data[$key]["payment_by_name"] 	= $payment_by;
					$data[$key]["payment_duration"] = $payment_duration;

					$po_to_invoice_days			=	(!empty($value['po_id']))?DIFF_IN_DAYS($value['po_approve_date'],$value['created_at']):'-';
					$invoice_to_approve_days 	=	DIFF_IN_DAYS($value['created_at'],$value['approve_at']);
					$invoice_to_accounting_days =	DIFF_IN_DAYS($value['approve_at'],$value['accounting_at']);
					$invoice_to_payment_days	=	DIFF_IN_DAYS($value['created_at'],$payment_date);
					$accounting_approve_to_payment_days = ($value['accounting_status']==1)?DIFF_IN_DAYS($value['accounting_at'],$payment_date):'-';
					$invoice_create_to_payment_days = DIFF_IN_DAYS($value['invoice_date'],$payment_date);
					$payment_due_date 			= DIFF_IN_DAYS($value['accounting_at'],$payment_date);

					$color = '';
					if(!empty($payment_due_date)) {
						if(date('Y-m-d',strtotime($payment_date)) > $value['invoice_payment_date']) {
							$color = 'red';
						} else {
							$color = 'green';
						}
					}

					$words = ['days','day'];
					$replaceWords = ['',''];
					
					$data[$key]["po_to_invoice_days"]	= ($po_to_invoice_days!='Same Day')?str_replace($words,$replaceWords,$po_to_invoice_days):$po_to_invoice_days;
					$data[$key]["invoice_to_approve_days"]	= (!empty($invoice_to_approve_days))?(($invoice_to_approve_days!='Same Day')?str_replace($words,$replaceWords,$invoice_to_approve_days):$invoice_to_approve_days):'-';
					$data[$key]["invoice_to_accounting_days"]	= (!empty($invoice_to_accounting_days))?(($invoice_to_accounting_days!='Same Day')?str_replace($words,$replaceWords,$invoice_to_accounting_days):$invoice_to_accounting_days):'-';
					$data[$key]["invoice_to_payment_days"]	= (!empty($invoice_to_payment_days))?(($invoice_to_payment_days!='Same Day')?str_replace($words,$replaceWords,$invoice_to_payment_days):$invoice_to_payment_days):'-';
					$data[$key]["accounting_approve_to_payment_days"]  = (!empty($accounting_approve_to_payment_days))?(($accounting_approve_to_payment_days!='Same Day')?str_replace($words,$replaceWords,$accounting_approve_to_payment_days):$accounting_approve_to_payment_days):'-';
					$data[$key]["invoice_create_to_payment_days"]  = (!empty($invoice_create_to_payment_days))?(($invoice_create_to_payment_days!='Same Day')?str_replace($words,$replaceWords,$invoice_create_to_payment_days):$invoice_create_to_payment_days):'-';
					$data[$key]["payment_terms_days_to_payment_days"]  = (!empty($payment_due_date))?(($payment_due_date!='Same Day')?str_replace($words,$replaceWords,$payment_due_date):$payment_due_date):'-';
					$data[$key]["color"]	= 	$color;
				}
			}
		}
		return $data;
	}

	/*
	Use 	: TAT Report on Web
	Date	: 29/03/23
	Author 	: Hardik
	*/
	public static function invoiceTatListWeb($request,$user_type=0,$user_id=0) {

		$data 			= self::tat_list($request,$user_type,$user_id);
		$totalRecord 	= self::tat_list($request,$user_type,$user_id,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord,
			])
			->addIndexColumn()
			->editColumn('invoice_reference_no',function($row) use($user_type) {
				$routeVendorInvDetail	= ($user_type == COMPANY_USER_TYPE) ? route("company.po.invoice.detail",["id"=>encode($row["invoice_id"])]) : route("vendor.po.invoice.detail",["id"=>encode($row["invoice_id"])]);
				$linktext 				= '<a title="View Invoice Details" data-toggle="tooltip" class="text-primary view-details text-sm"  href="'.$routeVendorInvDetail.'" target="_blank" ><b class="text-sm">'.$row['invoice_reference_no'].'</b></a>';
				return $linktext;
			})
			
			->editColumn('vendor_code',function($row) use ($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
						$text = $row['vendor_code'];
				} else {
					$text = $row['vendor_code'];
				}
				return $text;
			})
			->editColumn('vendor_name',function($row) use ($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					if ($row['is_msme_act'] == 1) {
						$text = $row['vendor_name'].' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
					} else {
						$text = $row['vendor_name'];
					}
				} else {
					$text = $row['vendor_name'];
				}
				return $text;
			})
			->addColumn('payment_date_lable',function($row) {
				if($row['payment_date'] >= Carbon::now()->toDateString() || $row['payment_status'] == 2){
					$payment_date = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip'>".$row['payment_date']."</span>";
				} else {
					$payment_date = "<span class='badge badge-glow bg-danger bg-lighten-2' data-toggle='tooltip'>".$row['payment_date']."</span>";
				}
				return $payment_date;
			})
			->addColumn('payment_status',function($row) {
				$payment_status 	= "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>Pending</span>";
				if (isset($row['payment_status']) && ($row['payment_status'] == 1)) {
					$payment_status  	= "<span class='badge badge-glow bg-warning' data-toggle='tooltip' title='Partial Paid'>Partial Paid</span>";
				} else if(isset($row['payment_status']) && ($row['payment_status'] == 2)) {
					$payment_status  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Paid'>Paid</span>";
				} 
				return $payment_status;
			})
			->addColumn('po_to_invoice_days',function($row) {
				$po_to_invoice_days  	= '-';
				if (isset($row['po_to_invoice_days']) && ($row['po_to_invoice_days'] != '-')) {
					if($row['po_to_invoice_days'] == 'Same Day') {
						$po_to_invoice_days  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='PO Approve Vs Invoice Created'>".$row['po_to_invoice_days']."</span>";
					} else {
						return $row['po_to_invoice_days'];
					}
				}
				return $po_to_invoice_days;
			})
			->addColumn('invoice_to_approve_days',function($row) {
				$invoice_to_approve_days  	= '-';
				if (isset($row['invoice_to_approve_days']) && ($row['invoice_to_approve_days'] != '-')) {
					if($row['invoice_to_approve_days'] == 'Same Day') {
						$invoice_to_approve_days  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Invoice Created Vs Approval Date'>".$row['invoice_to_approve_days']."</span>";
					} else {
						return $row['invoice_to_approve_days'];
					}
				}
				return $invoice_to_approve_days;
			})
			->addColumn('invoice_to_accounting_days',function($row) {
				$invoice_to_accounting_days  	= '-';
				if (isset($row['invoice_to_accounting_days']) && ($row['invoice_to_accounting_days'] != '-')) {
					if($row['invoice_to_accounting_days'] == 'Same Day') {
						$invoice_to_accounting_days  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Invoice Approval Vs Accounting Date'>".$row['invoice_to_accounting_days']."</span>";
					} else {
						return $row['invoice_to_accounting_days'];
					}
				}
				return $invoice_to_accounting_days;
			})
			->addColumn('invoice_to_payment_days',function($row) {
				$invoice_to_payment_days  	= '-';
				if (isset($row['invoice_to_payment_days']) && ($row['invoice_to_payment_days'] != '-')) {
					if($row['invoice_to_payment_days'] == 'Same Day') {
						$invoice_to_payment_days  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Invoice Created Vs Payment'>".$row['invoice_to_payment_days']."</span>";
					} else {
						return $row['invoice_to_payment_days'];
					}
				}
				return $invoice_to_payment_days;
			})
			->addColumn('accounting_approve_to_payment_days',function($row) {
				$accounting_approve_to_payment_days  	= '-';
				if (isset($row['accounting_approve_to_payment_days']) && ($row['accounting_approve_to_payment_days'] != '-')) {
					if($row['accounting_approve_to_payment_days'] == 'Same Day') {
						$accounting_approve_to_payment_days  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Account Approval Date Vs Payment'>".$row['accounting_approve_to_payment_days']."</span>";
					} else {
						return $row['accounting_approve_to_payment_days'];
					}
				}
				return $accounting_approve_to_payment_days;
			})
			->addColumn('invoice_create_to_payment_days',function($row) {
				$invoice_create_to_payment_days  	= '-';
				if (isset($row['invoice_create_to_payment_days']) && ($row['invoice_create_to_payment_days'] != '-')) {
					if($row['invoice_create_to_payment_days'] == 'Same Day') {
						$invoice_create_to_payment_days  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Invoice Date Vs Payment'>".$row['invoice_create_to_payment_days']."</span>";
					} else {
						return $row['invoice_create_to_payment_days'];
					}
				}
				return $invoice_create_to_payment_days;
			})
			->addColumn('payment_terms_days_to_payment_days',function($row) {
				$payment_due_date  	= '-';
				if (isset($row['payment_terms_days_to_payment_days']) && ($row['payment_terms_days_to_payment_days'] != '-')) {
					if($row['payment_terms_days_to_payment_days'] == 'Same Day') {
						$payment_due_date  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Payment On Same Day'>".$row['payment_terms_days_to_payment_days']."</span>";
					} else {
						if(isset($row['color']) && $row['color']=='red') {
							$payment_due_date  	= "<span class='badge badge-glow bg-danger' data-toggle='tooltip' title='Late Payment'>".$row['payment_terms_days_to_payment_days']."</span>";
						}
						if(isset($row['color']) && $row['color']=='green') {
							$payment_due_date  	= "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Early Payment'>".$row['payment_terms_days_to_payment_days']."</span>";
						}
					}
				}
				return $payment_due_date;
			})
			->rawColumns(['invoice_reference_no','vendor_code','vendor_name','payment_date_lable','payment_status','po_to_invoice_days','invoice_to_approve_days','invoice_to_accounting_days','invoice_to_payment_days','accounting_approve_to_payment_days','invoice_create_to_payment_days','payment_terms_days_to_payment_days'])
			->make(true);
	}


	/*
	Use 	: Expense Report on Web
	Date	: 15/05/23
	Author 	: Hardik
	*/
	public static function expenseReportListWeb($request,$user_type=0,$user_id=0) {

		$data 			= VendorPOInvoiceMaster::ExpenseReport($request,$user_type,$user_id);
		
		return DataTables::of($data)
			->addIndexColumn()
			->editColumn('invoice_reference_no',function($row) use($user_type) {
				$routeVendorInvDetail	= ($user_type == COMPANY_USER_TYPE) ? route("company.po.invoice.detail",["id"=>encode($row["invoice_id"])]) : route("vendor.po.invoice.detail",["id"=>encode($row["invoice_id"])]);
				$linktext 				= '<a title="View Invoice Details" data-toggle="tooltip" class="text-primary view-details text-sm"  href="'.$routeVendorInvDetail.'" target="_blank" ><b class="text-sm">'.$row['invoice_reference_no'].'</b></a>';
				return $linktext;
			})
			->editColumn('vendor_code',function($row) use($user_type) {
				$linktext 			= '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row['vendor_id'])]).'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$row['vendor_code'].'"><b class="text-sm">'.$row['vendor_code'].'</b></a>';
				return $linktext;
			})
			->editColumn('vendor_name',function($row) use ($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					if ($row['is_msme_act'] == 1) {
						$text = $row['vendor_name'].' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
					} else {
						$text = $row['vendor_name'];
					}
				} else {
					$text = $row['vendor_name'];
				}
				return $text;
			})
			->rawColumns(['invoice_reference_no','vendor_code','vendor_name'])
			->make(true);
	}

	/*
	Use 	: Vendor Po Ledger on Web
	Date	: 15/05/23
	Author 	: Arun Baghel
	*/
	public static function poLedgerReportWeb($request,$user_type=0,$user_id=0) {

		$data 				= VendorPO::poLedgerReport($request,$user_type,$user_id);
		$totalRecord     	= VendorPO::poLedgerReport($request,$user_type,$user_id,1);
		$start           	= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
            ->with([
                "recordsTotal"      => $totalRecord,
                "recordsFiltered"   => $totalRecord
            ])
			->addIndexColumn()
			->editColumn('vendor_code',function($row) use($user_type) {
				$linktext 			= '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row['vendor_id'])]).'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$row['vendor_code'].'"><b class="text-sm">'.$row['vendor_code'].'</b></a>';
				return $linktext;
			})
			->editColumn('vendor_name',function($row) use ($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					if ($row['is_msme_act'] == 1) {
						$text = $row['vendor_name'].' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
					} else {
						$text = $row['vendor_name'];
					}
				} else {
					$text = $row['vendor_name'];
				}
				return $text;
			})
			->editColumn('no_of_po',function($row) use($user_type) {
				$linktext 	= '<a title="Vendor Po List" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewReport(this,'.$row['gross_amount'].');" data-url="'.route('company.vendor.po-report',['id'=>encode($row['vendor_id'])]).'" data-service-type="W" data-title="PO List ('.$row['vendor_name'].')"><span class="badge badge-center bg-warning bg-glow">'.$row["no_of_po"].'</span></a>';
				return $linktext;
			})
			->rawColumns(['vendor_code','vendor_name','no_of_po'])
			->make(true);
	}

	/*
	Use 	: Vendor Invoice Report
	Date	: 25/09/23
	Author 	: Arun Baghel
	*/
	public static function vendorInvoiceReportWeb($request,$user_type=0,$user_id=0) {

		$data 			= VendorPOInvoiceMaster::vendorInvoiceReport($request,$user_type,$user_id);
		$totalRecord 	= VendorPOInvoiceMaster::vendorInvoiceReport($request,$user_type,$user_id,1);
		$start           	= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
            ->with([
                "recordsTotal"      => $totalRecord,
                "recordsFiltered"   => $totalRecord
            ])
			->addIndexColumn()
			->editColumn('vendor_code',function($row) use($user_type) {
				$linktext 			= '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row['vendor_id'])]).'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$row['vendor_code'].'"><b class="text-sm">'.$row['vendor_code'].'</b></a>';
				return $linktext;
			})
			->editColumn('vendor_name',function($row) use ($user_type) {
				if($user_type == COMPANY_USER_TYPE) {
					if ($row['is_msme_act'] == 1) {
						$text = $row['vendor_name'].' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
					} else {
						$text = $row['vendor_name'];
					}
				} else {
					$text = $row['vendor_name'];
				}
				return $text;
			})
			->editColumn('no_of_invoice',function($row) use($user_type) {
				$linktext 	= '<a title="Vendor Invoice List" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewReport(this,'.$row['gross_amount'].');" data-url="'.route('company.vendor.invoice-report',['id'=>encode($row['vendor_id'])]).'" data-service-type="W" data-title="Invoice List ('.$row['vendor_name'].')"><span class="badge badge-center bg-warning bg-glow">'.$row["no_of_invoice"].'</span></a>';
				return $linktext;
			})
			->rawColumns(['vendor_code','vendor_name','no_of_invoice'])
			->make(true);
	}
}
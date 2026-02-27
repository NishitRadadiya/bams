<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Validator;
use Modules\Company\Entities\CompanyParameter;
use Modules\Admin\Entities\CountryMaster;
use Modules\Admin\Entities\StateMaster;
use Modules\Admin\Entities\CityMaster;
use DB;
use Mail;

class CommonController extends Controller
{
	/*
	Use 	: Group of form
	Date 	: 19 Oct 2021
	Author 	: Hasmukhi
	*/
	public function parameterList(Request $request){
		$data 		= [];
		$accountList= [];
		$costList 	= [];
		$msg 		= trans('message.RECORD_FOUND');
		try {
			$accountList 			= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
			$msmeTypeList			= CompanyParameter::getParameterList(MSME_TYPE_PARAMETER,'para_id');
			$costTypeList			= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
			$paymentTermsTypeList	= CompanyParameter::getParameterList(PAYMENT_TERMS_PARAMETER,'para_sort_order');
			$advanceType 			= CompanyParameter::getParameterList(ADVANCE_TYPE_PARAMETER,'para_id');
			$contactTypeList		= CompanyParameter::getParameterList(CONTACT_TYPE_PARAMETER,'para_sort_order');
			if(!empty($costTypeList)) {
				foreach($costTypeList as $key=>$value) {
					if($value['para_id'] != ALL_PARAMETER) {
						$costList[$key]['para_id'] 		= $value['para_id'];
						$costList[$key]['para_value'] 	= $value['para_value'];
					}
				}
			}
			$data 		 			= array(	"accountList" 			=> $accountList,
												"msmeTypeList" 			=> $msmeTypeList,
												"costTypeList"			=> $costList,
												"paymentTermsTypeList" 	=> $paymentTermsTypeList,
												"advanceType" 			=> $advanceType,
												"contactTypeList" 		=> $contactTypeList,
											);
			if(empty($data)){
				$msg = trans('message.RECORD_NOT_FOUND');
			}
			return sendResponse($data,$msg);
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}	

	/*
	Use 	: Group of Status
	Date 	: 17 June 2022
	Author 	: Arun
	*/
	public function statusList(Request $request){
		$data 					= [];
		$statusList				= [];
		$poStatusList			= [];
		$venStatusList			= [];
		$DateStatusList			= [];
		$RefStatusList			= [];
		$RecordStatusList		= [];
		$msg 					= trans('message.STATUS_FOUND');
		$common_status			= COMMON_STATUS_ARRAY;
		$poStatusList			= PO_STATUS_ARRAY_MODIFIED;
		$vendor_status 			= APPROVAL_STATUS_ARRAY;
		$invoiceStatusList		= INVOICE_STATUS_ARRAY_MODIFIED;
		$date_filter_status 	= DATE_FILTER_ARRAY;
		$ref_filter_status 		= REFERENCE_STATUS_ARRAY;
		$record_status_list 	= RECORD_STATUS_ARRAY;
		$msmeIcon 				= asset(MSME_ICON);
		$costTypeList			= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_sort_order');
		$businessSegments		= CompanyParameter::getParameterList(BUSINESS_SEGMENT,'para_id');
		$currency				= CompanyParameter::select('para_id', 'para_value','para_tech_desc')->where('para_parent_id', CURRENCY_PARAMETER)->where('status', 'A')->orderBy('para_sort_order', 'Asc')->get()->toArray();
		$msg 					= trans('message.STATUS_NOT_FOUND');
		if(!empty($common_status)){
			foreach ($common_status as $key => $value) {
				if($key == "") {
					$statusList[] = array('para_id' => -1, 'para_value' => "ALL");	
				} else {
					$statusList[] = array('para_id' => $key, 'para_value' => $value);
				}
			}
		}
		if(!empty($po_status)){
			foreach ($po_status as $key => $value) {
				if($key == "") {
					$poStatusList[] = array('para_id' => -1, 'para_value' => "ALL");	
				} else {
					$poStatusList[] = array('para_id' => $key, 'para_value' => $value);
				}
			}
		}
		if(!empty($vendor_status)){
			foreach ($vendor_status as $key => $value) {
				if($key == "") {
					$venStatusList[] = array('para_id' => -1, 'para_value' => "ALL");	
				} else {
					$venStatusList[] = array('para_id' => $key, 'para_value' => $value);
				}
			}
		}
		if(!empty($date_filter_status)){
			foreach ($date_filter_status as $key => $value) {
				if($key != "") {
					$DateStatusList[] = array('para_id' => $key, 'para_value' => $value);
				}
			}
		} 
		if(!empty($ref_filter_status)){
			foreach ($ref_filter_status as $key => $value) {
				if($key == "") {
					$RefStatusList[] = array('para_id' => -1, 'para_value' => "ALL");
				} else {
					$RefStatusList[] = array('para_id' => $key, 'para_value' => $value);
				}
			}
		}
		if(!empty($record_status_list)){
			foreach ($record_status_list as $key => $value) {
				if($key == "") {
					$RecordStatusList[] = array('para_id' => -1, 'para_value' => "ALL");
				} else {
					$RecordStatusList[] = array('para_id' => $key, 'para_value' => $value);
				}
			}
		}
		$data['invoiceStatusList'] 	= $invoiceStatusList;
		$data['commonStatus'] 		= $statusList;
		$data['poStatus'] 			= $poStatusList;
		$data['vendorStatus'] 		= $venStatusList;
		$data['dateStatus'] 		= $DateStatusList;
		$data['refStatus'] 			= $RefStatusList;
		$data['costTypeList'] 		= $costTypeList;
		$data['businessSegmentList'] = $businessSegments;
		$data['currencyList'] 		= $currency;
		$data['recordStatusList'] 	= $RecordStatusList;
		$data['msmeIcon'] 			= $msmeIcon;
		$data['is_invoce_ocr_enabled'] 	= false;
		return sendResponse($data,$msg);
	}

	/*
	Use 	: List of country
	Date 	: 21 July 2022
	Author 	: Arun
	*/
	public function countryList(Request $request){

		$countryList = CountryMaster::getcountryList($request);
		return sendResponse($countryList,'Country List');
	}

	/*
	Use 	: List of State
	Date 	: 21 July 2022
	Author 	: Arun
	*/
	public function stateList(Request $request){

		$stateList = StateMaster::getstateList($request);
		return sendResponse($stateList,'State List');
	}
	/*
	Use 	: List of City
	Date 	: 29 June 2023
	Author 	: Hardik
	*/
	public function cityList(Request $request){
		$state_id = $request->state_id;
		$cityList = CityMaster::gecityBystate($state_id);
		return sendResponse($cityList,'City List');
	}
	/*
	Use 	: List of UOM
	Date 	: 28 July 2022
	Author 	: Arun
	*/
	public function uomList(Request $request){
		$UOMList = CompanyParameter::getParameterList(UOM_PARAMETER,'para_id');
		return sendResponse($UOMList,'UOM List');
	}

	/*
	Use 	: List of ONS Category
	Date 	: 15 Nov 2022
	Author 	: Arun
	*/
	public function onsCategoryList(Request $request){
		$ONSList = CompanyParameter::getParameterList(ONS_CATEGORY,'para_id');
		return sendResponse($ONSList,'ONS Category List');
	}

	/*
	Use 	: List of Expense Type
	Date 	: 15 Nov 2022
	Author 	: Arun
	*/
	public function expenseTypeList(Request $request){
		$ExpenseList = CompanyParameter::getParameterList(EXPENSE_TYPE_CATEGORY,'para_id');
		return sendResponse($ExpenseList,'Expense Type List');
	}

	/*
	Use 	: List of Vendor Reject Reasons
	Date 	: 1 Jan 2023
	Author 	: Arun
	*/
	public function vendorRejectReasonList(Request $request){
		$vendorRejectReasons = CompanyParameter::getParameterList(VENDOR_REJECTION_REASON,'para_id');
		return sendResponse($vendorRejectReasons,'Vendor Reject Reasons');
	}

	/*
	Use 	: List of Business Segment
	Date 	: 18/05/23
	Author 	: Hardik
	*/
	public function businessSegmentList(Request $request){
		$businessSegments = CompanyParameter::getParameterList(BUSINESS_SEGMENT,'para_id');
		return sendResponse($businessSegments,'Business Segment List');
	}
}

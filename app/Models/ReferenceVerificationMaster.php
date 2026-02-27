<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Facades\LiveServices;

class ReferenceVerificationMaster extends Model
{
	protected $table    					= "reference_verification_master";
	protected $guarded 	    				= ['id'];

	/*
	Use 	: Generate Referebce No.
	Date 	: 12 April 2022
	Author 	: Hasmukhi
	*/
	public static function generateReferenceNo($request,$user_id=0,$user_type=COMPANY_USER_TYPE){
		$vendor_name 	= (isset($request->vendor_name) && (!empty($request->vendor_name)) ? $request->vendor_name : "");
		$mobile 		= (isset($request->mobile) && (!empty($request->mobile)) ? $request->mobile : "");
		$company_id 	= (isset($request->company_id) && (!empty($request->company_id)) ? $request->company_id : "");
		$email 			= (isset($request->email) && (!empty($request->email)) ? $request->email : "");
		$payment_terms 	= (isset($request->payment_terms) && (!empty($request->payment_terms)) ? $request->payment_terms : 0);
		$reference_no	= GenerateRandormNumber(1000000000,9999999999);
		$ReferenceVerification 					= new self;
		$ReferenceVerification->vendor_name 	= $vendor_name;
		$ReferenceVerification->mobile 			= $mobile;
		$ReferenceVerification->email 			= $email;
		$ReferenceVerification->payment_terms 	= $payment_terms;
		$ReferenceVerification->reference_no 	= $reference_no;
		$ReferenceVerification->company_id		= $company_id;
		$ReferenceVerification->created_by 		= $user_id;
		$ReferenceVerification->updated_by 		= $user_id;
		$ReferenceVerification->save();
		return $ReferenceVerification->id;
	}

	/*
	Use 	: Generate Referebce No.
	Date 	: 12 April 2022
	Author 	: Hasmukhi
	*/
	public static function getReferenceNo($request,$id=0){
		$data = self::where('id',$id)->first();
		return $data;
	}

	/*
	Use     : Get Data of refrence no
	Date    : 13 April 2022
	Author  : Hasmukhi
	*/
	public static function getReferenceNoList($request,$user_id=0,$user_type=COMPANY_USER_TYPE){
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$web			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$reference_id 	= (isset($request->reference_id) && (!empty($request->reference_id)) ? $request->reference_id : 0);
		$keyword 		= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");
		$company_id 	= (isset($request->company_id) && (!empty($request->company_id)) ? $request->company_id : 0);
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$status 		= (isset($request->status) ? $request->status : "-1");
		$data 			= self::select(
						'reference_verification_master.*',
						'VM.vendor_code',
						'PRA.para_value as payment_terms_name'
						)
						->leftjoin("company_parameter as PRA","reference_verification_master.payment_terms","PRA.para_id")
						->leftjoin("vendor_master as VM","VM.id","reference_verification_master.vendor_id");

		if(!empty($reference_id)){
			$data->where('reference_verification_master.id',$reference_id);
		}

		if(isset($status)){
			if($status == 1){
				$data->where('reference_verification_master.is_used',$status);   
			} else if($status == 0){
				 $data->where('reference_verification_master.is_used',0);
			} else {

			}
		}
		
		if (!empty($keyword)) {
			$data->where(function($query) use ($keyword) {
				$query->where(DB::raw("reference_verification_master.reference_no"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("reference_verification_master.mobile"),"like","%".trim($keyword)."%");
				$query->orWhere(DB::raw("reference_verification_master.vendor_name"),"like","%".trim($keyword)."%");
			});
		}
		if($user_type == COMPANY_USER_TYPE) {
			if(!empty($user_id)) {
				$data->where(function($query) use ($company_id) {
					$query->orwhere(DB::raw("reference_verification_master.company_id"), '=', $company_id);
				});
				//$data->where('reference_verification_master.created_by',$user_id);
			}
		}
		if (!empty($start_date) && !empty($end_date)) {
			$data->whereBetween('reference_verification_master.created_at', [$start_date . ' ' . "00:00:00", $end_date . ' ' . "23:59:59"]);
		} elseif (!empty($start_date)) {
			$data->whereBetween('reference_verification_master.created_at', [$start_date . ' ' . "00:00:00", $start_date . ' ' . "23:59:59"]);
		} elseif (!empty($end_date)) {
			$data->whereBetween('reference_verification_master.created_at', [$end_date . ' ' . "00:00:00", $end_date . ' ' . "23:59:59"]);
		}
		
		if($web == 1){
			$data 	= $data->orderBy('reference_verification_master.id','desc')->get();
		} else {
			$data 	= $data->orderBy('reference_verification_master.id','desc')->paginate($limit);
			foreach($data as $key=>$value){
				$reference_no = (isset($value->reference_no) && (!empty($value->reference_no)) ? $value->reference_no : 0);
				$data[$key]['sharing_msg'] = trans('mobile::message.REFERENCE_NO_SHARING_MSG',['REFERENCE_NO' => $reference_no]); 
			}
		}
		return $data;
	}

	/*
	Use		: Get Data of refrence no By Id
	Date	: 13 April 2022
	Author	: Hasmukhi
	*/
	public static function getReferenceNoById($request){
		$reference_id 	= (isset($request->reference_id) && (!empty($request->reference_id)) ? $request->reference_id : 0);
		$reference_no 	= (isset($request->reference_no) && (!empty($request->reference_no)) ? $request->reference_no : 0);
		$data 			= self::select('reference_verification_master.*','VM.vendor_code','VM.username','VM.step_no')
									->leftjoin("vendor_master as VM","VM.id","reference_verification_master.vendor_id");

		if(!empty($reference_id)){
			$data->where('reference_verification_master.id',$reference_id);
		}

		if(!empty($reference_no)){
			$data->where('reference_verification_master.reference_no',$reference_no);
		}

		$data 			= $data->first();
		return $data;
	}
}
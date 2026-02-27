<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Company\Entities\VendorMaster;

class HsnCodeMaster extends Model
{
    protected 	$table 		=	'hsn_code_master';
	protected 	$guarded 	=	['id'];
	protected 	$primaryKey =	'id'; // or null
	public 		$timestamps = 	true;

	/*
	Use 	: Get HSN Code List
	Author 	: Arun
	Date 	: 17 June 2022
	*/
	public static function getHsnCodeList($request){

		$keyword 	= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");
		$limit 		= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : "");

		$data = self::where('status',1);
		if (isset($keyword) && !empty($keyword)) {

			$data->where("hsn_code","LIKE","%".trim($keyword)."%");
		}
		if (isset($limit) && !empty($limit)) {
			
			$result = $data->paginate($limit);
		} else {
			$result = $data->limit(HSN_CODE_LIMIT)->get();
		}
		
		return $result;

	}

	/*
	Use 	: Autocomplate Item HSN Code
	Date 	: 23 June 2022
	Author 	: Arun
	*/
	public static function autoComplateItemHSN($request){
		$result = [];
		$terms 	= (isset($request->terms) && (!empty($request->terms)) ) ?  $request->terms : "";
		$data 	= self::select('*')->where('status',1);
		if(!empty($terms)) {
			$data->where(function($query) use ($terms) {
				$query->where("hsn_code","like","%{$terms}%");
			});
			$result = $data->get();
		}
		return $result;
	}

	/*
	Use 	: Get HSN Code Detail
	Date 	: 23 June 2022
	Author 	: Arun
	*/
	public static function get_HSNCode($request){
		$result = [];
		$hsncode_id 	= (isset($request->hsncode_id) && (!empty($request->hsncode_id)) ) ?  $request->hsncode_id : "";
		$vendor_id 	= (isset($request->vendor_id) && (!empty($request->vendor_id)) ) ?  $request->vendor_id : "";
		
		if(!empty($hsncode_id) && $hsncode_id > 0){
			$result 	= self::find($hsncode_id);
			if(!empty($vendor_id) && $vendor_id > 0){
				$gst_registered= VendorMaster::where('id',$vendor_id)->value('gst_registerd');
				if($gst_registered != 1){
					$result->cgst = 0;
					$result->sgst = 0;
					$result->gst_registered = 0;
				} else {
					$result->gst_registered = 1;
				}
			}
		}
		
		return $result;
	}
}

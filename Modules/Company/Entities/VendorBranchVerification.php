<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Facades\LiveServices;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\Entities\StateMaster;
use App\Models\MediaMaster;
use Modules\Admin\Entities\CityMaster;
use Modules\Admin\Entities\CountryMaster;

class VendorBranchVerification extends Model
{
	protected $table 		= 'vendor_branch_verification';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;

	/*
	use 	: store vendor branch
	Author 	: Hasmukhi
	date	: 23 feb 2021
	*/
	public static function StoreBranch($request,$vendor_id=0)
	{
		$company_id			= (isset($request->company_id) && !empty($request->company_id)) ? $request->company_id: 0;
		$branch_id			= (isset($request->branch_id) && !empty($request->branch_id)) ? $request->branch_id: 0;
		$is_head_qtr		= self::where('vendor_id',$vendor_id)->where('company_id',$company_id)->count();
		$request_head_qtr	= (isset($request->is_head_qtr) && (!empty($request->is_head_qtr))) ? $request->is_head_qtr : 0;
		$ho_name			= (isset($request->ho_name) && !empty($request->ho_name)) ? $request->ho_name : "Other Branch";
		$address			= (isset($request->address) && !empty($request->address)) ? $request->address : "";
		$nearest_landmark	= (isset($request->nearest_landmark) && !empty($request->nearest_landmark)) ? $request->nearest_landmark : "";
		$city				= (isset($request->city) && !empty($request->city)) ? $request->city : "";
		$state				= (isset($request->state) && !empty($request->state)) ? $request->state : "";
		$country			= (isset($request->country) && !empty($request->country)) ? $request->country : "";
		$zipcode			= (isset($request->zipcode) && !empty($request->zipcode)) ? $request->zipcode : "";
		$phone_office		= (isset($request->phone_office) && !empty($request->phone_office)) ? $request->phone_office : "";
		$mobile				= (isset($request->mobile) && !empty($request->mobile)) ? $request->mobile : "";
		$fax				= (isset($request->fax) && !empty($request->fax)) ? $request->fax : "";
		$gst_no				= (isset($request->gst_no) && !empty($request->gst_no)) ? $request->gst_no : "";
		$lat				= (isset($request->lat) && !empty($request->lat)) ? $request->lat : "";
		$lon				= (isset($request->lon) && !empty($request->lon)) ? $request->lon : "";
		$cin_no				= (isset($request->cin_no) && !empty($request->cin_no)) ? $request->cin_no : "";
		$is_active			= (isset($request->is_active) && !empty($request->is_active)) ? $request->is_active : true;
		$type				= (isset($request->type) && !empty($request->type)) ? $request->type : false;
		$user_type 			= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$gst_registerd 		= (isset($request->gst_registered) && (!empty($request->gst_registered)) ? $request->gst_registered : 0);
		$user_id_data 		= UserIdByUserType($user_type);
		$user_name_data		= UserNameByUserType($user_type);
		$branch_gst_no 		= 0;
		if(empty($user_id_data)){
			$user_id_data 	= $vendor_id;
		}
		if(empty($user_name_data)){
			$user_name_data = VendorMaster::where('id',$vendor_id)->value('name');
		}
		$country 			= (isset($request->country) && !empty($request->country) ? $request->country : '');
		$state   			= (isset($request->state) && !empty($request->state)	? $request->state   : '');
		$city    			= (isset($request->city) && !empty($request->city)	? $request->city    : '');

		if (!empty($country)) {
			$country_id 	= CountryMaster::SaveCountry($country);
		}
		if (!empty($state)) {
			$state_id 		= StateMaster::AddStateData($state);
		}
		if (!empty($city) && !empty($state_id)) {
			$city_id 		= CityMaster::AddLocationData($city, $state_id);
		}
		$branch_data_id 	= 0;

		$branch 					= new self;
		$branch->is_head_qtr 		= ($is_head_qtr > 0) ? 0 : 1;
		$branch->ho_name			= ($is_head_qtr > 0) ? $ho_name : "Head Office";
		$branch->company_id 		= $company_id;
		$branch->vendor_id 			= $vendor_id;
		$branch->address 			= $address;
		$branch->nearest_landmark 	= $nearest_landmark;
		$branch->city 				= $city_id;
		$branch->city_name			= $city;
		$branch->state 				= $state_id;
		$branch->state_name			= $state;
		$branch->country 			= $country_id;
		$branch->country_name		= $country;
		$branch->zipcode 			= $zipcode;			
		$branch->lat 				= $lat;
		$branch->lon 				= $lon;
		$branch->phone_office 		= $phone_office;
		$branch->mobile 			= $mobile;
		$branch->fax 				= $fax;
		$branch->gst_registered 	= $gst_registerd;
		$branch->gst_no 			= $gst_no;
		$branch->cin_no 			= $cin_no;
		$branch->is_active 			= $is_active;
		if($branch_gst_no != $gst_no){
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
			$storage_path 	= 'vendor/' . $vendor_id;
					
			if($request->hasFile('gst_docs')) {
				$flag 				= true;
				$company_id			= VendorMaster::where('id', $vendor_id)->value('company_id');
				$image				= $request->file('gst_docs');
				$mediaObj			= new MediaMaster();
				$media_array_data 	= array('filename' => $request->file('gst_docs'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
				$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
				self::where('id',$branch_data_id)->update(['gst_docs'=>$media_business_img->id]);
			}
		}
		return $branch_data_id;
	}
}

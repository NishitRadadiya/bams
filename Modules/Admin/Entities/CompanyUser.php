<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Modules\Company\Entities\CompanyUserBranchMap;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Models\MediaMaster;
use App\Models\Designation;
use App\Models\DepartmentReporting;
use App\Models\DesignationReporting;
use App\Models\PushNotification;
use Modules\Company\Entities\CompanyTransaction;
use Modules\Company\Entities\CompanyLog;
use Modules\Company\Entities\BamsLoginDetails;
use Modules\Company\Entities\UserActivityMatrixMaster;
use App\Facades\LiveServices;
use DataTables;
use DB;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class CompanyUser extends Authenticatable implements JWTSubject, Auditable
{

	use Notifiable, SoftDeletes;
	use AuditableTrait;
	protected $table 		= 'company_user';
	protected $primaryKey 	= 'companyuserid';
	protected $guarded 		= ['companyuserid'];
	protected $dates 		= ['deleted_at'];
	protected $timestemp 	= true;
	protected $hidden 		= ['password'];

	public function setPasswordAttribute($password)
	{
		$this->attributes['password'] = Hash::make($password);
	}

	public function categories()
	{
		return $this->hasMany(CompanyUser::class,'reporting_to');
	}

	public function childrenCategories()
	{
		return $this->hasMany(CompanyUser::class,"reporting_to","companyuserid")->with('categories');
	}

	public function parent()
	{
		return $this->belongsTo(CompanyUser::class,'reporting_to');
	}

	public function children()
	{
		return $this->hasMany(CompanyUser::class,'reporting_to');
	}

	public function allChildren()
	{
		return $this->children()->with('allChildren');
	}

	public function getJWTIdentifier()
	{
		return $this->getKey();
	}

	public function getJWTCustomClaims()
	{
		return [];
	}

	public static function UsersListByCompanyId($company_id)
	{
		if (isset($company_id) && !empty($company_id)) {
			return self::where(["company_id" => $company_id])->get();
		}
		return false;
	}

	public static function UserList($request,$company_id=0){

		if(isset($request->companyuser) && !empty($request->companyuser)){
			$user =self::select('companyuserid',DB::raw("(CONCAT(firstname,' ',lastname)) AS name"))
					->where(["company_id" => 1]);
		} else {
			$user =self::where(["company_id" => $company_id]);
		}
		if(isset($request->username) && !empty($request->username)){
			$user->where('username','LIKE','%'.$request->username.'%');
		}
		if(isset($request->name) && !empty($request->name)){
			$user->where('firstname','LIKE','%'.$request->name.'%');
			$user->orWhere('lastname','LIKE','%'.$request->name.'%');
		}
		if(isset($request->hrms_code) && !empty($request->hrms_code)){
			$user->where('orange_hrms_code','LIKE','%'.$request->hrms_code.'%');
		}
		if(isset($request->mobile) && !empty($request->mobile)){
			$user->where('mobile','LIKE','%'.$request->mobile.'%');
		}
		return $user->get();
	}

	/*
	use 	: Store Admin User
	Author 	: KANAIYALAL CHENVA
	date	: 20-01-2022
	*/
	public static function StoreAdminUser($request, $id = null)
	{
		try {

			$user = new self;
			if (isset($id) && !empty($id)) {
				$user = self::where(['companyuserid' => $id])->first();
				if(isset(Auth::user()->companyuserid) && $id > 0){
					$user->updated_by   = (isset(Auth::user()->companyuserid)) ? Auth::user()->companyuserid : $user->updated_by;
				}
			} else {
				if(isset(Auth::user()->companyuserid) && $id == 0){
					$user->created_by   = (isset(Auth::user()->companyuserid)) ? Auth::user()->companyuserid : 0;
				}
			}
			if (!empty($user)) {
				$user->company_id            = (isset($request['company_id'])   && !empty($request['company_id']))     ?  $request['company_id']            : "";
				$user->username              = (isset($request['username'])     && !empty($request['username']))     ?  $request['username']                : "";
				if (isset($request['password']) && !empty($request['password'])) {
					$user->password          =  Hash::make($request['password']);
				}
				$user->email                 = (isset($request['admin_email'])   && !empty($request['admin_email'])) ?  $request['admin_email']             : "";
				$user->firstname             = (isset($request['firstname'])     && !empty($request['firstname']))     ?  $request['firstname']             : "";
				$user->lastname              = (isset($request['lastname'])      && !empty($request['lastname']))     ?  $request['lastname']               : "";
				$user->mobile                = (isset($request['mobile'])        && !empty($request['mobile']))         ?  $request['mobile']               : "";
				$user->is_active             = (isset($request['is_active'])     && !empty($request['is_active']))     ?  $request['is_active']             : true;
				$user->user_type             = (isset($request['user_type'])     && !empty($request['user_type']))     ?  $request['user_type']             : "";
				$user->reporting_to          = (isset($request['reporting_to'])     && !empty($request['reporting_to']))     ?  $request['reporting_to']             : "";
				if ($user->save()) {
					return $user;
				} else {
					return false;
				}
			}

			return  false;
		} catch (\Exception $e) {
			return $e;
		}
	}


	public static function StoreWithBranches($request){
		$user=self::StoreAdminUser($request);
		if($user){
			$company=(isset($request->company_id) && !empty($request->company_id)) ? $request->company_id :0;
			$branches = (isset($request->branches_ids) && !empty($request->branches_ids)) ? (array)$request->branches_ids :[];

			if (is_array($branches)) {
				foreach ($branches as $branch) {
					CompanyUserBranchMappingn::StoreCUBM($company,$user->companyuserid,$branch);
				}
			}
			return $user;
		}
		return false;
	}

	/*
		use 	: User Delete
		Author 	: KANAIYALAL CHENVA
		date	: 20-01-2022
	*/

	public static function UserDestroy($id)
	{
		if (isset($id) && !empty($id)) {
			$data = self::where(['companyuserid' => $id])->first();
			if (!empty($data)) {
				$data->is_active    =   false;
				// $data->save();
				return ($data->save()) ? true : false;
			}
			return false;
		}
	}


	/*
	Use     : Change password
	Date    : 08 March 2022
	Author  : Hasmukhi
	*/
	public static function changePassword($request, $user_id = 0)
	{
		$companyData     = self::where('companyuserid', $user_id)->first();
		if (Hash::check($request->old_password, $companyData->password)) {
			if (!empty($companyData)) {
				self::where('companyuserid', $user_id)->update(['password' =>  Hash::make($request->password)]);
				return true;
			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	/*
	Use     : Change password
	Date    : 08 March 2022
	Author  : Hasmukhi
	*/
	public static function changeProfile($request,$user_id=0)
	{
		$companyData    = self::where('companyuserid',$user_id)->first();
		$company_id    	= (isset($companyData->company_id) && (!empty($companyData->company_id)) ? $companyData->company_id : "");
		$firstname 		= (isset($request->firstname) && (!empty($request->firstname)) ? $request->firstname : "");
		$lastname 		= (isset($request->lastname) && (!empty($request->lastname)) ? $request->lastname : "");
		$mobile 		= (isset($request->mobile) && (!empty($request->mobile)) ? $request->mobile : "");
		$email 			= (isset($request->email) && (!empty($request->email)) ? $request->email : $companyData->email);
		$companyuserid 	= 0;
		if(!empty($companyData)) {
			$companyData->firstname = $firstname;
			$companyData->lastname 	= $lastname;
			$companyData->mobile 	= $mobile;
			$companyData->email 	= $email;
			if($companyData->save()) {
				if($request->hasFile('profile_photo')) {
					$path 				= IMAGE ."/".COMPANY_USER_IMAGE."/".PROFILE;
					$mediaObj 			= new MediaMaster();
					$arrPhotoDetails 	= array('filename'=>$request->file('profile_photo'),'company_id'=>$company_id,"path"=>$path,"user_id"=>$user_id);
					$media_profile_img 	= $mediaObj->uploadImageToStorage($arrPhotoDetails);
					if (isset($media_profile_img->id)) {
						$imageId = $media_profile_img->id;
						self::where('companyuserid',$user_id)->update(['profile_photo' => $imageId]);
						if($imageId > 0){
								$profile 	= MediaMaster::getMediaFromStorageById($imageId);
								$profileUrl	= $profile[0]["url"];
								session()->put('PROFILE_PHOTO', $profileUrl); 
						}
					}
				}
			}
		}
		return $user_id;
	}

	/*
	Use 	: Forgot Password
	Date 	: 11 Oct 2021
	Author 	: Hasmukhi
	*/
	public static function forgotPassword($request){
		$email  = (isset($request->email) && (!empty($request->email)) ? $request->email : "");
		$user   = self::where('email', '=', $email)->first();
		$status = 0;
		if($user)
		{
			$name 					= $user->firstname." ".$user->lastname;
			$from_address       	= env("MAIL_FROM_ADDRESS");
			$from_address_name  	= env("MAIL_FROM_NAME");
			$reply_to           	= env("REPLY_TO_EMAIL");
			$emailArray['to'] 		= $email;
			$emailArray['subject'] 	= env('APP_NAME').": New Password";
			$subject   				= env('APP_NAME').": New Password";
			$password 				= getRandomString(10);
			$user->password 		= $password;
			$user->save();
			$content 				= "<h1>Hello " . $name . "</h1><p>Your new password is: " . $password."</p>";
			$emailArray['body'] 	= $content;
			$sendEmail 				= \Mail::send("company::emails.index",['data' => $emailArray], function($message) use ($from_address,$subject,$email) {
											$message->from($from_address);
											$message->to($email);
											$message->subject($subject);
										});
			$status 				= 1;
		}
		return $status;
	}

	/*
	Use 	: send html mail
	Date 	: 11 Oct 2021
	Author 	: Hasmukhi
	*/
	public static function sendHtmlMail($array)
	{
		$from_address       = env("MAIL_FROM_ADDRESS");
		$from_address_name  = env("MAIL_FROM_NAME");
		$reply_to           = env("REPLY_TO_EMAIL");
		$bccEmails          = array();
		if(isset($array['reply_to'])) {
			$reply_to = $array['reply_to'];
		}
		$toEmails[] = $array['to'];
		if(isset($array['ccEmails'])) {
			foreach($array['ccEmails'] as $em) {
				$toEmails[] =  $em;
			}
		}
		$array['from_address']  = $from_address;
		$array['to_emails']     = $toEmails;
		$array['bccEmails']     = $bccEmails;
		$subject   				= env('APP_SITE_TITLE').": New Password";
	}

	/*
	Use     : Get Login USer id
	Date    : 08 March 2022
	Author  : Hasmukhi
	*/
	public static function GetLoginCompanyUserID()
	{
		if (Auth::guard(COMPANY_GUARD_WEB)->check()) {
			return Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		} else {
			return Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
		}
	}

	/*
	Use     : Get Login User name
	Date    : 08 March 2022
	Author  : Hasmukhi
	*/
	public static function GetLoginCompanyUserName()
	{
		if (Auth::guard(COMPANY_GUARD_WEB)->check()) {
			$name = Auth::guard(COMPANY_GUARD_WEB)->user()->firstname . " " . Auth::guard(COMPANY_GUARD_WEB)->user()->lastname;
			return $name;
		} else {
			$firstname 	= (!empty(Auth::guard(COMPANY_GUARD_API)->user()->firstname)) ? Auth::guard(COMPANY_GUARD_API)->user()->firstname : "";
			$lastname 	= (!empty(Auth::guard(COMPANY_GUARD_API)->user()->lastname)) ? Auth::guard(COMPANY_GUARD_API)->user()->lastname : "";
			$name 		= $firstname . " " .$lastname;
			return $name;
		}
	}

	/*
	Use     : Get branch company user
	Date    : 08 March 2022
	Author  : Hasmukhi
	*/
	public static function getBranches($company_id=0,$user_id=0)
	{
		if(isset($company_id) && !empty($user_id)) {
			return CompanyUserBranchMappingn::where(['company_id'=>$company_id,'user_id'=>$user_id])->pluck('branch_id');
		}
	}

	/*
	Use 	: Get Reporting Designation UserData
	Date	: 08 March 2022
	Author	: Hasmukhi
	*/
	public static function getDesignationUserData($user_id=0)
	{
		$head_data 		= [];
		$data 			= self::where('companyuserid',$user_id)->first();
		$designation_id = $data->designation_id;
		$data 			= DesignationReporting::where('reporting_designation_id',$designation_id)->pluck('designation_id')->toArray();
		array_push($data,$designation_id);
		$head_designation = array_merge($data,$head_data);
		return $head_designation;
	}

	/*
	Use 	: Get Reporting UserData
	Date	: 08 March 2022
	Author	: Hasmukhi
	*/
	public static function getUserDataV2($user_id=0) {
		$head_designation 	= self::getDesignationUserData($user_id);
		//dd($head_designation);
		$head_user_data		= self::whereIn('designation_id',$head_designation)->pluck('companyuserid')->toArray();
		return $head_user_data;
	}


	/*
	Use 	: Get Reporting UserData
	Date	: 08 March 2022
	Author	: Hasmukhi
	*/
	public static function getUserDataV3($user_id=0) {
		$head_data 			= [];
		$head_user_data 	= self::where('reporting_to',$user_id)->pluck('companyuserid')->toArray();
		return $head_user_data;
	}

	/*
	Use 	: Get Reporting UserData with recursion
	Date	: 08 March 2022
	Author	: Hasmukhi
	*/
	public static function getUserParentLevel($user_id) {
		$head_data = array();
		$user_data 	= self::where('companyuserid',$user_id)->get();
		foreach($user_data as $key=>$value) {
			$head_data[]	= self::getUserParentLevel($value->reporting_to);
			array_push ($head_data, $value->reporting_to);
		}
		return array_Filter(array_reverse($head_data));

	}

	/*
	Use 	: Get Reporting UserData
	Date	: 08 March 2022
	Author	: Hasmukhi
	*/
	public static function getUserLevelWiseData($user_id=0)
	{
		$approve_user_data 	= [];
		$verify_user_data 	= [];
		$checked_user_data 	= [];
		$created_user_data 	= [];
		$is_approve 		= 0;
		$is_verify 			= 0;
		$is_checked 		= 0;
		$is_created 		= 0;
		$data 				= [];
		$head_user_id 		= self::where('companyuserid',$user_id)->value('reporting_to');
		$head_user_data 	= self::getUserParentLevel($user_id);
		foreach($head_user_data as $key => $value) {
			$is_approve = 1;
			array_push($approve_user_data,$value);
			if(!empty($value)) {
				$is_verify = 1;
				$is_approve = 0;
				if(is_array($value)) {
					foreach($value as $i_key=>$i_value) {
						array_push($verify_user_data,$i_value);
						if(!empty($i_value)) {
							$is_checked = 1;
							$is_verify 	= 0;
							$is_approve = 0;
							if(is_array($i_value)) {
								foreach($i_value as $j_key=>$j_value) {
									array_push($checked_user_data,$j_value);
									if(!empty($j_value)){
										$is_created = 1;
										$is_checked = 0;
										$is_verify 	= 0;
										$is_approve = 0;
									}
								}
							} else {
								$is_checked = 0;
							}
						}
					}
				}
			}
		}
		$data['is_approve']			= $is_approve;
		$data['is_verify']			= $is_verify;
		$data['is_checked']			= $is_checked;
		$data['is_created']			= $is_created;
		$data['approve_user_data']	= $approve_user_data;
		$data['verify_user_data']	= $verify_user_data;
		$data['checked_user_data']	= $checked_user_data;
		$data['created_user_data']	= $created_user_data;
		return $data;
	}

	public static function getUserData($id)
	{
		$opt = array();
		$categories =  self::where('reporting_to','=',$id)->orwhere('assign_to','=',$id)->pluck('companyuserid')->toArray(); 
		array_push($opt,$id);
		if(!empty($categories)){
			foreach($categories as $row => $val) {
				array_push($opt,$val);
			}
			$i = true;
			while($i){
				$ChildCat =  self::whereIn('reporting_to',$categories)->pluck('companyuserid')->toArray();
				if(!empty($ChildCat)){
					foreach($ChildCat as $r){
						array_push($opt,$r);
					}
					$categories = $ChildCat;
				}else{
					$i = false;
				}
			}
		}
		return $opt;
	}

	/*
	Use 	: Get Reporting UserData
	Date	: 09 May 2022
	Author	: Axay
	*/
	public static function generateChildData($id)
	{
		$opt = array();
		$categories =  self::where('reporting_to','=',$id)->pluck('companyuserid')->toArray(); 
		array_push($opt,$id);
		if(!empty($categories)){
			foreach ($categories as $row => $val) {
				array_push($opt,$val);
			}
			$i = true;
			while($i){
				$ChildCat =  self::whereIn('reporting_to',$categories)->pluck('companyuserid')->toArray();
				if(!empty($ChildCat)){
					foreach($ChildCat as $r){
						array_push($opt,$r);
					}
					$categories = $ChildCat;
				} else {
					$i = false;
				}
			}
		}
		return $opt;
	}

	/*
	Use 	: Get My Profile
	Date	: 02 June 2022
	Author	: Shivam
	*/
	public static function getById($request,$id=0)
	{
		if($id > 0) {
			$user_id = (isset($id) && !empty($id) ? decode($id) : 10);
		} else {
			$user_id = (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : "");
		}
		$head_user						= self::where('companyuserid',$user_id)->first();
		$profile_image					= (isset($head_user->profile_photo) && !empty($head_user->profile_photo) ? MediaMaster::getMediaFromStorageById($head_user->profile_photo) : []);
		$profile_photo					= (isset($profile_image[0]['url']) && !empty($profile_image[0]['url']) ? $profile_image[0]['url'] : "");
		$head_user->profile_photo_data 	= $profile_photo;
		return $head_user;
	}

	/*
	Use     :   List User of company
	Author  :   Shubham
	Date    :   22 August 2022
	*/
	public static function ListCompanyUser($request)
	{
		$limit 			= (isset($request->limit) && !empty($request->limit) ? $request->limit : 10);
		$username 		= (isset($request->username) && !empty($request->username) ? $request->username : "");
		$name 			= (isset($request->name) && !empty($request->name) ? $request->name : "");
		$email 			= (isset($request->email) && !empty($request->email) ? $request->email : "");
		$empcode 		= (isset($request->empcode) && !empty($request->empcode) ? $request->empcode : "");
		$role 			= (isset($request->role) && !empty($request->role) ? $request->role : "");
		$status 		= (isset($request->status) && !empty($request->status) ? $request->status : "");
		$mobile 		= (isset($request->mobile) && !empty($request->mobile) ? $request->mobile : "");
		$city 			= (isset($request->city) && !empty($request->city) ? $request->city : "");
		$designation_id = (isset($request->designation_id) && (!empty($request->designation_id)) ? "'".$request->designation_id."'" : "");
		$export 		= (isset($request->export) && !empty($request->export) ? $request->export : "");
		$data 			= self::select("company_user.companyuserid",
										"company_user.username",
										"company_user.firstname",
										"company_user.lastname",
										DB::raw("(CONCAT(company_user.firstname,' ',company_user.lastname)) AS name"),
										DB::raw("(CONCAT(CU.firstname,' ',CU.lastname)) AS reporting_person"),
										"company_user.orange_hrms_code",
										"company_user.email",
										"company_user.mobile",
										"company_user.pettycash_enable",
										"company_user.main_balance",
										"company_user.max_limit",
										"company_user.bank_name",
										"company_user.account_no",
										"company_user.ifsc_code",
										"company_user.status",
										"company_user.created_at",
										"company_user.updated_at",
										"company_user.last_login_at",
										"company_user.last_inactive_at",
										DB::raw("company_groupmaster.group_desc as User_Role"),
										"company_user.address1",
										DB::raw("city_master.city as city_name"),
										"user_price_matrix.price_limit")
					->leftJoin("company_user as CU", "company_user.reporting_to", "=", "CU.companyuserid")
					->leftJoin("city_master", "company_user.city", "=", "city_master.city_id")
					->leftJoin("user_price_matrix", "company_user.companyuserid", "=", "user_price_matrix.user_id")
					->leftJoin("company_groupmaster", "company_user.user_type", "=", "company_groupmaster.group_id");
		if (isset($request->username) && !empty($request->username)) {
			$data->where(DB::raw("company_user.username"), 'like', "%{$request->username}%");
		}
		if (isset($request->city) && !empty($request->city)) {
			$data->where(DB::raw("city_master.city"), 'like', "%{$request->city}%");
		}
		if (isset($request->mobile) && !empty($request->mobile)) {
			$data->where(DB::raw("company_user.mobile"), 'like', "%{$request->mobile}%");
		}
		if(isset($request->name) && !empty($request->name)){
			$data->where(function($q) use($request) {
				$q->where('company_user.firstname','LIKE','%'.$request->name.'%')->orWhere('company_user.lastname','LIKE','%'.$request->name.'%');
			});
		}
		if (isset($request->email) && !empty($request->email)) {
			$data->where(DB::raw("company_user.email"), 'like', "%{$request->email}%");
		}
		if (isset($request->empcode) && !empty($request->empcode)) {
			$data->where(DB::raw("company_user.orange_hrms_code"), 'like', "%{$request->empcode}%");
		}
		if (isset($request->status) && !empty($request->status)) {
			$data->where("company_user.status",$request->status);
		}
		if (isset($request->user_type) && !empty($request->user_type)) {
			$data->where(DB::raw("company_user.user_type"), $request->user_type);
		}
		if (isset($request->pettycash_enable) && $request->pettycash_enable!='') {
			$data->where(DB::raw("company_user.pettycash_enable"), '=', $request->pettycash_enable);
		}
		if (isset($request->designation_id) && $request->designation_id!='') {
			$data->where(DB::raw("company_user.designation_id"), '=', $request->designation_id);
		}
		if(isset($request->reporting_person) && !empty($request->reporting_person)){
			$data->where(function($q) use($request) {
				$q->where('CU.firstname','LIKE','%'.$request->reporting_person.'%')->orWhere('CU.lastname','LIKE','%'.$request->reporting_person.'%');
			});
		}
		if(!empty($export)) {
			return $result = $data->get();
		}

		return $data;
	}
	/*
	@name 	: getUserList
	@use 	: Get User List
	@since 	: 02/03/23
	@author : Hardik 
	*/
	public static function getUserList($request,$user_id=0,$user_type,$count=0)
	{
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$data 			= self::ListCompanyUser($request)->groupBy('company_user.companyuserid');
		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->get()->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if($count == 0) {
				$data = $data->skip($start)->take($length);
			}
			$result = $data->orderBy('company_user.companyuserid','desc')->get();
		}
		return $result;
	}

	/*
	@name 	: getUserListForWeb
	@use 	: Get User List for Web Portal
	@since 	: 02/03/23
	@author : Hardik 
	*/
	public static function getUserListForWeb($request,$user_id=0,$user_type)
	{
		$data 			= self::getUserList($request,$user_id,$user_type);
		$totalRecord 	= self::getUserList($request,$user_id,$user_type,1);
		$start 			= ($request->start) ? $request->start : 0;
		$pettycash 		= ($request->pettycash) ? $request->pettycash : 0;
		$group_id 		= ($request->group_id) ? $request->group_id : 0;
		return  DataTables::of($data)
				->setOffset($start)
				->with(["recordsTotal" => $totalRecord,"recordsFiltered" => $totalRecord])
				->addIndexColumn('companyuserid')
				->addColumn('action', function ($row) use ($pettycash,$group_id) {
					$id 	= (isset($row->companyuserid) && (!empty($row->companyuserid)) ? encode($row->companyuserid) : "");
					$bank_name 	= (isset($row->bank_name) && (!empty($row->bank_name)) ? "'".$row->bank_name."'" : "' '" );
					$account_no = (isset($row->account_no) && (!empty($row->account_no)) ? "'".$row->account_no."'" : 
						"''");
					$ifsc_code 	= (isset($row->ifsc_code) && (!empty($row->ifsc_code)) ? "'".$row->ifsc_code."'" : "' '");
					$max_limit 	= (isset($row->max_limit) && (!empty($row->max_limit)) ? "'".$row->max_limit."'" : "' '");

					if(!empty($pettycash)) {
						$isAccountBalanceUpdate		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnUpdateAccountBalance,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
						$btn 	= '';
						if($isAccountBalanceUpdate==1) {
							$btn 	.= '<a href="javascript:;" type="button" title="Update Balance" data-toggle="tooltip" id="btn-update-balance" onclick="return updateBalance('.$row->companyuserid.','.$row->main_balance.','.$row->max_limit.')" class="btn-delete"><i class="fa fa-money fa-1_3x"></i></a>';
						}
						$btn 	.= '&nbsp;<a href="'.route("company.account.balance",["id"=>$id]).'" type="button" title="Balance Detail" data-toggle="tooltip" class="btn-edit" target="_blank"><i class="fas fa-file-invoice fa-1_3x"></i></a>';
					} else {
						$btn 	= '<a href="'.route('company.user.update',$id).'" class="btn btn-icon btn-xs p-0 btn-edit btn-link"><i class="fa fa-edit fa-1_3x"></i></a>';
						$btn 	.= '<a href="'.route('company.user.sendpushnotification',$id).'" class="btn btn-icon btn-xs p-0 btn-push-notification btn-link"><i class="fa fa-bullhorn fa-1_3x" title="Send Test Push Notification"></i></a>';
  						 //added by nishit
						$btn .= '<button type="button" class="btn btn-icon btn-xs p-0 btn-status-toggle ' . ($row->status === 'A' ? 'btn-success' : 'btn-danger') . '" data-id="' . $row->companyuserid . '" title="' . ($row->status === 'A' ? 'Active' : 'Inactive') . '">';
						$btn .= '<i class="fas fa-user-slash"></i>';
						$btn .= '</button>';
						   //ended by nishit

						$isEnablePettycash		= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnEnablePettycash,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;
						if($isEnablePettycash==1) {
							$btn 	.= '<a href="javascript:void(0)" type="button" title="Enable/Disabled Pettycash" data-toggle="tooltip" id="btn-pettycash-enable" data-title="Enable/Disabled Pettycash" class="btn-delete" onclick="return enablePettycase('.$row->pettycash_enable.','.$row->companyuserid.','.$bank_name.','.$account_no.','.$ifsc_code.','.$max_limit.')"><img src="'.asset("assets/wallet.png").'" style="width: 1em;"></a>';
						}
					}
					return $btn;
				})->addColumn('pettycash_enable',function($row){
					$pettycash_enable = $row->pettycash_enable;
					if ($pettycash_enable=='1') {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Yes">Yes</span>';
					} else {
						return '<span class="badge badge-glow bg-danger" data-toggle="tooltip" title="No">No</span>';
					}
				})->addColumn('status',function($row){
					$status = $row->status;
					if ($status=='A') {
						return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Active">A</span>';
					} else {
						return '<span class="badge badge-glow bg-danger" data-toggle="tooltip" title="Inactive">I</span>';
					}
				})
				->rawColumns(['status','action','pettycash_enable'])
				->make(true);
	}

	public static function storevalue($request)
	{
		$id                 = (isset($request->id) && (!empty($request->id)) ? $request->id  : 0);
		$username           = (isset($request->username) && (!empty($request->username)) ? $request->username : "");
		$orange_hrms_code   = (isset($request->hrms_code) && (!empty($request->hrms_code)) ? $request->hrms_code : "");
		$password           = (isset($request->password) && (!empty($request->password)) ? $request->password : "");
		$email              = (isset($request->email) && (!empty($request->email)) ? $request->email : "");
		$firstname         	= (isset($request->first_name) && (!empty($request->first_name)) ? $request->first_name : "");
		$lastname          	= (isset($request->last_name) && (!empty($request->last_name)) ? $request->last_name : "");
		$address1           = (isset($request->address) && (!empty($request->address)) ? $request->address : "");
		$address2           = (isset($request->address2) && (!empty($request->address2)) ? $request->address2 : "");
		$country            = (isset($request->country_id) && (!empty($request->country_id)) ? $request->country_id : 0);
		$state              = (isset($request->state_id) && (!empty($request->state_id)) ? $request->state_id : 0);
		$user_role_type     = (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : 0);
		$city               = (isset($request->city_id) && (!empty($request->city_id)) ? $request->city_id : 0);
		$zip                = (isset($request->zipcode) && (!empty($request->zipcode)) ? $request->zipcode : 0);
		$mobile             = (isset($request->mobile) && (!empty($request->mobile)) ? $request->mobile : 0);
		$status             = (isset($request->status) && (!empty($request->status))? $request->status:0);
		$department_id      = (isset($request->department) && (!empty($request->department)) ? $request->department : 0);
		$designation_id     = (isset($request->designation) && (!empty($request->designation)) ? $request->designation : 0);
		$assign_to      	= (isset($request->assign_to) && (!empty($request->assign_to)) ? $request->assign_to : "");
		$pettycash_enable   = (isset($request->pettycash_enable) && (!empty($request->pettycash_enable)) ? $request->pettycash_enable : 0);
		$max_limit          = (isset($request->max_limit) && (!empty($request->max_limit)) ? $request->max_limit : 0);
		$user_type          = COMPANY_USER_TYPE;
		$user_id_data 		= UserIdByUserType($user_type);
		$user_name_data		= UserNameByUserType($user_type);
		$reporting_to     	= (isset($request->reporting_to) && (!empty($request->reporting_to)) ? $request->reporting_to : 0);
		$is_default         = (isset($request->is_default) && (!empty($request->is_default)) ? $request->is_default : 0);
		$country_id         = (isset($request->country_id) && (!empty($request->country_id)) ? $request->country_id : 0);
		$state_id           = (isset($request->state_id) && (!empty($request->state_id)) ? $request->state_id : 0);
		$company_id         = (isset($request->user()->company_id) && (!empty($request->user()->company_id)) ? $request->user()->company_id : 0);
		$test_user          = (isset($request->test_user) && (!empty($request->test_user)) ? $request->test_user : 0);
		$is_active          = (isset($request->is_active) && (!empty($request->is_active)) ? $request->is_active : 1);
		$cuser              = ($id > 0) ? self::where("companyuserid",$id)->first() : new self;

		$cur_reporting_to 	= $cuser->reporting_to;
		$cur_max_limit 		= $cuser->max_limit;

		if($id > 0 && $cuser->status == 'A' &&  $status == 'I') {
			$cuser->last_inactive_at = \Carbon\Carbon::now();
		}
		$cuser->username        	= $username;
		$cuser->orange_hrms_code	= $orange_hrms_code;
		if(empty($id) || $id == 0){
			$cuser->password        	= $password;
			$cuser->created_at = date('Y-m-d H:i:s');
		} else {
			if(!empty($password)){
				$cuser->password        	= $password;
			}
			$cuser->updated_at = date('Y-m-d H:i:s');
		}
		$cuser->email           	= $email;
		$cuser->firstname       	= $firstname;
		$cuser->lastname        	= $lastname;
		$cuser->address1        	= $address1;
		$cuser->address2        	= $address2;
		$cuser->city            	= $city;
		$cuser->zip             	= $zip;
		$cuser->mobile          	= $mobile;
		$cuser->company_id      	= $company_id;
		$cuser->status          	= $status;
		$cuser->department_id   	= $department_id;
		$cuser->designation_id  	= $designation_id;
		$cuser->reporting_to    	= $reporting_to;
		$cuser->country_id      	= $country_id;
		$cuser->state_id        	= $state_id;
		$cuser->user_type       	= $user_role_type;
		$cuser->test_user       	= $test_user;
		$cuser->is_active       	= $is_active;
		$cuser->assign_to       	= $assign_to;
		$cuser->pettycash_enable    	= $pettycash_enable;
		$cuser->max_limit    		= $max_limit;
		if($cuser->save()) {
			$companyuserid = $cuser->companyuserid;
			CompanyUserBranchMap::saveCompnyUserBranch($request,$companyuserid);
			if($request->hasFile('profile_photo')) {
				$image 						= $request->file('profile_photo');
				$path 						= IMAGE ."/".COMPANY_USER_IMAGE."/".PROFILE;
				$mediaObj 					= new MediaMaster();
				$media_profile_img 			= $mediaObj->uploadImage(array('filename' => $request->file('profile_photo'), "path" => $path, "user_id" => $companyuserid));
				if (isset($media_profile_img->id)) {
					$imageId 	= $media_profile_img->id;
					self::where('companyuserid',$companyuserid)->update(['profile_photo' => $imageId]);
				}
			}
			if (!empty($id) && ($cur_reporting_to != $reporting_to || $cur_max_limit != $max_limit)) {
				UserActivityMatrixMaster::updateUserActivityMatrix($id);
			}
			if(empty($id) || $id == 0){
				SaveCompanyActionLog((new CompanyLog)->actionCompanyUserStore,$companyuserid,"User Created","company_user",$user_id_data,$user_name_data);
			}else{
				SaveCompanyActionLog((new CompanyLog)->actionCompanyUserUpdate,$companyuserid,"User Updated","company_user",$user_id_data,$user_name_data);
			}
		}
		return $cuser;
	}

	/*
	Use     :   Display Reporting To Drop Down
	Author  :   Hardik
	Date    :   09/01/2023
	*/
	public static function UserListDropDown($request,$id=null, $designation_id=null)
	{
		$designations 		= DB::table('designation_reporting')
								->select(DB::raw("group_concat(reporting_designation_id) as designation_ids"))
								->where('designation_id',$designation_id)
								->first();
		$designation_ids 	= (isset($designations->designation_ids) && !empty($designations->designation_ids) ? explode(',', $designations->designation_ids) : array());
		$user 				= self::select(\DB::raw("CONCAT(firstname,' ',lastname) as name"),"companyuserid as id")
								->where(["status" => "A"])
								->whereIn("designation_id", $designation_ids);
		if(!empty($id)) {
			$user->where('companyuserid','!=',decode($id));
		}
		if(isset($request->username) && !empty($request->username)){
			$user->where('username','LIKE','%'.$request->username.'%');
		}
		if(isset($request->name) && !empty($request->name)){
			$user->where('firstname','LIKE','%'.$request->name.'%');
			$user->orWhere('lastname','LIKE','%'.$request->name.'%');
		}
		if(isset($request->hrms_code) && !empty($request->hrms_code)){
			$user->where('orange_hrms_code','LIKE','%'.$request->hrms_code.'%');
		}
		if(isset($request->mobile) && !empty($request->mobile)){
			$user->where('mobile','LIKE','%'.$request->mobile.'%');
		}
		return $user->get();
	}
	/*
	Use     :  get current login user type by its guard
	Author  :   axay shah
	Date    :   02/03/2023
	*/
	public static function CurrentLoginUserTypeByGuard()
	{
		if (Auth::guard(COMPANY_GUARD_WEB)->check() || Auth::guard(COMPANY_GUARD_API)->check()) {
			return COMPANY_USER_TYPE;
		} else if (Auth::guard(VENDOR_GUARD_WEB)->check() || Auth::guard(VENDOR_GUARD_API)->check()) {
			return VENDOR_TYPE;
		}
		RETURN 0;
	}

	/**
	* Function Name : SendPushNotification
	* @param $userid
	* @return $string
	* @author Kalpak Prajapati
	* @since 2023-04-21
	*/
	public static function SendPushNotification($userid="")
	{
		$userid 		= decode($userid);
		$vendor_id 		= 0;
		$UserDetails 	= BamsLoginDetails::where('login_user_type',COMPANY_USER_TYPE)->where('login_user_id',$userid)->orderBy('id','desc')->first();
		if (!empty($UserDetails)) {
			$title 		= "Push Notification From BAMS Application";
			$message 	= "This is sample push notification to check push notification is working for BAMS";
			$customData = array("id" => $userid,"status"=>'');
			PushNotification::sendPushNotification($UserDetails->device_type,$UserDetails->device_token,$title,$message,$userid,COMPANY_USER_TYPE,$customData,"","",BAMS_PROJECT_TYPE);
			$DeviceDetails	= json_decode($UserDetails->device_info);
			$Manufacturer 	= isset($DeviceDetails->Manufacturer)?$DeviceDetails->Manufacturer:"";
			$Manufacturer 	= isset($DeviceDetails->manufacture)?$DeviceDetails->manufacture:$Manufacturer;
			$Model 			= isset($DeviceDetails->Model)?$DeviceDetails->Model:"";
			$Model 			= isset($DeviceDetails->model)?$DeviceDetails->model:$Model;
			$message 		= "Test push notification sent successfully on your last registered device with Manufacturer ".$Manufacturer." and Model ".$Model;
			$arrResult 		= array("type"=>"success","message"=>$message);
		} else {
			$arrResult 		= array("type"=>"failed","message"=>"You don't have any registered device for BAMS.");
		}
		return $arrResult;
	}

	/*
	Use 	: Autocomplate User Email
	Date 	: 11 May 2023
	Author 	: Arun
	*/
	public static function autoComplateUserEmail($request)
	{
		$result 		= [];
		$terms 			= (isset($request->terms) && (!empty($request->terms)) ) ?  $request->terms : "";
		$assignterms 	= (isset($request->assignterms) && (!empty($request->assignterms)) ) ?  $request->assignterms : "";
		$user_id 	 	= (isset($request->user_id) && (!empty($request->user_id)) ) ?  $request->user_id : "";
		$department_id 	= (isset($request->department_id) && (!empty($request->department_id)) ) ?  $request->department_id : "";
		$data 			= self::select('companyuserid as id','email','firstname','lastname',DB::raw("CONCAT(firstname,' ',lastname) AS name"))->where('status',"A");
		if(!empty($terms)) {
			$data->where("email","like","%".trim($terms)."%");
			$result = $data->get();
		}
		if(!empty($assignterms)) {
			$data->where(DB::raw("CONCAT(firstname,' ',lastname)"),"like","%".trim($assignterms)."%");
			if(!empty($user_id)) {
				$departmentData = self::find($user_id, ['department_id'])->toArray();
				if(!empty($departmentData['department_id'])) {
					$data->where("department_id",trim($departmentData['department_id']));
				}
				$data->where("companyuserid","!=",$user_id);
			}
			$result = $data->get();
		}
		if(!empty($department_id)) {
			$self_designation 	= self::where('companyuserid',$user_id)->value('designation_id');
			$designations 		= DB::table('designation_reporting')
								->select(DB::raw("group_concat(reporting_designation_id) as designation_ids"))
								->where('designation_id',$self_designation)
								->first();
			$designation_ids 	= (isset($designations->designation_ids) && !empty($designations->designation_ids) ? explode(',', $designations->designation_ids) : array());
			$data->where(function($query) use ($department_id,$designation_ids) {
				$query->where("department_id",trim($department_id));
				$query->orwhereIn("designation_id", $designation_ids);
			});
			if(!empty($user_id)) {
				$data->where("companyuserid","!=",$user_id);
			}
			$result = $data->get();
		}
		return $result;
	}

	/*
    Use     : User Enable Pettycase
    Date    : 13/07/2023
    Author  : Hardik
    */
	public static function enablePettycash($request)
	{
		$user_type          		= COMPANY_USER_TYPE;
		$user_id_data 				= UserIdByUserType($user_type);
		$user_name_data				= UserNameByUserType($user_type);
		$id                 		= (isset($request->id) && (!empty($request->id)) ? $request->id  : 0);
		$pettycash_enable   		= (isset($request->pettycash_enable) && (!empty($request->pettycash_enable)) ? $request->pettycash_enable : 0);
		$bank_name   				= (isset($request->bank_name) && (!empty($request->bank_name) && $pettycash_enable==1) ? $request->bank_name : '');
		$account_no   				= (isset($request->account_no) && (!empty($request->account_no) && $pettycash_enable==1) ? $request->account_no : '');
		$ifsc_code   				= (isset($request->ifsc_code) && (!empty($request->ifsc_code) && $pettycash_enable==1) ? $request->ifsc_code : '');
		$max_limit   				= (isset($request->max_limit) && (!empty($request->max_limit) && $pettycash_enable==1) ? $request->max_limit : '');
		$cuser              		= ($id > 0) ? self::where("companyuserid",$id)->first() : new self;
		$cuser->pettycash_enable    = $pettycash_enable;
		if($pettycash_enable==1) {
			$cuser->bank_name 	= $bank_name;
			$cuser->account_no	= $account_no;
			$cuser->ifsc_code 	= $ifsc_code;
			$cuser->max_limit 	= $max_limit;
		}
		$cuser->updated_at = date('Y-m-d H:i:s');
		if($cuser->save()) {
			$message = ($pettycash_enable==1)?'Pettycash Enabled for '.$cuser->firstname.' '.$cuser->lastname:'Pettycash Disabled for '.$cuser->firstname.' '.$cuser->lastname;
			SaveCompanyActionLog((new CompanyLog)->actionPettyCashEnable,$id,$message,"company_user",$user_id_data,$user_name_data);
		}
		return $cuser;
	}

	/**
	* Function Name : autouserinactive
	* @param
	* @return
	* @author Kalpak Prajapati
	* @since 2023-12-18
	*/
	public static function autouserinactive()
	{
		$checkdate 		= \Carbon\Carbon::today()->subDays(15);
		$CompanyUserSql = DB::table('company_user')
			->where(function($q) use($checkdate) {
				$q->where('last_login_at','<',$checkdate);
				$q->orwhereNull('last_login_at');
			})
			->where('status','A')
			->update([
				'status' => 'I',
				'updated_at' => date("Y-m-d H:i:s"),
				'last_inactive_at' => date("Y-m-d H:i:s")
			]);
		echo "\r\n--CompanyUserSql::".$CompanyUserSql."--\r\n";
	}
}
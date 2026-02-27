<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Modules\Company\Entities\CompanyUserBranchMap;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Models\MediaMaster;
use App\Models\DepartmentReporting;
use App\Models\DesignationReporting;

class CompanyUser extends Authenticatable implements JWTSubject
{

	use Notifiable, SoftDeletes;

	protected $table = 'company_user';
	protected $primaryKey = 'companyuserid';
	protected $guarded = ['companyuserid'];

	protected $dates = ['deleted_at'];

	protected $timestemp = true;

	protected $hidden = [
		'password',
	];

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

		$user =self::where(["company_id" => $company_id]);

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
			}
			if (!empty($user)) {
				$user->company_id            = (isset($request['company_id'])   && !empty($request['company_id']))     ?  $request['company_id']            : "";
				$user->username              = (isset($request['username'])     && !empty($request['username']))     ?  $request['username']                : "";

				if (isset($request['password']) && !empty($request['password'])) {
					$user->password          =  Hash::make($request['password']);
				}

				// $user->password          = (isset($request['password'])     && !empty($request['password']))     ?  Hash::make($request['password'])     : "";
				$user->email                 = (isset($request['admin_email'])   && !empty($request['admin_email'])) ?  $request['admin_email']             : "";
				$user->firstname             = (isset($request['firstname'])     && !empty($request['firstname']))     ?  $request['firstname']             : "";
				$user->lastname              = (isset($request['lastname'])      && !empty($request['lastname']))     ?  $request['lastname']               : "";
				$user->mobile                = (isset($request['mobile'])        && !empty($request['mobile']))         ?  $request['mobile']               : "";
				$user->is_active             = (isset($request['is_active'])     && !empty($request['is_active']))     ?  $request['is_active']             : true;
				$user->user_type             = (isset($request['user_type'])     && !empty($request['user_type']))     ?  $request['user_type']             : "";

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
		if(!empty($companyData)){
			
			$companyData->firstname = $firstname;
			$companyData->lastname 	= $lastname;
			$companyData->mobile 	= $mobile;
			$companyData->email 	= $email;
			if($companyData->save()){
				$companyuserid 			= $companyData->companyuserid;
				CompanyUserBranchMap::saveCompnyUserBranch($request,$companyuserid);
					if($request->hasFile('profile_photo')){
					
					$path 						= IMAGE ."/".COMPANY_USER_IMAGE."/".PROFILE;
					$mediaObj 					= new MediaMaster();
					$media_profile_img 			= $mediaObj->uploadImage(array('filename' => $request->file('profile_photo'), 'company_id' => $company_id, "path" => $path, "user_id" => $companyuserid));
					if (isset($media_profile_img->id)) {
						$imageId 	= $media_profile_img->id;
						self::where('companyuserid',$companyuserid)->update(['profile_photo' => $imageId]);
					}

				}
			}
		}
		return $companyuserid;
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
			$name = $user->firstname." ".$user->lastname;

			$from_address       	= env("MAIL_FROM_ADDRESS");
			$from_address_name  	= env("MAIL_FROM_NAME");
			$reply_to           	= env("REPLY_TO_EMAIL");
			$emailArray['to'] 		= $email;
			$emailArray['subject'] 	= env('APP_SITE_TITLE').": New Password";
			$subject   				= env('APP_SITE_TITLE').": New Password";
			$password 				= "admin1";
			//$password 				= getRandomString(8);
			$user->password = Hash::make($password);
			//$user->password = bcrypt($password);
			$user->save();

			$content = "
					<h1>Hello " . $name . "</h1>
					<p>Your new password is: " . $password."</p>
					";

			$emailArray['body'] = $content;


			//self::sendHtmlMail($emailArray);
			$sendEmail 		= \Mail::send("company::emails.index",['data' => $emailArray], function($message) use ($from_address,$subject,$email) {
								$message->from($from_address);
								$message->to($email);
								$message->subject($subject);
			});
			$status = 1;
		}
		return $status;
	}

	/*
	Use 	: send html mail
	Date 	: 11 Oct 2021
	Author 	: Hasmukhi
	*/
	public static function sendHtmlMail($array) {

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
	public static function getBranches($company_id=0,$user_id=0){
		if(isset($company_id) && !empty($user_id)){
			return CompanyUserBranchMappingn::where(['company_id'=>$company_id,'user_id'=>$user_id])->pluck('branch_id');
		}

	}

	/*
	Use 	: Get Reporting Designation UserData
	Date	: 08 March 2022
	Author	: Hasmukhi
	*/
	public static function getDesignationUserData($user_id=0) {
		$head_data = [];
		$data 	= self::where('companyuserid',$user_id)->first();
		$designation_id = $data->designation_id;
		/*$data = self::select('company_user.reporting_to as user_reporting_to','CUH.reporting_to as user_head_reporting')
					->leftjoin('company_user as CUH','CUH.reporting_to','company_user.companyuserid')
					->where('company_user.companyuserid',$user_id)
					->first();*/
		$data = DesignationReporting::where('reporting_designation_id',$designation_id)->pluck('designation_id')->toArray();
		//$head_data = DesignationReporting::where('designation_id',$designation_id)->pluck('reporting_designation_id')->toArray();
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
	public static function getUserData($user_id=0) {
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
			//$data[$key]['reporting_to'] 	= $value->reporting_to;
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
	public static function getUserLevelWiseData($user_id=0) {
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
		foreach($head_user_data as $key => $value){
			$is_approve = 1;
			array_push($approve_user_data,$value);
			if(!empty($value)){
				$is_verify = 1;
				$is_approve = 0;
				//array_push($verify_user_data,$user_id);
				if(is_array($value)){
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
		
		$data['is_approve']	= $is_approve;
		$data['is_verify']	= $is_verify;
		$data['is_checked']	= $is_checked;
		$data['is_created']	= $is_created;
		$data['approve_user_data']	= $approve_user_data;
		$data['verify_user_data']	= $verify_user_data;
		$data['checked_user_data']	= $checked_user_data;
		$data['created_user_data']	= $created_user_data;
		
		return $data;
	}
}

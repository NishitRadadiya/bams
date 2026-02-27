<?php

namespace Modules\Admin\Entities;

use App\Models\MasterCodes;
use App\Models\MediaMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Company\Entities\CompanyUserBranchMappingn;

class Company extends Model
{
	protected $table = 'company_master';
	protected $primarykey = 'id';
	protected $guarded = ['id'];
	protected $timestemp = true;

	public function branches()
	{
		return $this->belongsTo(CompanyBranch::class, 'id', 'company_id');
	}

	public function users()
	{
		return $this->belongsTo(CompanyUser::class, 'id', 'company_id');
	}

	public function mediaMaster()
	{
		return $this->belongsTo(MediaMaster::class, 'id', 'company_id');
	}

    public static function getMaxCompanyCode(){
        return self::max('company_code');
    }

    // public function getCompanyLogoAttribute($path)
	// {
	// 	if (isset($path) && !empty($path)) {
	// 		return asset('storage/logo/' . $path);
	// 	}
	// }

	/*
		use 	: Get Company List
		Author 	: KANAIYALAL CHENVA
		date	: 20-01-2022
	*/

	public static function getCompnayRecord($request)
	{
        $data = self::with('branches', 'users');

        if (isset($request->company_code) && !empty($request->company_code)) {
            $data->where("company_code","like","%".trim($request->company_code)."%");
		}
        if (isset($request->company_name) && !empty($request->company_name)) {
            $data->where("company_name","like","%".trim($request->company_name)."%");
		}
        if (isset($request->merchant_key) && !empty($request->merchant_key)) {
            $data->where("merchant_key","like","%".trim($request->merchant_key)."%");
		}
        $status 	= (isset($request->status)) ?  $request->status : "-1";
        if(isset($status)) {
			if($status == 1) {
				$data->where('is_active', '=', $status);
			} else if($status == 0) {
				$data->where('is_active', '=', 0);
			}
		}

        if (isset($request->id) && !empty($request->id)) {
			$data = self::with('branches', 'users')->findOrFail(['id' => $request->id]);

          return $data->first();
        }
		return $data->get();
	}

	/*
		use 	: Store Company List
		Author 	: KANAIYALAL CHENVA
		date	: 20-01-2022
	*/

	public static function StoreCompany($request, $id = null)
	{
		try {
			$company = new self;

			if (isset($id) && !empty($id)) {
				$company = self::find($id);
			} else {
				$code_data                      = MasterCodes::getMasterCode(MASTER_CODES_COMPANY);
                $company_code                     = $code_data->prefix .LeadingZero($code_data->code_value + 1);
				$company->company_code          = (isset($company_code)           &&     !empty($company_code))              ? $company_code            : "";
                MasterCodes::updateMasterCode(MASTER_CODES_COMPANY, $code_data->code_value + 1);
            }
			if (!empty($company)) {

				$company->company_name          = (isset($request['company_name'])           &&     !empty($request['company_name']))              ? $request['company_name']            : "";
				$company->merchant_key          = (isset($request['merchant_key'])           &&     !empty($request['merchant_key']))              ? $request['merchant_key']            : "";
				$company->company_email         = (isset($request['company_email'])          &&     !empty($request['company_email']))             ? $request['company_email']         : "";
				$company->company_owner_name    = (isset($request['company_owner_name'])     &&     !empty($request['company_owner_name']))        ? $request['company_owner_name']     : "";
				$company->pan                   = (isset($request['pan'])                    &&     !empty($request['pan']))                       ? $request['pan']                     : "";
				$company->is_active             = (isset($request['is_active'])              &&     !empty($request['is_active']))                 ? $request['is_active']             : true;
				$company->modules_ids            = (isset($request['modules_ids'])           &&     !empty($request['modules_ids']))               ?  serialize($request['modules_ids']) : "";
				if ($company->save()) {
					return $company->id;
				} else {
					return false;
				}
			}
			return false;
		} catch (\Exception $e) {
			return $e;
		}
	}

	/*
		use 	: Delete Company List
		Author 	: KANAIYALAL CHENVA
		date	: 20-01-2022
	*/

	public static function CompnayDestroy($id)
	{
		if (isset($id) && !empty($id)) {
			$data = self::where(['id' => $id])->first();
			$data->is_active    =   false;

            $user_id_data 		= AdminLog::GetLoginAdminUserID();
			$user_name_data		= AdminLog::GetLoginAdminUserName();
            SaveAdminActionLog((new AdminLog)->actionCompanyChangeStatus,$data->id,"Company Delete","company_master",$user_id_data,$user_name_data);
			return ($data->save()) ? $data : false ;
		}
	}

	/*
		use 	: Store Company With Branch and Company User  Details
		Author 	: KANAIYALAL CHENVA
		date	: 02-02-2022
	*/
	public static function StoreCompanyDetail($request)
	{
		DB::beginTransaction();
		try {
			$company     = self::StoreCompany($request);
			if (!empty($company)) {
				$branch     =   CompanyBranch::StoreCompanyBranch(array_merge($request, ['company_id' => $company]));
				$user       =   CompanyUser::StoreAdminUser(array_merge($request, ['company_id' => $company]));

                CompanyUserBranchMappingn::StoreCUBM($company,$user,$branch);
			}
			DB::commit();

            // $user_type 			= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
            $user_id_data 		= AdminLog::GetLoginAdminUserID();
			$user_name_data		= AdminLog::GetLoginAdminUserName();
            SaveAdminActionLog((new AdminLog)->actionCompanyCreate,$company,"Company Created","company_master",$user_id_data,$user_name_data);

			return $company;
		} catch (\Exception $er) {
			DB::rollback();
			return $er;
		}
	}

	/*
		use 	: Update Company With Branch and Company User  Details
		Author 	: KANAIYALAL CHENVA
		date	: 02-02-2022
	*/
	public static function UpdateCompanyDetail($request, $id)
	{
		DB::beginTransaction();
		try {
			$company     = self::StoreCompany($request, $id);
			if (!empty($company)) {
				$branch     =   CompanyBranch::StoreCompanyBranch($request, $request['branches_id']);
				$user       =   CompanyUser::StoreAdminUser($request, $request['users_companyuserid']);
			}
			DB::commit();
            $user_id_data 		= AdminLog::GetLoginAdminUserID();
			$user_name_data		= AdminLog::GetLoginAdminUserName();
            SaveAdminActionLog((new AdminLog)->actionCompanyEdit,$id,"Company Update","company_master",$user_id_data,$user_name_data);

			return $company;
		} catch (\Exception $er) {
			DB::rollback();
			return $er;
		}
	}

    /*
		use 	: Upload Company Branch Logo
		Author 	: KANAIYALAL CHENVA
		date	: 01-02-2022
	*/
	public static function CompnayUploadLogo($request)
	{
		if (isset($request->id) && !empty($request->id)) {
			$company = self::find($request->id);
			if (!empty($company)) {
				$storage_path = 'company/' . $request->id;
				if($request->hasFile('company_logo')) {
					// $company 		= self::find($request->id);
					$mediaObj			= new MediaMaster();
					$media_array_data 	= array('filename' => $request->file('company_logo'), 'company_id' => $company->id, "path" => $storage_path, "company_user_id" => 0);
					$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
					$company->update(['company_logo'=>$media_business_img->id]);
					return $company;
				}
			}
			return false;
		}
	}
}

<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\UserActivityMatrixMaster;
use App\Facades\LiveServices;
use DataTables;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class UserPriceMatrix extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'user_price_matrix';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;

	/*
	Use 	: User Price Matrix Data By Type
	Date 	: 21 April 2022
	Author 	: Hasmukhi
	*/
	public static function UserPriceMatrixDataByType($request,$user_type=COMPANY_USER_TYPE,$user_id=0) {
		$price_limit	= (isset($request->price_limit) && (!empty($request->price_limit)) ? $request->price_limit : "");
		$user_data 		= [];
		if($user_type == COMPANY_USER_TYPE) {
			$user_count = self::where('user_id',$user_id)->count();
			if($user_count > 0){
				$user_data = self::where('user_id',$user_id)->where('price_limit','>=',$price_limit)->first();
				if(empty($user_data)){
					$user_data = UserPriceMatrixReportingDetail::where('user_matrix_id',$user_id)->first();

				}
			}
		}
		return $user_data;
	}

	/*
	Use 	: User Parent level data with recusrion
	Date 	: 21 April 2022
	Author 	: Hasmukhi
	*/
	public static function getUserParentLevel($user_id) {
		$head_data = array();
		$user_data 		= UserPriceMatrixReportingDetail::select('reporting_user_id as reporting_to')
	   							->where('user_price_matrix_reporting_detail.user_id',$user_id)->get();
		foreach($user_data as $key=>$value) {
			$head_data[]	= self::getUserParentLevel($value->reporting_to);
	    	array_push ($head_data, $value->reporting_to);
		}
		array_push($head_data, $user_id);
	    return array_reverse(array_Filter($head_data));		
	}

	/*
	Use 	: User Price Matrix Data By Type
	Date 	: 21 April 2022
	Author 	: Hasmukhi
	*/
	public static function getUserPriceMatrixData($request,$user_type=COMPANY_USER_TYPE,$user_id=0) {
		$price_limit	= (isset($request->price_limit) && (!empty($request->price_limit)) ? $request->price_limit : "");
		$user_data 		= [];
		$data 			= [];
		$a_flag 		= 0;
		$v_flag 		= 0;
		$c_flag 		= 0;
		$cr_flag 		= 0;
		if($user_type == COMPANY_USER_TYPE) {
			$head_user_data 			= self::getUserParentLevel($user_id);
			if(!empty($head_user_data)){
				foreach($head_user_data as $key => $value){
					$user_data 			= self::where('user_id',$value)->first();
					$price_limit_data 	= (isset($user_data->price_limit) && (!empty($user_data->price_limit)) ? $user_data->price_limit : 0);
					$user_data_id 		= (isset($user_data->user_id) && (!empty($user_data->user_id)) ? $user_data->user_id : 0);
					if(!empty($user_data_id)){
						if($price_limit_data >= $price_limit){
							$user_id 		= $user_data_id;
							$a_flag 		= 1;
						} else {
							
							$user_data 		= UserPriceMatrixReportingDetail::where('user_matrix_id',$user_id)->first();
							$head_user_id 	= (isset($user_data->reporting_user_matrix_id ) && (!empty($user_data->reporting_user_matrix_id )) ? $user_data->reporting_user_matrix_id : 0);
							$user_id 		= (isset($user_data->user_matrix_id ) && (!empty($user_data->user_matrix_id )) ? $user_data->user_matrix_id : 0);
							$a_flag  		= 0;
							if(!$a_flag){
								$v_flag 	= 1;
							}
						}
						if(!empty($value)){
							if(is_array($value)){
								foreach($value as $i_key=>$i_value) {
									if(!empty($i_value)) {
										$user_data 			= self::where('user_id',$i_value)->first();
										$price_limit_data 	= (isset($user_data->price_limit) && (!empty($user_data->price_limit)) ? $user_data->price_limit : 0);

										$user_data_id 		= (isset($user_data->user_id) && (!empty($user_data->user_id)) ? $user_data->user_id : 0);
										if($price_limit_data >= $price_limit){
											$user_id 		= $user_data_id;
											$a_flag 		= 0;
											$v_flag 		= 1;
										} else {
											
											$user_data 		= UserPriceMatrixReportingDetail::where('user_matrix_id',$user_id)->first();
											$head_user_id 	= (isset($user_data->reporting_user_matrix_id ) && (!empty($user_data->reporting_user_matrix_id )) ? $user_data->reporting_user_matrix_id : 0);
											$user_id 		= (isset($user_data->user_matrix_id ) && (!empty($user_data->user_matrix_id )) ? $user_data->user_matrix_id : 0);
											$a_flag  		= 0;
											$v_flag  		= 0;
											if(!$a_flag || !$v_flag){
												$c_flag 	= 1;
											}
										}
										if(is_array($i_value)) {
											foreach($i_value as $j_key=>$j_value) {
												$user_data 			= self::where('user_id',$j_value)->first();
												$price_limit_data 	= (isset($user_data->price_limit) && (!empty($user_data->price_limit)) ? $user_data->price_limit : 0);
												// print_r($price_limit);
												// dd($price_limit_data);
												$user_data_id 		= (isset($user_data->user_id) && (!empty($user_data->user_id)) ? $user_data->user_id : 0);
												if($price_limit_data >= $price_limit){
													$user_id 		= $user_data_id;
													$a_flag 		= 0;
													$v_flag 		= 0;
													$c_flag 		= 1;
												} else {
													
													$user_data 		= UserPriceMatrixReportingDetail::where('user_matrix_id',$user_id)->first();
													$head_user_id 	= (isset($user_data->reporting_user_matrix_id ) && (!empty($user_data->reporting_user_matrix_id )) ? $user_data->reporting_user_matrix_id : 0);
													$user_id 		= (isset($user_data->user_matrix_id ) && (!empty($user_data->user_matrix_id )) ? $user_data->user_matrix_id : 0);
													$a_flag  		= 0;
													$v_flag  		= 0;
													$c_flag  		= 0;
													if(!$a_flag || !$c_flag){
														$cr_flag 	= 1;
													}
												}
											}
										}
									}
								}
							}
						}
					}
				}
			}
		}
		$data['approve_flag'] = $a_flag;
		$data['verify_flag'] = $v_flag;
		$data['check_flag'] = $c_flag;
		$data['create_flag'] = $cr_flag;
		/*$UserLevelData 	= CompanyUser::getUserLevelWiseData($user_id); */
		//dd($data);
		return $data;
	}


	/*
	Use 	: User Parent level data with recusrion
	Date 	: 10 May 2022
	Author 	: Axay Shah
	creater = 1
	checker = 2
	verifier = 3
	approval = 4
	*/
	public static function GetLevelWiseMatrixList($user_id,$price=0,$userType=COMPANY_USER_TYPE) {
		$GetLevelUserData 	= self::GetBotttomToTopLevelUser($user_id);
		$array 				= array();
		if(!empty($GetLevelUserData)){
			$i 				= 1;
			foreach($GetLevelUserData as $raw => $value){
				$tempArray 	= array();
				$CheckLimit = \DB::select("select count(0) as cnt from user_price_matrix where user_id = $value and (price_limit >= $price OR price_limit = 'NA')");
				if(!empty($CheckLimit) && $CheckLimit[0]->cnt > 0){
					$array[4] 		= $value;
					$array[1] 		= $user_id;
					if($i == 2){
						if(isset($array[2])){
							$array[3] =  $array[2];
							unset($array[2]);
						}
						
					}
					break;
				}else{
					$array[1] 		= $user_id;
					if(count($GetLevelUserData) >= 3){
						switch($i){
							case 1:
								$array[2] = $value; 
								break;
							case 2 : 
								$array[3] = $value; 
								break;
							case 3 : 
								$array[4] = $value; 
								break;
						}
						$i++;
					}else{
						$ParentExits = CompanyUser::where("companyuserid",$value)->value('reporting_to');
						if(!empty($ParentExits)){
							$array[1] 		= $user_id;
							// $array[2] 		= $value;
							$array[3] 		= $value;
						}else{
							$array[4] 		= $value;
						}
					}
				}
			}
		}else{
			$array[4] 		= $user_id;
		}
		return $array;
	}

	/*
	Use 	: User Parent level data with recusrion
	Date 	: 10 May 2022
	Author 	: Axay Shah
	*/
	public static function GetBotttomToTopLevelUser($user_id=0){
		$array 	= array();
		$i 		= true;
		while($i){
			$LoginUserData = CompanyUser::where("companyuserid",$user_id)->value('reporting_to');
			if(!empty($LoginUserData)){
				array_push($array,$LoginUserData);
				$user_id = $LoginUserData;
			}else{
				$i = false;
			}
		}
		return $array;
	}

	/*
	Use 	: User Capax User
	Date 	: 10 May 2022
	Author 	: Hasmukhi
	*/
	public static function GetTypeWisePriceMatrixUser($request="",$user_id=0,$cost_type=CAPEX_PARAMETER){
		$price 		= (isset($request->price) && (!empty($request->price)) ? $request->price : "");
		$CheckLimit = \DB::select("select count(0) as cnt from user_price_matrix where user_id = $user_id and procurement_type =".CAPEX_PARAMETER);
		$CapaxUserId= [];
		$CapaxUserPO= [];
		if(!empty($CheckLimit) && $CheckLimit[0]->cnt > 0){
			$CapaxUserPO= VendorPO::where('cost_type',CAPEX_PARAMETER)->pluck('created_by')->toArray();
			$CapaxUserId = self::where("user_id",$user_id)->value('user_id');
		}
		if(!empty($CapaxUserId)) {
			array_push($CapaxUserPO,$CapaxUserId);
		}
		return $CapaxUserPO;
	}

	/*
	Use 	: User Capax User Type
	Date 	: 10 May 2022
	Author 	: Hasmukhi
	*/
	public static function GetTypeWisePriceMatrixUserID($request="",$user_id=0,$cost_type=CAPEX_PARAMETER){
		$price 		= (isset($request->price) && (!empty($request->price)) ? $request->price : "");
		$CheckLimit = \DB::select("select count(0) as cnt from user_price_matrix where user_id = $user_id and procurement_type =".CAPEX_PARAMETER);
		$CapaxUserId= 0;
		$CapaxUserPO= [];
		if(!empty($CheckLimit) && $CheckLimit[0]->cnt > 0){
			$CapaxUserId = self::where("user_id",$user_id)->value('user_id');
		}
		return $CapaxUserId;
	}

	/*
	Use 	: User Parent level data with recusrion
	Date 	: 23 Jan 2023
	Author 	: Arun
	creater = 1
	checker = 2
	verifier = 3
	approval = 4
	*/
	public static function GetLevelWiseMatrixListName($user_id,$price=0,$cost_type=OPEX_PARAMETER,$is_invoice=0,$userType=COMPANY_USER_TYPE) {
		$GetLevelUserData 	= self::GetLevelWiseMatrixList($user_id,$price,$userType);
		if($is_invoice == 1 && $cost_type == CAPEX_PARAMETER){
			if(count($GetLevelUserData) == 2 && isset($GetLevelUserData[4])){
				$GetLevelUserData[3] = $GetLevelUserData[4];
				$GetLevelUserData[4] = CAPEX_USER_ID;
			} elseif(count($GetLevelUserData) > 2 && isset($GetLevelUserData[4])){
				$GetLevelUserData[4] = CAPEX_USER_ID;
			}
		}
		$array 				= array();
		if(!empty($GetLevelUserData)){
			ksort($GetLevelUserData);
			foreach($GetLevelUserData as $raw => $value){
				$user = array();
				$user['level'] = $raw;
				$user['name'] = CompanyUser::where("companyuserid",$value)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				array_push($array, $user);
			}
		}
		if($is_invoice == 0 && $cost_type == CAPEX_PARAMETER){
			if (!in_array(CAPEX_USER_ID, $GetLevelUserData)) {
				$user['level'] = 5;
				$user['name'] = CompanyUser::where("companyuserid",CAPEX_USER_ID)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
				array_push($array, $user);
			}
		}
		return $array;
	}
	/*
	Use 	: Matrix Query
	Date 	: 24/08/23
	Author 	: Hardik
	*/
	public static function getMatrixQuery($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$query 			= self::select('user_price_matrix.*','user_price_matrix.created_at as 
										created_date',
								DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS created_by_name"),
								DB::raw("CONCAT(UPDATER.firstname,' ',UPDATER.lastname) AS updated_by_name")
							)
							->leftjoin('company_user as CU','CU.companyuserid','user_price_matrix.user_id')
							->leftjoin('company_user as CREATER','CREATER.companyuserid','user_price_matrix.created_by')
							->leftjoin('company_user as UPDATER','UPDATER.companyuserid','user_price_matrix.updated_by');

		if(isset($request->empcode) && !empty($request->empcode)){
			$query->where('user_emp_code', 'LIKE', "%{$request->empcode}%");
		}
		if(isset($request->empname) && $request->empname!=''){
			$query->where(DB::raw('CONCAT(CU.firstname," ",CU.lastname)'), 'LIKE', "%{$request->empname}%");
		}
		if(isset($request->procurement_type) && $request->procurement_type!=''){
			$query->where('procurement_type', '=', $request->procurement_type);
		}
		return $query;
	}

	/*
	Use 	: Matrix List
	Date 	: 24/08/23
	Author 	: Hardik
	*/
	public static function getMatrixList($request,$user_id=0,$user_type=0,$count=0){
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);

		$data 			= self::getMatrixQuery($request,$user_id,$user_type)->orderBy('id','desc');

		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if($count == 0) {
				$data 	= $data->skip($start)->take($length)->get();
			} 
			$result  = 	$data;
		}
		return $result;
	}

	/*
	Use 	: Matrix List on Web
	Date 	: 24/08/23
	Author 	: Hardik
	*/
	public static function getMatrixListWeb($request,$user_id,$user_type){
		$data 			= self::getMatrixList($request,$user_id,$user_type);
		$totalRecord 	= self::getMatrixList($request,$user_id,$user_type,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord
			])
			->addIndexColumn()
			->addColumn('procurement_type',function($row) {
				$procurement_type 		= "-";
				if($row['procurement_type']==CAPEX_PARAMETER) {
					$procurement_type 	= 'CAPEX';
				} else if($row['procurement_type']==OPEX_PARAMETER) {
					$procurement_type 	= 'OPEX';
				}
				return $procurement_type;
			})
			->addColumn('action', function ($row) {
				$btn = '<button type="button" value="'.$row['id'].'" class="btn btn-icon btn-xs p-0 btn-edit btn-link"><i class="fa fa-edit"></i></button>';
				$btn .= '<button type="button" value=' . $row['id'] . ' class="btn btn-icon btn-xs btn-delete btn-link"><i class="fa fa-trash"></i></button>';
				return $btn;
			})
			->rawColumns(['procurement_type','action'])
			->make(true);
	}

	/*
	Use 	: Matrix List on Web
	Date 	: 24/08/23
	Author 	: Hardik
	*/
	public static function addMatrix($request){
		try {
			$userId     						= Auth()->guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$id                 				= (isset($request->id) && !empty($request->id)) ? $request->id : 0;
			$matrix 							= (!empty($id)) ? self::findOrFail($id) : new self;
			$user_id 							= (isset($request->user_id) && !empty($request->user_id)) ? $request->user_id : 0;
			$result 							= CompanyUser::where('companyuserid',$user_id)->first(['orange_hrms_code','firstname','lastname']);
			$matrix->user_id             	    = $user_id;
			$matrix->user_emp_code             	= (isset($result->orange_hrms_code) && !empty($result->orange_hrms_code))?$result->orange_hrms_code:'';
			$matrix->user_name             		= $result->firstname.' '.$result->lastname;
			$procurement_type 					= (isset($request->procurement_type) && !empty($request->procurement_type)) ? $request->procurement_type : 0;
			$matrix->procurement_type         	= $procurement_type;
			$matrix->price_limit           		= (isset($request->price_limit)) ? $request->price_limit : 'NA';
			if(!empty($id)) {
				$matrix->updated_by           	= $userId;
			} else {
				$matrix->created_by           	= $userId;
				$matrix->updated_by           	= $userId;
			}

			$result = self::checkRecord($user_id,$procurement_type,$id);
			if($result) {
				return 1;
			}

			if ($matrix->save()) {
				UserActivityMatrixMaster::updateUserActivityMatrix($user_id);
				$user_id_data 	= UserIdByUserType(COMPANY_USER_TYPE);
				$user_name_data	= UserNameByUserType(COMPANY_USER_TYPE);
				if(!empty($id)) {
					SaveCompanyActionLog((new CompanyLog)->actionMatrixUpdate, $id, "Matrix Updated", "user_price_matrix", $user_id_data, $user_name_data);
				} else {
					SaveCompanyActionLog((new CompanyLog)->actionMatrixCreate, $matrix->id, "Matrix Created", "user_price_matrix", $user_id_data, $user_name_data);
				}
				return ($matrix) ? $matrix : null;
			}
			return null;
		} catch (\Exception $e) {
			return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
		}
	}

	/*
	Use 	: Check Record
	Date 	: 25/08/23
	Author 	: Hardik
	*/
	public static function checkRecord($user_id,$procurement_type,$id=0) {
		$query = self::where(['user_id' => $user_id,'procurement_type' => $procurement_type]);

		if(!empty($id)) {
			$query = $query->where('id','!=',$id);
		}

		$count = $query->count();
		if($count > 0) {
			return true;
		}
		return false;
	}

	/*
	Use     :   Delete Matrix
	Author  :   Hardik
	Date    :   28/08/23
	*/
	public static function deleteMatrix($request)
	{
		$id     = (isset($request->id) && !empty($request->id)) ? $request->id : null;
		if ($id != null) {
			$status=self::where('id', $id)->update(['deleted_at' => date('Y-m-d H:i:s')]);
			if($status){
				$user_id_data 	= UserIdByUserType(COMPANY_USER_TYPE);
				$user_name_data	= UserNameByUserType(COMPANY_USER_TYPE);
				SaveCompanyActionLog((new CompanyLog)->actionMatrixDelete,$id,"Matrix Delete","company_log_action",$user_id_data,$user_name_data);
			}
			return $status;
		}
		return null;
	}
}

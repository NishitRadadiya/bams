<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\MediaMaster;
use App\Models\MasterCodes;
use Modules\Company\Entities\PettycashDetailMediaMaster;
use Modules\Company\Entities\PettycashDetailMaster;
use Modules\Admin\Entities\CompanyUser;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use Log;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class PettycashMaster extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'pettycash_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;
	public function getCreatedAtAttribute($date)
	{
		return date('Y-m-d H:i:s',strtotime($date));
	}
	public function getUpdatedAtAttribute($date)
	{
		 return date('Y-m-d H:i:s',strtotime($date));
	}

	public function GetPettyCashDetail()
    {
        return $this->hasMany(PettyCashDetailMaster::class,'record_id');
    }
	/*
    Use     : Save Petty cash master data
    Date    : 20/07/2023
    Author  : Axay Shah
    */
	public static function savePettyCash($data)
	{
		DB::beginTransaction();
		try {
			$record_id 			 = 0;
			$user 				 = Auth::guard(COMPANY_GUARD_WEB)->user();
			if(empty($user)) {
				$user 			 = Auth::guard(COMPANY_GUARD_API)->user();
			}
			$user_type 		= COMPANY_USER_TYPE;
			$user_id_data 	= UserIdByUserType($user_type);
			$user_name_data	= UserNameByUserType($user_type);

			$date = explode(' ',$data['expense_date']);
			$user_id 			 = $user->companyuserid;

			$add                 = (isset($data['id']) && $data['id'] > 0) ? self::where("id",$data['id'])->first() : new self;
			$add->start_date 	 = $date[0];
			$add->end_date 		 = (isset($date[2]) && !empty($date[2]))?$date[2]:$date[0];

			$add->status 	 	 	= 0;
			$add->is_checked 	 	= 0;
			$add->checked_by 	 	= 0;
			$add->checked_at 	 	= null;
			$add->is_verify 	 	= 0;
			$add->verify_by 	 	= 0;
			$add->verify_at 	 	= null;
			$add->is_approve 	 	= 0;
			$add->approved_by 	 	= 0;
			$add->approved_at 	 	= null;
			$add->reject_remark  	= '';
			$add->accounting_done	= 0;
			$add->accounting_by  	= 0;
			$add->accounting_at  	= null;
			$add->accounting_remark = '';
			$add->accounting_done	= 0;

			if(isset($data['id']) && empty($data['id'])) {
				$code_data 			 = MasterCodes::getMasterCode(MASTER_CODES_EXP);
				$identification_no 	 = $code_data->prefix.LeadingZero($code_data->code_value+1);
				$add->identification_no = $identification_no;

				MasterCodes::updateMasterCode(MASTER_CODES_EXP,($code_data->code_value+1));
			}

			$add->pettycash_date = date("Y-m-d");
			$add->created_by 	 = $user_id;
			if($add->save()){
				$record_id = $add->id;
				PettyCashDetailMaster::saveExpense($data,$record_id);
			}
			if(isset($data['id']) && empty($data['id'])) {
				SaveCompanyActionLog((new CompanyLog)->actionPettyCashStore,$user_id,"Pettycash Generated","pettycash_master",$user_id_data,$user_name_data);
			} else {
				SaveCompanyActionLog((new CompanyLog)->actionPettyCashUpdate,$user_id,"Pettycash Updated","pettycash_master",$user_id_data,$user_name_data);
			}
			DB::commit();
			$data = self::with('GetPettyCashDetail')->where('id',$record_id)->get();
			return $data;
		} catch (\Exception $er) {
			return $er;
		}
	}

	/*
    Use     : Get Petty Cash Details by ID
    Date    : 20/07/2023
    Author  : Axay Shah
    */
	public static function GetPettyCashDetailByID($user,$id,$web=0)
	{
		$user_id  		= GetLoginCompanyUserID();
		$group_id 		= (isset($user->user_type) && (!empty($user->user_type)) ? $user->user_type : 0);
		$user_type 		= COMPANY_USER_TYPE;
		try { 
			$total_amount 	= 0;
			$created_by 	= "";
			$created_by_name 	= "";
			$pettycash_date = "";
			$status 		= 0;
			$data = self::select(
				"pettycash_master.*",
				"pettycash_master.created_at as created_date",
				"pettycash_master.amount as total_amount",
				"pettycash_detail_master.*",
				"pettycash_detail_master.id as expense_details_id",
				"expense_master.expense_name",
				"CREATER.main_balance",
				DB::RAW("CONCAT(CREATER.firstname,' ',CREATER.lastname) as created_by_name"),
				DB::RAW("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) as approved_by_name"),
				DB::RAW("CONCAT(CHECKER.firstname,' ',CHECKER.lastname) as checked_by_name"),
				DB::RAW("CONCAT(VERIFIER.firstname,' ',VERIFIER.lastname) as verified_by_name"),
				DB::RAW("CONCAT(ACCOUNTER.firstname,' ',ACCOUNTER.lastname) as accounting_by_name")
			)
			->leftjoin("pettycash_detail_master","pettycash_master.id","=","pettycash_detail_master.record_id")
			->leftjoin("expense_master","pettycash_detail_master.expense_id","=","expense_master.expense_id")
			->leftjoin("company_user as CREATER","pettycash_master.created_by","=","CREATER.companyuserid")
			->leftjoin('company_user as CHECKER','pettycash_master.checked_by','CHECKER.companyuserid')
			->leftjoin('company_user as VERIFIER','pettycash_master.verify_by','VERIFIER.companyuserid')
			->leftjoin('company_user as APPROVER','pettycash_master.approved_by','APPROVER.companyuserid')
			->leftjoin('company_user as ACCOUNTER','pettycash_master.accounting_by','ACCOUNTER.companyuserid')
			->where("pettycash_master.id",$id)
			->get()->toArray();
			$status = '';
			$cost_type_user_id 		= UserPriceMatrix::GetTypeWisePriceMatrixUserID("",$user_id);
			$approve_flag 			= 0;
			$verify_flag 			= 0;
			$checked_flag 			= 0;
			$can_accounting 		= 0;
			$real_total_amount 		= 0;
			if(!empty($data)){
				$expenses = ExpenseMaster::get();
				foreach($data as $key => $value) {
					$status    = $value['status'];
					$media_ids = PettycashDetailMediaMaster::where("pettycash_detail_master_id",$value['expense_details_id'])->pluck("expense_docs")->toArray();
					$media 		= MediaMaster::select("server_name","image_path","mime_type")->whereIn("id",$media_ids)->get()->toArray();
					$expense_docs = [];
					foreach ($media_ids as $media_id) {
						$expense			= MediaMaster::getMediaFromStorageById($media_id);
						$expense_docs[]  	= $expense[0];
					}

					$real_total_amount 				+= $value['amount'];
					$data[$key]['media_data'] 		= $expense_docs;
					$data[$key]['created_by'] 		= $value['created_by'];
					$data[$key]['created_by_name'] 	= $value['created_by_name'];
					$data[$key]['checked_by'] 		= $value['checked_by'];
					$data[$key]['checked_by_name'] 	= $value['checked_by_name'];
					$data[$key]['verify_by'] 		= $value['verify_by'];
					$data[$key]['verified_by_name'] = $value['verified_by_name'];
					$data[$key]['pettycash_date'] 	= $value['pettycash_date'];
					if($web==1) {
						$data[$key]['expenses'] 	= $expenses;
					}
					$created_at 		= $value['created_date'];
					$created_by 		= $value['created_by'];
					$created_by_name 	= $value['created_by_name'];
					$is_approve 		= $value['is_approve'];
					$approved_at 		= $value['approved_at'];
					$approved_by 		= $value['approved_by'];
					$approved_by_name 	= $value['approved_by_name'];
					$is_checked 		= $value['is_checked'];
					$checked_at 		= $value['checked_at'];
					$checked_by 		= $value['checked_by'];
					$checked_by_name 	= $value['checked_by_name'];
					$is_verify 			= $value['is_verify'];
					$verify_at 			= $value['verify_at'];
					$verify_by 			= $value['verify_by'];
					$verified_by_name 	= $value['verified_by_name'];
					$accounting_at 		= $value['accounting_at'];
					$accounting_by 		= $value['accounting_by'];
					$accounting_by_name = $value['accounting_by_name'];
					$pettycash_date 	= $value['pettycash_date'];
					$accounting_done 	= $value['accounting_done'];
					$reject_remark 		= $value['reject_remark'];
					$accounting_remark 	= $value['accounting_remark'];
					$start_date 		= $value['start_date'];
					$end_date 			= $value['end_date'];
					$identification_no 	= $value['identification_no'];
					$total_amount 		= $value['total_amount'];
				}
			}

			$MatrixData = UserPriceMatrix::GetLevelWiseMatrixList($created_by,$total_amount);
			if(!empty($MatrixData)) {
				foreach($MatrixData as $mat_key => $mat_val) {
					if($data[0]['approved_by'] == 0 && isset($MatrixData[4]) && $user_id==$MatrixData[4]) {
						if(count($MatrixData) > 2 && $data[0]['verify_by'] > 0 && $data[0]['approved_by'] == 0){
							$approve_flag = 1;
						}elseif(count($MatrixData) <= 2 && $data[0]['approved_by'] == 0){
							$approve_flag = 1;
						}
					} else if($user_id == $cost_type_user_id && $data[0]['is_approve'] == 1 && !empty($data[0]['approved_by'])) {
						$approve_flag = 1;
					}
					if($data[0]['checked_by'] == 0 && isset($MatrixData[2]) && $user_id==$MatrixData[2] && count($MatrixData) > 2 && $data[0]['verify_by'] == 0 && $data[0]['approved_by'] == 0){
						$checked_flag = 1;
					}
					if($data[0]['verify_by'] == 0 && isset($MatrixData[3]) && $user_id==$MatrixData[3] && count($MatrixData) == 3 && $data[0]['approved_by'] == 0) {
						$verify_flag = 1;
					} else if($data[0]['verify_by'] == 0 && isset($MatrixData[3]) && $user_id==$MatrixData[3] && $data[0]['checked_by'] > 0 && count($MatrixData) > 2 && $data[0]['approved_by'] == 0){
						$verify_flag = 1;
					}
				}
			}

			if($user_type == COMPANY_USER_TYPE) {
				$approverMatrixNameData = UserPriceMatrix::GetLevelWiseMatrixListName($created_by,$total_amount,"");
				$approverMatrixData 	= array();
				foreach ($approverMatrixNameData as $matrix) {
					if($matrix['level'] == 1){
						$matrix['action_time'] 	= INDIAN_DATE_TIME($data[0]['created_at']);
						$matrix['time_diff'] 	= '';
						$matrix['status']		= IS_APPROVE;
						if (!empty($created_by)) {
							$matrix['name'] 		= CompanyUser::where('companyuserid',$created_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
						}
					} elseif ($matrix['level'] == 2) {
						$matrix['action_time'] 	= INDIAN_DATE_TIME($data[0]['checked_at']);
						$matrix['time_diff'] 	= DIFF_IN_DAYS($data[0]['created_at'],$data[0]['checked_at']);
						$matrix['status']		= $data[0]['is_checked'];
						if (!empty($checked_by)) {
							$matrix['name'] 		= CompanyUser::where('companyuserid',$checked_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
						}
					} elseif ($matrix['level'] == 3) {
						if((!isset($MatrixData[2]) || empty($MatrixData[2])) && !empty($checked_by)){
							$checkedArray['level']		= 2;
							$checkedArray['name']		= CompanyUser::where('companyuserid',$checked_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
							$checkedArray['action_time'] = INDIAN_DATE_TIME($data[0]['checked_at']);
							$checkedArray['time_diff'] 	= DIFF_IN_DAYS($data[0]['created_at'],$data[0]['checked_at']);
							$checkedArray['status']		= $data[0]['is_checked'];
							array_push($approverMatrixData,$checkedArray);
						}
						$matrix['action_time'] 	= INDIAN_DATE_TIME($data[0]['verify_at']);
						if(!empty($data[0]['checked_at'])){
							$matrix['time_diff'] 	= DIFF_IN_DAYS($data[0]['checked_at'],$data[0]['verify_at']);
						} else {
							$matrix['time_diff'] 	= DIFF_IN_DAYS($data[0]['created_at'],$data[0]['verify_at']);
						}
						if (!empty($verify_by)) {
							$matrix['name'] 		= CompanyUser::where('companyuserid',$verify_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
						}
						$matrix['status']		= $data[0]['is_verify'];
					} elseif ($matrix['level'] == 4) {
						if((!isset($MatrixData[3]) || empty($MatrixData[3])) && !empty($checked_by)){
							$checkedArray['level']		= 2;
							$checkedArray['name']		= CompanyUser::where('companyuserid',$checked_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
							$checkedArray['action_time'] = INDIAN_DATE_TIME($data[0]['checked_at']);
							$checkedArray['time_diff'] 	= DIFF_IN_DAYS($data[0]['created_at'],$data[0]['checked_at']);
							$checkedArray['status']		= $data[0]['is_checked'];
							array_push($approverMatrixData,$checkedArray);
						}
						if((!isset($MatrixData[3]) || empty($MatrixData[3])) && !empty($verify_by)) {
							$verifiedArray['level']		= 3;
							$verifiedArray['name']		= CompanyUser::where('companyuserid',$verify_by)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
							$verifiedArray['action_time'] = INDIAN_DATE_TIME($data[0]['checked_at']);
							if(!empty($data[0]['checked_at'])){
								$verifiedArray['time_diff'] 	= DIFF_IN_DAYS($data[0]['checked_at'],$data[0]['verify_at']);
							} else {
								$verifiedArray['time_diff'] 	= DIFF_IN_DAYS($data[0]['created_at'],$data[0]['verify_at']);
							}
							$verifiedArray['status']		= $data[0]['is_verify'];
							array_push($approverMatrixData,$verifiedArray);
						}
						$matrix['action_time'] 	= INDIAN_DATE_TIME($data[0]['approved_at']);
						if(!empty($data[0]['verify_at'])){
							$matrix['time_diff'] 	= DIFF_IN_DAYS($data[0]['verify_at'],$data[0]['approved_at']);
						} else {
							$matrix['time_diff'] 	= DIFF_IN_DAYS($data[0]['created_at'],$data[0]['approved_at']);
						}
						if(!empty($approved_by)) {
							$result = CompanyUser::where("companyuserid",$approved_by)->first([\DB::raw("CONCAT(firstname,' ',lastname) as name"),'assign_to']);
							$matrix['name']  		= $result->name;
							if(!empty($result->assign_to)) {
								$assigned_name  = CompanyUser::where("companyuserid",$result->assign_to)->value(\DB::raw("CONCAT(firstname,' ',lastname)"));
								$matrix['name'] = $result->name.' / '.$assigned_name;
							}
						}
						$matrix['time_diff'] 	= DIFF_IN_DAYS($data[0]['verify_at'],$data[0]['approved_at']);
						$matrix['status']		= $data[0]['is_approve'];
					}
					array_push($approverMatrixData, $matrix);
				}
				if ($data[0]['accounting_done'] == 2 || $data[0]['accounting_done'] == 1) {
					$AccountingArray['level']		= 7;
					$AccountingArray['action_time'] = INDIAN_DATE_TIME($data[0]['accounting_at']);
					$AccountingArray['time_diff'] 	= DIFF_IN_DAYS($data[0]['approved_at'],$data[0]['accounting_at']);
					$AccountingArray['status']		= $data[0]['accounting_done'];
					$AccountingArray['name']		= (!empty($accounting_by_name)) ? $accounting_by_name : ACCOUNTING_EMPTY_NAME;
					array_push($approverMatrixData, $AccountingArray);
				}
			}

			$isApproveRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnApprovePettycash,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;

			$isAccountingRight			= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnAccountPettycash,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;

			if($status == 1 && $accounting_done == 0 && $user_id!=$created_by && $isAccountingRight==1) {
				$can_accounting = 1;
			}

			$result['id'] 				= $id;
			$result['identification_no']= $identification_no;
			$result['total_amount'] 	= $total_amount;
			$result['status']  			= $status;
			$result['total_amount'] 	= $total_amount;
			$result['created_at'] 		= $created_at;
			$result['created_by'] 		= $created_by;
			$result['created_by_name'] 	= $created_by_name;
			$result['is_checked'] 		= $is_checked;
			$result['checked_at'] 		= $checked_at;
			$result['checked_by'] 		= $checked_by;
			$result['checked_by_name']  = $checked_by_name;
			$result['is_verify'] 		= $is_verify;
			$result['verify_at'] 		= $verify_at;
			$result['verify_by'] 		= $verify_by;
			$result['verified_by_name'] = $verified_by_name;
			$result['is_approve'] 		= $is_approve;
			$result['approved_at'] 		= $approved_at;
			$result['approved_by'] 		= $approved_by;
			$result['approved_by_name'] = $approved_by_name;
			$result['accounting_at'] 	= $accounting_at;
			$result['accounting_by'] 	= $accounting_by;
			$result['accounting_by_name']= $accounting_by_name;
			$result['pettycash_date'] 	= $pettycash_date;
			$result['start_date'] 		= date('Y-m-d', strtotime($start_date));
			$result['end_date'] 		= date('Y-m-d', strtotime($end_date));
			$result['accounting_done'] 	= $accounting_done;
			$result['isApproveRight']	= $isApproveRight;
			$result['isAccountingRight']= $isAccountingRight;
			$result['checked_flag']		= $checked_flag;
			$result['verify_flag']		= $verify_flag;
			$result['approve_flag']		= $approve_flag;
			$result['accounting_flag']	= $can_accounting;
			$result['reject_remark']	= $reject_remark;
			$result['accounting_remark']= $accounting_remark;
			$result['user_id'] 			= $user_id;
			$result['real_total_amount']= $real_total_amount;
			$result['data'] 			= $data;
			$result['approverMatrixData'] 	= $approverMatrixData;
			$result['approverMatrixCount'] 	= (isset($approverMatrixData) ? count($approverMatrixData):0);
			$result['turn_around_time'] 	= (!empty($data[0]['created_at']) && !empty($data[0]['approved_at'])) ? DIFF_IN_DAYS($data[0]['created_at'],$data[0]['approved_at']) : "";
			return $result;
		} catch (\Exception $er) {
			return $er;
		}
	}

	/*
    Use     : List Pettycash
    Date    : 18/07/2023
    Author  : Hardik
    */
	public static function ListPettycash($request,$user_id=0)
	{
		$user 				 = Auth::guard(COMPANY_GUARD_WEB)->user();
		if(empty($user)) {
			$user 			 = Auth::guard(COMPANY_GUARD_API)->user();
		}
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$group_id 		= (isset($user->user_type) && (!empty($user->user_type)) ? $user->user_type : 0);
		$expense_id 	= (isset($request->expense_id) && (!empty($request->expense_id)) ? $request->expense_id : 0);
		$keyword 		= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : 0);
		$web 			= (isset($request->web) && !empty($request->web)) ? $request->web : "";

		$isAccountingRight			= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnAccountPettycash,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;

		$isApproveRight	= (ValidateCompanyTransactionAccess((new CompanyTransaction)->TrnApprovePettycash,true,0,$group_id) == PERMISSION_ACCESS_CODE) ? true : false;

		$user_ids = CompanyUser::where("reporting_to",$user_id)->pluck('companyuserid')->toArray();
		array_push($user_ids,$user_id);

		$data = self::select('pettycash_master.*',
							'CREATER.pettycash_enable',
							DB::raw("CONCAT(CREATER.firstname,' ',CREATER.lastname) AS created_by_name"),
							DB::raw("CONCAT(APPROVER.firstname,' ',APPROVER.lastname) AS approved_by_name"),
							DB::raw("CONCAT(ACCOUNTER.firstname,' ',ACCOUNTER.lastname) AS accounting_by_name")
						)
						->leftjoin('company_user as CREATER','CREATER.companyuserid','pettycash_master.created_by')
						->leftjoin('company_user as APPROVER','APPROVER.companyuserid','pettycash_master.approved_by')
						->leftjoin('company_user as ACCOUNTER','ACCOUNTER.companyuserid','pettycash_master.accounting_by')
						->leftjoin('pettycash_detail_master as pdm','pdm.record_id','pettycash_master.id')
						->orderBy('pettycash_master.id','desc')
						->groupBy('pdm.record_id');
						if(!$isAccountingRight && !$isApproveRight) {
							$data->whereIn("pettycash_master.created_by", $user_ids);
						}


		if (!empty($start_date) && !empty($end_date)) {
			$data->whereBetween('pettycash_master.pettycash_date', [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$data->where('pettycash_master.pettycash_date', ">=", $start_date." 00:00:00")
				->where("pettycash_master.pettycash_date", "<=", $start_date." 23:59:59");
		} elseif (!empty($end_date)) {
			$data->where('pettycash_master.pettycash_date', ">=", $end_date." 00:00:00")
					->where("pettycash_master.pettycash_date", "<=", $end_date." 23:59:59");
		}

		if (isset($request->status) && $request->status != "") {
			$data->where(DB::raw("pettycash_master.status"),$request->status);
		}

		if (isset($request->created_by) && $request->created_by != "") {
			$data->where(DB::raw("CREATER.companyuserid"),$request->created_by);
		}

		if(!empty($expense_id)) {
			$data->where(DB::raw("pdm.expense_id"),$expense_id);
		}

		if (isset($request->identification_no) && $request->identification_no != "") {
			$data->where(DB::raw("pettycash_master.identification_no"),$request->identification_no);
		}

		if(!empty($keyword)) {
			$data->where(DB::raw("pdm.other_expense"),'LIKE',"%{$keyword}%");
		}

		if($web==1) {
			$result = $data->get();
			return $result;
		} else {
			return $data;
		}
	}

	/*
	use 	: API for Getall Pettycash
	Author 	: Hardik
	date	: 25/07/23
	*/
	public static function getAll($request,$paginate=false,$count=0) {
		$page 	= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 	= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$user_id 	= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);

		$data = self::ListPettycash($request,$user_id);
		
		$result = $data->paginate($limit);

		if(!empty($result)) {
			foreach($result as $key=>$value) {
				$result[$key]['can_edit'] 			   = (($value->status==0 || $value->status==2) && $value->pettycash_enable == 1 && $value->created_by == $user_id)?1:0;
				$result[$key]['get_petty_cash_detail'] = PettycashDetailMaster::where('record_id',$value->id)->get(); 
			}
		}
		return $result;
	}

	/*
    Use     : Pettycash Status
    Date    : 21/07/2023
    Author  : Hardik
    */
	public static function PettycashStatus($request)
	{
		$user_type  		= COMPANY_USER_TYPE;
		$user_id_data 		= UserIdByUserType($user_type);
		$user_name_data		= UserNameByUserType($user_type);
		$user 				= Auth::guard(COMPANY_GUARD_WEB)->user();
		if(empty($user)) {
			$user 			= Auth::guard(COMPANY_GUARD_API)->user();
		}
		$id 				= (isset($request->id)) ?  $request->id : -1;
		$check 				= (isset($request->check)) ?  $request->check : '';
		$verify 			= (isset($request->verify)) ?  $request->verify : '';
		$approve 			= (isset($request->approve)) ?  $request->approve : '';
		$account 			= (isset($request->account)) ?  $request->account : '';
		$status 			= (isset($request->status)) ?  $request->status : '';
		$user_id 			= (isset($request->user_id)) ?  $request->user_id : '';
		$remark 			= (isset($request->remark) && ($status==2 || $account==1)) ?  $request->remark : '';
		$amount 			= self::where("id",$id)->value('amount');
		$date 				= date('Y-m-d H:i:s');
		$reporting_to 		= $user->reporting_to;

		$notification_to_Array = [];
		if($status!='') {
			if(!empty($check)) {
				if($status==1) {
					self::where('id',$id)->update(['status' => 4, 'is_checked' => 1, 'checked_by' => $user_id_data, 'checked_at' => $date]);
					$title 	 = trans('message.PETTYCASH_CHECK');
					$message = trans('message.PETTYCASH_CHECK_MESSAGE',['NAME' => $user_name_data]);
					$notification_action_id = (new PushNotificationAction)->actionPettycashCheck;
					$notification_to_Array  = array($user_id,$reporting_to);
					$success_message 		= trans('message.PETTYCASH_CHECK_SUCCESS_MESSAGE');

					SaveCompanyActionLog((new CompanyLog)->actionPettyCashUpdateStatus,$user_id,"Pettycash Checked","pettycash_master",$user_id_data,$user_name_data);
				} else {
					self::where('id',$id)->update(['status' => $status, 'amount' => 0, 'is_checked' => 2, 'checked_by' => $user_id_data, 'checked_at' => $date, 'reject_remark' => $remark]);
					$title 	 = trans('message.PETTYCASH_REJECT');
					$message = trans('message.PETTYCASH_REJECT_MESSAGE',['NAME' => $user_name_data,'REMARK' => $remark]);
					$notification_action_id = (new PushNotificationAction)->actionPettycashReject;
				}
			} else if(!empty($verify)) {
				if($status==1) {
					self::where('id',$id)->update(['status' => 5, 'is_verify' => 1, 'verify_by' => $user_id_data, 'verify_at' => $date]);
					$title 	 = trans('message.PETTYCASH_VERIFY');
					$message = trans('message.PETTYCASH_VERIFY_MESSAGE',['NAME' => $user_name_data]);
					$notification_action_id = (new PushNotificationAction)->actionPettycashVerify;
					$notification_to_Array 	= array($user_id,$reporting_to);
					$success_message 		= trans('message.PETTYCASH_VERIFY_SUCCESS_MESSAGE');

					SaveCompanyActionLog((new CompanyLog)->actionPettyCashUpdateStatus,$user_id,"Pettycash Verified","pettycash_master",$user_id_data,$user_name_data);
				} else {
					self::where('id',$id)->update(['status' => $status, 'amount' => 0, 'is_verify' => 2, 'verify_by' => $user_id_data, 'verify_at' => $date, 'reject_remark' => $remark]);
					$title 	 = trans('message.PETTYCASH_REJECT');
					$message = trans('message.PETTYCASH_REJECT_MESSAGE',['NAME' => $user_name_data,'REMARK' => $remark]);
					$notification_action_id = (new PushNotificationAction)->actionPettycashReject;
				}
			} else if(!empty($approve)) {
				if($status==1) {
					self::where('id',$id)->update(['status' => $status, 'is_approve' => 1, 'approved_by' => $user_id_data, 'approved_at' => $date]);
					$title 	 = trans('message.PETTYCASH_APPROVE');
					$message = trans('message.PETTYCASH_APPROVE_MESSAGE',['NAME' => $user_name_data]);
					$notification_action_id = (new PushNotificationAction)->actionPettycashApprove;
					$success_message 		= trans('message.PETTYCASH_APPROVE_SUCCESS_MESSAGE');

					SaveCompanyActionLog((new CompanyLog)->actionPettyCashUpdateStatus,$user_id,"Pettycash Approved","pettycash_master",$user_id_data,$user_name_data);
				} else {
					self::where('id',$id)->update(['status' => $status, 'amount' => 0, 'is_approve' => 2, 'approved_by' => $user_id_data, 'approved_at' => $date, 'reject_remark' => $remark]);
					$title 	 = trans('message.PETTYCASH_REJECT');
					$message = trans('message.PETTYCASH_REJECT_MESSAGE',['NAME' => $user_name_data,'REMARK' => $remark]);
					$notification_action_id = (new PushNotificationAction)->actionPettycashReject;
				}
			} else if(!empty($account)) {
				if($status==1) {
					self::where('id',$id)->update(['accounting_by' => $user_id_data,'accounting_at' => $date, 'accounting_remark' => $remark, 'accounting_done' => $status]);
					$title 	 = trans('message.PETTYCASH_ACCOUNING_APPROVE');
					$message = trans('message.PETTYCASH_ACCOUNING_APPROVE_MESSAGE',['NAME' => $user_name_data,'REMARK' => $remark]);
					$notification_action_id = (new PushNotificationAction)->actionPettycashAccountingApprove;
					$success_message 		= trans('message.PETTYCASH_ACCOUNING_SUCCESS_MESSAGE');

					SaveCompanyActionLog((new CompanyLog)->actionPettyCashUpdateStatus,$user_id,"Pettycash Accounting","pettycash_master",$user_id_data,$user_name_data);
				} else {
					self::where('id',$id)->update(['status' => $status, 'amount' => 0, 'accounting_by' => $user_id_data, 'accounting_at' => $date, 'accounting_done' => $status, 'reject_remark' => $remark]);
					$title 	 = trans('message.PETTYCASH_REJECT');
					$message = trans('message.PETTYCASH_REJECT_MESSAGE',['NAME' => $user_name_data,'REMARK' => $remark]);
					$notification_action_id = (new PushNotificationAction)->actionPettycashReject;
				}
			}

			if($status==2) {
				$success_message = trans('message.PETTYCASH_REJECT_SUCCESS_MESSAGE');
				SaveCompanyActionLog((new CompanyLog)->actionPettyCashUpdateStatus,$user_id,"Pettycash Rejected","pettycash_master",$user_id_data,$user_name_data);
			}

			$customData 			= array("id" => $id,"status"=>$status);
			if(!empty($notification_to_Array)) {
				foreach ($notification_to_Array as $value) {
					PushNotification::sendPushNotificationToUser($user_id_data,$value,$user_type,$user_type,$id,$notification_action_id,"pettycash_master",$title,$message,$customData);
				}
			} else {
				PushNotification::sendPushNotificationToUser($user_id_data,$user_id,$user_type,$user_type,$id,$notification_action_id,"pettycash_master",$title,$message,$customData);
			}
		}
		$result 				 = self::where('id',$id)->first();
		$result->success_message = $success_message;
		return $result;
	}
}
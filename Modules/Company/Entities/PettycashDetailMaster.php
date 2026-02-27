<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\MediaMaster;
use Modules\Company\Entities\PettycashDetailMediaMaster;
use Modules\Company\Entities\PettycashMaster;
use Modules\Admin\Entities\CompanyUser;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use Log;
use File;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class PettycashDetailMaster extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'pettycash_detail_master';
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
	public function GetPettyCashMediaDetail()
    {
        return $this->hasMany(PettycashDetailMediaMaster::class,'pettycash_detail_master_id');
    }

	/*
    Use     : User Save Expense
    Date    : 14/07/2023
    Author  : Hardik
    */
	public static function saveExpense($data,$record_id=0)
	{
		try { 
			$user_type          = COMPANY_USER_TYPE;
			$user_id_data 		= UserIdByUserType($user_type);
			$user_name_data		= UserNameByUserType($user_type);
			$user 				= Auth::guard(COMPANY_GUARD_WEB)->user();
			if(empty($user)) {
				$user 			 = Auth::guard(COMPANY_GUARD_API)->user();
			}
			$company_id 		= $user->company_id;
			$user_id 			= $user->companyuserid;
			$reporting_to 		= $user->reporting_to;
			$amount 			= 0;
			$totalExpenseAmt 	= 0;
			foreach ($data['item'] as $key=>$value) {
				$differenceAmount = 0;
				$newAmount 	 = (isset($value['amount']) && !empty($value['amount']))?$value['amount']:'';
				$id 		 = (isset($value['id']) && $value['id'] > 0) ? $value['id'] : 0;
				$expense_id  = (isset($value['expense_id']) && $value['expense_id'] > 0) ? $value['expense_id'] : 0;
				$mainBalance = CompanyUser::where("companyuserid",$user_id)->value("main_balance");
				if($id > 0){
					$expense 				= self::find($id);
					if($expense){
						$oldAmount 			= $expense->amount;
						$differenceAmount 	= $newAmount - $oldAmount;
						$mainBalance 		= $mainBalance - $differenceAmount;
						CompanyUser::where("companyuserid",$user_id)->update(array("main_balance"=>$mainBalance));
						$expense->record_id  	= $record_id;
						$expense->expense_id  	= $expense_id;
						$expense->other_expense = (isset($value['expense']) && !empty($value['expense']))?$value['expense']:'';
						$expense->amount  		= $newAmount;
						$expense->updated_by  	= $user_id_data;
						if($expense->save()){
							if(isset($value['expense_docs']) && !empty($value['expense_docs'])) {
								PettycashDetailMediaMaster::saveMedia($data,$value['expense_docs'],$id,$user_id_data,$company_id);
							}
						}
					}
				}else{
					$expense 				= new self;
					$expense->record_id  	= $record_id;
					$expense->expense_id  	= $expense_id;
					$expense->other_expense = (isset($value['expense']) && !empty($value['expense']))?$value['expense']:'';
					$expense->amount  		= $newAmount;
					$expense->created_by  	= $user_id_data;
					$expense->updated_by  	= $user_id_data;
					if($expense->save()) {
						$mainBalance 		= $mainBalance - $newAmount;
						CompanyUser::where("companyuserid",$user_id)->update(array("main_balance"=>$mainBalance));
						$pettycash_detail_master_id = $expense->id;
						if(isset($value['expense_docs']) && !empty($value['expense_docs'])) {
							PettycashDetailMediaMaster::saveMedia($data,$value['expense_docs'],$pettycash_detail_master_id,$user_id_data,$company_id);
						}
					}
				}
				$totalExpenseAmt += $newAmount; 
			}
			PettyCashMaster::where("id",$record_id)->update(array("amount" => $totalExpenseAmt));
			$title 	 				= trans('message.NEW_EXPENSE_TITLE');
			$message 				= trans('message.NEW_EXPENSE_MESSAGE',['NAME' => $user_name_data]);
			$notification_action_id = (new PushNotificationAction)->actionPettycashCreate;
			$customData 			= array("id" => $record_id,"status"=>$notification_action_id);
			PushNotification::sendPushNotificationToUser($user_id,$reporting_to,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$record_id,$notification_action_id,"pettycash_master",$title,$message,$customData);
			return true;
		} catch (\Exception $er) {
			\Log::info($er->getMessage()." ".$er->getLine());
			return $er;
		}
	}
	/*
    Use     : User Delete Expense
    Date    : 03/08/2023
    Author  : Hardik
    */
	public static function deleteExpense($id=0)
	{
		try {
			$user = Auth::guard(COMPANY_GUARD_WEB)->user();
			if(empty($user)) {
				$user = Auth::guard(COMPANY_GUARD_API)->user();
			}
			$user_id 		= $user->companyuserid;
			$result 		= self::where('id',$id)->first(['amount','record_id']);
			$record_id 		= $result->record_id;
			$pettycash 		= PettyCashMaster::where('id',$record_id)->first(['amount','status']);
			$main_balance 	= CompanyUser::where("companyuserid",$user_id)->value("main_balance");
			if(isset($result->amount)) {
				$amount 		= $result->amount;
				$main_amount 	= $main_balance + $amount;
				CompanyUser::where("companyuserid",$user_id)->update(array("main_balance"=>$main_amount));
				$pamount = $pettycash->amount - $amount;
				PettyCashMaster::where('id',$record_id)->update(array("amount"=>$pamount));
			}
			$docs 			= PettycashDetailMediaMaster::where('pettycash_detail_master_id',$id)->pluck("expense_docs")->toArray();
			MediaMaster::whereIn('id',$docs)->delete();
			$storage_path 	= 'pettycash/'.$id;
			File::deleteDirectory(storage_path('app/public/'.$storage_path));
			PettycashDetailMediaMaster::where('pettycash_detail_master_id',$id)->delete();
			self::where('id',$id)->delete();
			return true;
		} catch (\Exception $er) {
			\Log::info($er->getMessage()." ".$er->getLine());
			return $er;
		}
	}
}
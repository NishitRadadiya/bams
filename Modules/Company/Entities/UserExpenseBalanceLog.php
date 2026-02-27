<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\Entities\StateMaster;
use App\Models\MediaMaster;
use App\Models\MasterCodes;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\RequisitionItemDetail;
use Modules\Company\Entities\RequisitionVendorDetail;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\QuotationMediaMaster;
use Modules\Company\Entities\PettycashDetailMediaMaster;
use Modules\Company\Entities\PettycashDetailMaster;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\CompanyUser;
use App\Facades\LiveServices;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use App\Classes\SendSMS;
use App\Models\SendSMSAction;
use DataTables;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class UserExpenseBalanceLog extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'user_expense_balance_log';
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

	/*
	Use		: Update User Balance
	Date	: 26/07/23
	Author	: Hardik
	*/
	public static function updateBalance($request)
	{
		DB::beginTransaction();
		try { 
			$user_type          	= COMPANY_USER_TYPE;
			$user_id_data 			= UserIdByUserType($user_type);
			$user_name_data			= UserNameByUserType($user_type);
			$main_balance           = (isset($request->main_balance) && (!empty($request->main_balance)) ? $request->main_balance  : 0);
			$update_balance         = (isset($request->update_balance) && (!empty($request->update_balance)) ? $request->update_balance  : 0);
			$max_limit         		= (isset($request->max_limit) && (!empty($request->max_limit)) ? $request->max_limit  : 0);
			$payment_method         = (isset($request->payment_method) && (!empty($request->payment_method)) ? $request->payment_method  : '');
			$reference_no           = (isset($request->reference_no) && (!empty($request->reference_no)) ? $request->reference_no  : '-');
			$user_id 			    = (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id  : 0);
			$company_id			    = 1;

			$data = PettycashMaster::where('created_by',$user_id);

			$data->where(function($query) {
				$query->where('status','!=',1);
				$query->Orwhere('accounting_done','!=',1);
			});

			$pettycash_balance = $data->pluck('amount')->toArray();

			$total_pettycash_balance = array_sum($pettycash_balance);

			$total_balance = $main_balance;
			if($total_pettycash_balance > 0) {
				if($main_balance > 0) {
					$total_balance  =  $main_balance + $total_pettycash_balance;
					$totalAccountBalance = $total_balance + $update_balance;
				} else {
					$totalAccountBalance = $update_balance;
				}
			} else {
				$accountBalance =  $main_balance + $update_balance;
				$totalAccountBalance = $total_balance + $update_balance;
			}

			if($totalAccountBalance > $max_limit) {
				return 0;
			}

			$accountBalance =  $main_balance + $update_balance;

			$userBalance            = new self;

			$userBalance->user_id 			=  $user_id;
			$userBalance->amount 			=  $update_balance;
			$userBalance->payment_method 	=  $payment_method;
			$userBalance->reference_no 		=  $reference_no;
			$userBalance->created_by 		=  $user_id_data;
			$userBalance->updated_by 		=  $user_id_data;
			$userBalance->document_docs 	=  null;

			if($request->hasFile('doc')) {
				$id 		 		= $user_id;
				$storage_path 		= 'account/'.$id;
				$mediaObj			= new MediaMaster();
				$media_array_data 	= array('filename' => $request->file('doc'), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $user_id_data);
				$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
				$userBalance->document_docs = $media_business_img->id;
			}

			if($userBalance->save()) {
				CompanyUser::where('companyuserid',$user_id)->update(['main_balance' => $accountBalance]);
				SaveCompanyActionLog((new CompanyLog)->actionCompanyUserBalanceAdd,$user_id,"Balance Added","user_expense_balance_log",$user_id_data,$user_name_data);
				$title 	 = trans('message.TOPUP_ADD');
				$message = trans('message.TOPUP_ADD_MESSAGE',['NAME' => $user_name_data,'AMOUNT' => $update_balance]);
				$notification_action_id = (new PushNotificationAction)->actionPettycashBalanceUpdate;
				PushNotification::sendPushNotificationToUser($user_id_data,$user_id,COMPANY_USER_TYPE,COMPANY_USER_TYPE,$userBalance->id,$notification_action_id,"user_expense_balance_log",$title,$message,'');
				DB::commit();
				return true;
			}
		} catch (\Exception $er) {
			return $er;
		}
	}

	public static function getBalanceListQuery($request) {
		$table			= new self;
		$table			= $table->getTable();
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : 0);
		$query			= self::select("$table.*",
								DB::RAW("CONCAT(CREATER.firstname,' ',CREATER.lastname) as created_by_name"),
								DB::RAW("CONCAT(company_user.firstname,' ',company_user.lastname) as username")
							)
						->leftJoin("company_user as CREATER","$table.created_by","=","CREATER.companyuserid")
						->leftJoin("company_user","$table.user_id","=","company_user.companyuserid")
						->where('user_id',$user_id);

		if (isset($request->payment_method) && !empty($request->payment_method)) {
			$query->where("$table.payment_method","=",$request->payment_method);
		}
		if (isset($request->reference_no) && !empty($request->reference_no)) {
			$query->where("$table.reference_no","LIKE","%".$request->reference_no."%");
		}
		return $query;
	}

	public static function getAll($request,$paginate=false,$count=0) {
		$page 	= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 	= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		
		$data = self::getBalanceListQuery($request);

		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->get()->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if($count == 0) {
				$data 	= $data->skip($start)->take($length);
			}
			if($paginate){
				$result = $data->paginate($limit);
			} else {
				$result = $data->get();
			}

			if(!empty($result)) {
				foreach($result as $key=>$value) {
					$media = MediaMaster::getMediaFromStorageById($value->document_docs);
					$result[$key]['image_url'] = $media[0]['url'];
				}
			}
		}
		return $result;
	}

	/*
	Use		: Update User Balance
	Date	: 26/07/23
	Author	: Hardik
	*/
	public static function getBalanceWeb($request,$paginate=false)
	{
		$data 			= self::getAll($request,$paginate);
		$totalRecord 	= self::getAll($request,$paginate,1);
		$start 			= ($request->start) ? $request->start : 0;
		return  DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord
			])
			->addIndexColumn('id')
			->editColumn('payment_method',function($row) {
				$payment_method = "-";
				if(isset($row['payment_method'])) {
					if ($row['payment_method'] == 15001) {
						$payment_method  = 'CASH';
					} else if($row['payment_method'] == 15002) {
						$payment_method  = 'CHEQUE';
					} else if($row['payment_method'] == 15003) {
						$payment_method  = 'NEFT';
					} else if($row['payment_method'] == 15004) {
						$payment_method  = 'RTGS';
					}
				}
				return $payment_method;
			})->editColumn('image_url',function($row) {
				$link = '';
				if(isset($row->image_url) && !empty($row->image_url)) {
					$link = '<a href="'.$row->image_url.'" target="_blank"><i class="fa fa-file" aria-hidden="true" ></i></a>';
				}
				return $link;
			})
			->rawColumns(['payment_method','image_url'])
			->make(true);
	}
}
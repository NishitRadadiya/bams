<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\UserActivityMatrixMaster;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorPOInvoiceMaster;
class InsertInvoiceUserActivity extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'InsertInvoiceUserActivity';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'insert invoice user activity for exiting po';

	/**
	 * Create a new command instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Execute the console command.
	 *
	 * @return mixed
	 */
	public function handle()
	{
		ini_set('max_execution_time', 1000);
		echo "\r\n--StartTime::".date("Y-m-d H:i:s")."--\r\n";
		$invoice_data 		= VendorPOInvoiceMaster::whereNotIn("status",array(2,1))->get();
		if(!empty($invoice_data)){
			foreach($invoice_data as $post){
				$invoice_id = $post->id;
				$inv 		= UserActivityMatrixMaster::where("record_id",$invoice_id)->first();
				if(!$inv){
					$invoice_id = $post->id;
					$po_id   	= $post->po_id;
					$userid  	= $post->created_by;
					$userType 	= $post->created_by_type;
					$net_amount = $post->net_amount;
					$stage 		= $post->stage;
					$status 	= $post->status;
					$is_approve = $post->is_approve;
					$is_verify 	= $post->is_verify;
					$is_checked = $post->is_checked;
					$is_audited = $post->is_audited;
					if($userType == VENDOR_GUARD_WEB || $userType == VENDOR_GUARD_API){
						$userid = VendorPO::where("id",$po_id)->value("created_by");
					}
					$data  = UserPriceMatrix::GetLevelWiseMatrixList($userid,$net_amount);

					if(!empty($data)){
						ksort($data);

						foreach($data as $key =>$value){
							if($status != 2 && $is_approve != 2 && $is_verify != 2 && $is_checked != 2 && $is_audited != 2)
							{
								if($is_approve != 1 && $is_verify != 1 && $is_checked != 1 && $is_audited != 1){
									$nextapprover = CompanyUser::where('companyuserid',$userid)->value("companyuserid");
								} elseif ($is_approve != 1 && $is_verify != 1 && $is_checked != 1 && $is_audited == 1) {
									if(count($data) > 2 && isset($data[2]) && !empty($data[2]) && $data[2] > 0 && $is_checked != 1){
										$nextapprover = CompanyUser::where('companyuserid',$data[2])->value("companyuserid");
									}elseif (isset($data[3]) && !empty($data[3]) && $data[3] > 0 && $is_verify != 1){
										$nextapprover = CompanyUser::where('companyuserid',$data[3])->value("companyuserid");
									} else {
										$nextapprover = CompanyUser::where('companyuserid',$data[4])->value("companyuserid");
									}
								} elseif ($is_approve != 1 && $is_verify != 1 && $is_checked == 1 && isset($data[3]) && !empty($data[3]) && $data[3] > 0) {
									$nextapprover = CompanyUser::where('companyuserid',$data[3])->value("companyuserid");
								} elseif ($is_approve != 1 && $is_verify == 1 && isset($data[4]) && !empty($data[4]) && $data[4] > 0) {
									$nextapprover = CompanyUser::where('companyuserid',$data[4])->value("companyuserid");
								}
							}
							if($value == $nextapprover){
								$current_active = 1;
								$activity 		= 0;
								$stage 			= $key;	
							}else{
								$current_active = 0;
								$activity = ($stage > 0 && $stage < $key) ? 0 : 1;
							}
							UserActivityMatrixMaster::AddActivityMatrix(2,$invoice_id,$value,$key,0,$current_active);
						}
						if($post->cost_type == CAPEX_PARAMETER){
							UserActivityMatrixMaster::AddActivityMatrix(2,$invoice_id,CAPEX_USER_ID,5,0,0);
					   	}
					}
				}
			}
		}
		echo "\r\n--EndTime::".date("Y-m-d H:i:s")."--\r\n";
	}
}
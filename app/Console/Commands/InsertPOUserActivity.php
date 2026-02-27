<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\UserActivityMatrixMaster;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Admin\Entities\CompanyUser;
class InsertPOUserActivity extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'InsertPOUserActivity';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'insert po user activity for exiting po';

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
		$po_data 		= VendorPO::whereNotIn("status",array(1,2,3))->where("po_expiry",">=",date("Y-m-d"))->get();
		if(!empty($po_data)){
			foreach($po_data as $po){
				$id 				= $po->id;
				$net_amount 		= $po->net_amount;
				$status 			= $po->status;
				$cost_type 			= $po->cost_type;
				$created_by 		= $po->created_by;
				$stage 				= $po->stage;
				$is_approve 		= $po->is_approve;
				$is_verify 			= $po->is_verify;
				$is_checked 		= $po->is_checked;
				$is_capex_approve 	= $po->is_capex_approve;
				$i 					= 0;
				$stage 				= 0;
				$exits 				= UserActivityMatrixMaster::where("record_id",$id)->where("record_type",1)->first();
				if(!$exits){
					$data       	= UserPriceMatrix::GetLevelWiseMatrixList($created_by,$net_amount);
					if(!empty($data)){
						ksort($data);
						foreach($data as $key =>$value){
							if($status != 2 && $is_approve != 2 && $is_verify != 2 && $is_checked != 2){
								if($is_approve != 1 && $is_verify != 1 && $is_checked != 1){
									if(isset($data[2]) && $data[2] > 0){
										$nextapprover = CompanyUser::where('companyuserid',$data[2])->value("companyuserid");
									} elseif (isset($data[3]) && $data[3] > 0) {
										$nextapprover = CompanyUser::where('companyuserid',$data[3])->value("companyuserid");
									} elseif (isset($data[4]) && $data[4] > 0) {
										$nextapprover = CompanyUser::where('companyuserid',$data[4])->value("companyuserid");
									}
								} elseif ($is_approve != 1 && $is_verify != 1 && $is_checked == 1) {
									if(isset($data[3]) && $data[3] > 0){
										$nextapprover = CompanyUser::where('companyuserid',$data[3])->value("companyuserid");
									}
								} elseif ($is_approve != 1 && $is_verify == 1) {
									if(isset($data[4]) && $data[4] > 0){
										$nextapprover = CompanyUser::where('companyuserid',$data[4])->value("companyuserid");
									}
								} elseif ($is_approve == 1) {
									if($cost_type == CAPEX_PARAMETER && $is_capex_approve != 1){
										$nextapprover = CompanyUser::where('companyuserid',CAPEX_USER_ID)->value("companyuserid");
									}
								}
						}
						if($value != $created_by){
							$activity 		= 1;
							if($value == $nextapprover){
								$current_active = 1;
								$activity 		= 0;
								$stage 			= $key;	
							}else{
								$current_active = 0;
								$activity = ($stage > 0 && $stage < $key) ? 0 : 1;
							}
							UserActivityMatrixMaster::AddActivityMatrix(1,$id,$value,$key,$activity,$current_active);
							$i++;
							}
						}
						if($cost_type == CAPEX_PARAMETER){
							UserActivityMatrixMaster::AddActivityMatrix(1,$id,CAPEX_USER_ID,5,0,0);
					   	}
					}
				}
			}
		}
		echo "\r\n--EndTime::".date("Y-m-d H:i:s")."--\r\n";
	}
}
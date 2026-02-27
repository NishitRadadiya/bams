<?php

namespace App\Observers;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\UserActivityMatrixMaster;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Admin\Entities\CompanyUser;
use Auth;
class VendorInvoiceUserMatrixObserver
{
	/*
	Use     :  Store matrix of user invoice
	Author  :  Axay Shah
	Date    :  10/02/2023
	*/
	public function saved(VendorPOInvoiceMaster $post){
	   /*$request = request()->all();
	   $po_id   = $post->po_id;
	   $userid  = $post->created_by;
	   if(\Auth::guard(VENDOR_GUARD_WEB)->check() || \Auth::guard(VENDOR_GUARD_API)->check()){
			$userid = VendorPO::where("id",$po_id)->value("created_by");
	   }
	   UserActivityMatrixMaster::where("record_id",$post->id)->where("record_type",USER_ACTIVITY_MATRIX_INVOICE)->delete();
	   $net_amount  = (isset($request['item']) && !empty($request['item'])) ? array_sum(array_column($request['item'], 'net')) : array();
	   $data        = UserPriceMatrix::GetLevelWiseMatrixList($userid,$net_amount);
	   $i 			= 0;
		if(!empty($data)){
			ksort($data);
			foreach($data as $key =>$value){
				$current_active = ($i == 0) ? 1 : 0; 
				UserActivityMatrixMaster::AddActivityMatrix(2,$post->id,$value,$key,0,$current_active);
				$i++;
			}
	   	}
	   if($post->cost_type == CAPEX_PARAMETER){
			UserActivityMatrixMaster::AddActivityMatrix(2,$post->id,CAPEX_USER_ID,5,0,0);
	   }*/
	}
}

<?php

namespace App\Observers;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\UserActivityMatrixMaster;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Admin\Entities\CompanyUser;
class VendorPoUserMatrixObserver
{
	/*
	Use     :  Store matrix of user po
	Author  :  Axay Shah
	Date    :  10/02/2023
	*/
	public function saved(VendorPO $post){
	   // 	$request     	= request()->all();
	   // 	$quotation_id  	= (isset($request['quotation_id']) && !empty($request['quotation_id'])) ? $request['quotation_id']:"";
	   // 	$item  	= (isset($request['item']) && !empty($request['item'])) ? $request["item"] : array();
	   // 	$net_amount = 0;
	   // 	if(!empty($quotation_id)){
	   // 		$item 		= json_decode($item,true);
	   // 		$net_amount = array_sum(array_column($item, 'net'));
	   // 	}else{
	   // 		$item  	= (isset($request['item']) && !empty($request['item'])) ? $request["item"] : array();
	   // 		$net_amount  	= (isset($item['item']) && !empty($item['item'])) ? array_sum(array_column($item, 'net')) : array();
	   // 	}
	   // 	$data        	= UserPriceMatrix::GetLevelWiseMatrixList($post->created_by,$net_amount);
	 // 	$i 				= 0;
	  // 	if(!empty($data)){
	// 		ksort($data);
	// 		foreach($data as $key =>$value){
	// 			if($value != $post->created_by){
	// 				$current_active = ($i == 0) ? 1 : 0; 
	// 				UserActivityMatrixMaster::AddActivityMatrix(1,$post->id,$value,$key,0,$current_active);
	// 				$i++;
	// 			}
	// 		}
	   // }
	   // if($post->cost_type == CAPEX_PARAMETER){
	// 		UserActivityMatrixMaster::AddActivityMatrix(1,$post->id,CAPEX_USER_ID,5,0,0);
	   // }
	}
}

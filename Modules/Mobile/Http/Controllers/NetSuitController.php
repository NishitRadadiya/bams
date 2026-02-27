<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Validator;
use Modules\Company\Entities\NetSuitVendorBalanceMaster;

class NetSuitController extends Controller
{
	/*
	Use 	: Group of form
	Date 	: 19 Oct 2021
	Author 	: Hasmukhi
	*/
	public function AddVendorBalanceData(Request $request){
		$data 		= [];
		$msg 		= trans('message.RECORD_INSERTED');
		try {
			$data 	= NetSuitVendorBalanceMaster::saveData($request);
			if(empty($data)){
				$msg = trans('message.RECORD_NOT_FOUND');
			}
			return sendResponse($data,$msg);
		}
		catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}
	}	

	
}

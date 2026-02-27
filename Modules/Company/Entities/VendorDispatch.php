<?php 

namespace Modules\Company\Entities;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Carbon\Carbon;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class VendorDispatch extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'vendor_dispatch_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= true;

	/*
	use 	: Store Dispatch Data
	Author 	: Arun Baghel
	date	: 05-05-2023
	*/
	public static function createDispatch($request,$invoice_id=0,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		try {
			$dispatchData 				= (isset($request->dispatchData) && (!empty($request->dispatchData)) ? $request->dispatchData : "");
			$po_id 				= (isset($request->po_id) && (!empty($request->po_id)) ? $request->po_id : 0);
			$lr_record_id 			= (isset($request->lr_record_id) && (!empty($request->lr_record_id)) ? $request->lr_record_id : 0);
			if(!is_array($dispatchData)){
				$dispatchData 		= json_decode($dispatchData,true);
			}
			if(!empty($dispatchData))
			{
				if(!empty($invoice_id)) {
					self::where("invoice_id",$invoice_id)->delete();
				}
				foreach($dispatchData as $key=>$dispatch){
					$Dispatch_ID			= (isset($dispatch["Dispatch_ID"]) && (!empty($dispatch["Dispatch_ID"])) ? $dispatch["Dispatch_ID"] : "");
					$Bill_From_MRF			= (isset($dispatch["Bill_From_MRF"]) && (!empty($dispatch["Bill_From_MRF"])) ? $dispatch["Bill_From_MRF"] : "");
					$Invoice_No			= (isset($dispatch["Invoice_No"]) && (!empty($dispatch["Invoice_No"])) ? $dispatch["Invoice_No"] : "");
					$Dispatch_Date			= (isset($dispatch["Dispatch_Date"]) && (!empty($dispatch["Dispatch_Date"])) ? date("Y-m-d",strtotime($dispatch["Dispatch_Date"])) : "");
					$Vehicle_Number			= (isset($dispatch["Vehicle_Number"]) && (!empty($dispatch["Vehicle_Number"])) ? $dispatch["Vehicle_Number"] : "");
					$Driver_Name			= (isset($dispatch["Driver_Name"]) && (!empty($dispatch["Driver_Name"])) ? $dispatch["Driver_Name"] : "");
					$Driver_Mobile			= (isset($dispatch["Driver_Mobile"]) && (!empty($dispatch["Driver_Mobile"])) ? $dispatch["Driver_Mobile"] : "");
					$Source_City			= (isset($dispatch["Source_City"]) && (!empty($dispatch["Source_City"])) ? $dispatch["Source_City"] : "");
					$Destination_City			= (isset($dispatch["Destination_City"]) && (!empty($dispatch["Destination_City"])) ? $dispatch["Destination_City"] : "");
					$Dispatch_Type			= (isset($dispatch["Dispatch_Type"]) && (!empty($dispatch["Dispatch_Type"])) ? $dispatch["Dispatch_Type"] : "");
					$EWayBill_No			= (isset($dispatch["EWayBill_No"]) && (!empty($dispatch["EWayBill_No"])) ? $dispatch["EWayBill_No"] : "");
					$BillT_No			= (isset($dispatch["BillT_No"]) && (!empty($dispatch["BillT_No"])) ? $dispatch["BillT_No"] : "");
					$vehicle_cost_type			= (isset($dispatch["vehicle_cost_type"]) && (!empty($dispatch["vehicle_cost_type"])) ? $dispatch["vehicle_cost_type"] : 0);
					$Dispatch_Qty			= (isset($dispatch["Dispatch_Qty"]) && (!empty($dispatch["Dispatch_Qty"])) ? $dispatch["Dispatch_Qty"] : 0);
					$Trip_Cost			= (isset($dispatch["Trip_Cost"]) && (!empty($dispatch["Trip_Cost"])) ? $dispatch["Trip_Cost"] : 0);
					$Demurrage_Cost			= (isset($dispatch["Demurrage_Cost"]) && (!empty($dispatch["Demurrage_Cost"])) ? $dispatch["Demurrage_Cost"] : 0);

					$dispatchPara = new self;
					$dispatchPara->invoice_id 		= $invoice_id;
					$dispatchPara->po_id 			= $po_id;
					$dispatchPara->Dispatch_ID 		= $Dispatch_ID;
					$dispatchPara->Bill_From_MRF 	= $Bill_From_MRF;
					$dispatchPara->Invoice_No 		= $Invoice_No;
					$dispatchPara->Dispatch_Date 	= $Dispatch_Date;
					$dispatchPara->Vehicle_Number 	= $Vehicle_Number;
					$dispatchPara->Driver_Name 		= $Driver_Name;
					$dispatchPara->Driver_Mobile 	= $Driver_Mobile;
					$dispatchPara->Source_City 		= $Source_City;
					$dispatchPara->Destination_City = $Destination_City;
					$dispatchPara->Dispatch_Type 	= $Dispatch_Type;
					$dispatchPara->EWayBill_No 		= $EWayBill_No;
					$dispatchPara->BillT_No 		= $BillT_No;
					$dispatchPara->vehicle_cost_type = $vehicle_cost_type;
					$dispatchPara->Dispatch_Qty 	= $Dispatch_Qty;
					$dispatchPara->Trip_Cost 		= $Trip_Cost;
					$dispatchPara->Demurrage_Cost 	= $Demurrage_Cost;
					$dispatchPara->created_at 		= Carbon::now();
					$dispatchPara->created_by 		= $user_id;
					$dispatchPara->created_by_type 	= $user_type;
					$dispatchPara->updated_by 		= $user_id;
					$dispatchPara->updated_at 		= Carbon::now();

					if($dispatchPara->save()){
						$dispatch_id 				= 	$dispatchPara->id;
					}
				}
			}
		} catch (\Exception $e) {
			\Log::info($e->getMessage()." line".$e->getLine()." ".$e->getFile());
			return $e;
		}
	}

	/*
	Use 	: Get Dispatch Data from LR
	Date 	: 09-05-2023
	Author 	: Arun Baghel
	*/	
	public static function getDispatchData($orange_hrms_code,$po_id,$dispatch_ids='')
	{
		$loginRequest   = array("username"=>$orange_hrms_code,"from_bams"=>1);
		$loginData 		= self::lrlogin($loginRequest);
		
		if(!empty($loginData)) {
			$url 			= LR_PO_GET_DISPATCH_URL;
			$array 			= ['po_id' => $po_id,'dispatch_ids' => $dispatch_ids];
			$json 			= json_encode($array);
			$token 			= "Authorization: Bearer ".$loginData->data->token;
			$headers 		= array('Content-Type: application/json' , $token );
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_POST, "POST");
			curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			$output = curl_exec($ch);
			curl_error($ch);
			curl_close($ch);
			$response = json_decode($output);
			// dd($output);
			return (!empty($response->data) ? $response->data : array());
		}
	}

	/*
	Use 	: Login into LR via orange hrms code 
	Date 	: 17 Sep 2022
	Author 	: Arun
	*/
	public static function lrlogin($postdata){
		$ch 	= curl_init();
		$apiURL = LR_PO_LOGIN_URL;
		$curl 	= curl_init($apiURL);
		curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($postdata));
		
		$response = curl_exec($curl);
		return json_decode($response);
	}
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\NetSuitApiLogMaster;
use DB;
use Modules\Company\Entities\VendorMaster;
class NetSuitMasterDataProcessMaster extends Model
{
	//
	protected 	$table 		=	'net_suit_master_data_process_master';
	protected 	$primaryKey =	'id'; // or null
	protected 	$guarded 	=	['id'];
	public 		$timestamps = 	true;
	protected $casts = [

    ];

    /*
	Use 	:  Store master data Record  which are update or created in table
	Author 	:  Axay Shah
	Date 	:  21 April 2021
	*/
	public static function NetSuitStoreMasterData($table_name="",$record_id=0,$company_id=0){
  		
  		if($table_name != "net_suit_stock_ledger"){
  			self::updateOrCreate(
	            [	
	            	'table_name' => $table_name,
	            	"record_id" => $record_id
	            ],
	            [	
	            	"table_name" 	=> $table_name,
		            "record_id" 	=> $record_id,
		            "company_id"	=> $company_id,
		            "process" 		=> 0
	        	]
        	);
  		}else{
  			$add 				= new self();
  			$add->table_name 	= $table_name;
	  		$add->record_id 	= $record_id;
	  		$add->company_id 	= $company_id;
	  		$add->save();
  		}
  	}

	/*
	Use 	:  Send Master Data to Net Suit
	Author 	:  Axay Shah
	Date 	:  21 April 2021
	*/
	public static function SendMasterDataToNetSuit() {
		// return false;
		ini_set('memory_limit',"-1");
		$datetime 		= date("Y-m-d H:i:s");
		$statusArray 	= array(0);
		$data 			= self::whereIn("process",array(0))
							->where("created_at","<=",$datetime)
							->whereIn("table_name",['vendor_master'])
							->groupBy(["table_name","record_id"])
							->get()
							->toArray();
		if(!empty($data))
		{
			$CustomerMaster = new VendorMaster();
			foreach($data as $key => $value){
				$table_name = $value["table_name"];
				$process_id = $value["id"];
				$record_id 	= $value["record_id"];
				$requestArr =  array("record_id" => $record_id,"process_id"=>$process_id,"product_type"=>"");
				switch ($table_name) {
					case $CustomerMaster->getTable():
						self::where("id",$process_id)->where("record_id",$record_id)->update(["process"=>1]);
						NetSuitApiLogMaster::SendVendorData($requestArr);
						break;
					default:
					break;
				}
			}
		}
	}
}

<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\NetSuitVendorBalanceMaster;
use App\Facades\LiveServices;
use Validator;
use DB;
use JWTAuth;
use Log;
class NetSuitVendorBalanceMaster extends Model
{
    protected   $table          = 'net_suit_vendor_balance_master';
    public      $timestamps     = false;
    protected   $primaryKey     = 'id'; 
    protected   $guarded        = ['id']; 


    public static function saveData($request)
    {
        $id             = (isset($request->id) && (!empty($request->id))?$request->id:0);
        $bill_date      = (isset($request->bill_date) && (!empty($request->bill_date)) ? $request->bill_date : "");
        $bill_type      = (isset($request->bill_type) && (!empty($request->bill_type)) ? $request->bill_type : "");
        $vendor_code    = (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : "");
        $bill_no        = (isset($request->bill_no) && (!empty($request->bill_no)) ? $request->bill_no : "");
        $balance_amount = (isset($request->balance_amount) && (!empty($request->balance_amount)) ? $request->balance_amount : "");
        $mrf_ns_id      = (isset($request->mrf_ns_id) && (!empty($request->mrf_ns_id)) ? $request->mrf_ns_id : "");
        $mrf_name       = (isset($request->mrf_name) && (!empty($request->mrf_name)) ? $request->mrf_name : "");
        $mrf_id         = (isset($request->mrf_id) && (!empty($request->mrf_id)) ? $request->mrf_id : 0);
        $vendor_id      = (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);

        if($id > 0){
            $tableData                = self::find($id);
            $tableData->updated_at    = date('Y-m-d H:i:s');
        }else{
            $tableData                = new self; 
            $tableData->created_at    = date('Y-m-d H:i:s');
        }
        $tableData->bill_date         = $bill_date;
        $tableData->bill_type         = $bill_type;
        $tableData->vendor_code       = $vendor_code;
        $tableData->bill_no           = $bill_no;
        $tableData->balance_amount    = $balance_amount;
        $tableData->mrf_ns_id         = $mrf_ns_id;
        $tableData->mrf_name          = $mrf_name;
        $tableData->mrf_id            = $mrf_id;
        $tableData->vendor_id         = $vendor_id;
        if($tableData->save()) {
            $id = $tableData->id;       
        }
        return $id;
    }

    public static function getById($id)
    {
        $id             = (isset($id) && !empty($id)) ? $id : 0;
        $TbleData       =  self::find($id);
        if($TbleData){
            return $TbleData;    
        }
    }
}

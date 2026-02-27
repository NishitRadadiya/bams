<?php

namespace Modules\Company\Entities;
use Illuminate\Database\Eloquent\Model;

use App\Facades\LiveServices;
use Validator;
use DB;
use JWTAuth;
use Log;
use DataTables;
use Modules\Company\Entities\VendorMaster;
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
        $vendor_id      = VendorMaster::where("ons_code",$vendor_code)->value("id");
        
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
    /*
    Use     : LR Bams Report
    Date    : 21/09/23
    Author  : Hardik
    */
    public static function lrbamsLedgerReport($request,$user_type=0,$user_id=0) {
        $start_date                         = (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
        $end_date                           = (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
        $bill_type                          = (isset($request->bill_type) && (!empty($request->bill_type)) ) ?  $request->bill_type : "";
        $vendor_code                        = (isset($request->vendor_code) && (!empty($request->vendor_code)) ? $request->vendor_code : 0);
        $bill_no                            = (isset($request->bill_no) && (!empty($request->bill_no)) ) ?  $request->bill_no : "";
        $balance_amount                     = (isset($request->balance_amount) && (!empty($request->balance_amount)) ) ?  $request->balance_amount : "";
        $is_due                             = (isset($request->is_due) && (!empty($request->is_due)) ) ?  $request->is_due : "";
        $todayDate                          = date('Y-m-d H:i:s');
        $query   = self::select(
                    'net_suit_vendor_balance_master.*',
                    'VM.name as vendor_name',
                    'VM.is_msme_act'
            )
        ->leftjoin('vendor_master as VM','net_suit_vendor_balance_master.vendor_id','VM.id')
        ->orderBy('VM.is_msme_act','desc');

        if (!empty($start_date) && !empty($end_date)) {
            $query->whereBetween('net_suit_vendor_balance_master.bill_date', [$start_date." 00:00:00", $end_date." 23:59:59"]);
        } elseif (!empty($start_date)) {
            $query->where('net_suit_vendor_balance_master.bill_date', ">=", $start_date." 00:00:00")
                ->where("net_suit_vendor_balance_master.bill_date", "<=", $start_date." 23:59:59");
        } elseif (!empty($end_date)) {
            $query->where('net_suit_vendor_balance_master.bill_date', ">=", $end_date." 00:00:00")
                    ->where("net_suit_vendor_balance_master.bill_date", "<=", $end_date." 23:59:59");
        }
        if(!empty($bill_type)) {
            $query->Where("net_suit_vendor_balance_master.bill_type","like","%".$bill_type."%");
        }
        if(!empty($vendor_code)) {
            $query->Where("net_suit_vendor_balance_master.vendor_code","like","%".$vendor_code."%");
        }
        if(!empty($bill_no)) {
            $query->Where("net_suit_vendor_balance_master.bill_no","like","%".$bill_no."%");
        }
        if(!empty($balance_amount)) {
            $query->Where("net_suit_vendor_balance_master.balance_amount","=",$balance_amount);
        }
        if(!empty($is_due)) {
            $query->Where("net_suit_vendor_balance_master.bill_date","<",$todayDate);
        }
        return $query;
    }
     /*
    Use     : LR Bams Report
    Date    : 21/09/23
    Author  : Hardik
    */
    public static function lrbamsReportList($request,$user_type=0,$user_id=0,$count=0) {
        $web            = (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
        $page           = (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
        $limit          = (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
        $companyuserid  = (isset($request->user->companyuserid) && (!empty($request->user->companyuserid)) ? $request->user->companyuserid : "");
        $group_id       = (isset($request->user->user_type) && (!empty($request->user->user_type)) ? $request->user->user_type : "");
        $todayDate      = date('Y-m-d H:i:s');
        $data           = self::lrbamsLedgerReport($request,$user_type,$user_id)->orderBy('net_suit_vendor_balance_master.bill_date','desc');

        $result         = [];
        if(isset($count) && $count == 1){
            $result = $data->get()->count();
        } else {
            $start      = ($request->start) ? $request->start : 0;

            if(isset($request->export) && $request->export==1) {
                $length     = $data->get()->count();
            } else {
                $length     = ($request->length) ? $request->length : 10;
            }

            if($count == 0) {
                $data   = $data->skip($start)->take($length);
            }
            if($web) {
                $result = $data->get()->toArray();
            } else {
                $result = $data->paginate($limit)->toArray();
                $total_outstanding_amount   = 0;
                $balance_amount             = 0;
                foreach($result['result'] as $key=>$value) {
                    $vendors  = VendorPOInvoiceMaster::select('currency')->where('vendor_id',$value['vendor_id'])->first();
                    $currency = (isset($vendors->currency) && !empty($vendors->currency))?$vendors->currency:DEFAULT_CURRENCY;
                    $details  = CompanyParameter::find($currency);
                    $balance_amount                            = $value['balance_amount'];
                    $result['result'][$key]['balance_amount']  = number_format($balance_amount);
                    $result['result'][$key]['currency_name']   = $details->para_value;
                    $result['result'][$key]['currency_symbol'] = $details->para_tech_desc;
                    $result['result'][$key]['is_due'] = ($value['bill_date'] < $todayDate)?1:0;
                    $total_outstanding_amount       += $balance_amount;
                }
                $result['total_outstanding_amount'] = number_format($total_outstanding_amount);
            }
        }
        return $result;
    }
    /*
    Use     : LR BAMS Ledger Report on Web
    Date    : 21/09/23
    Author  : Hardik
    */
    public static function lrbamsReportListWeb($request,$user_type=0,$user_id=0) {

        $data            = self::lrbamsReportList($request,$user_type,$user_id);
        $totalRecord     = self::lrbamsReportList($request,$user_id,$user_type,1);
        $start           = ($request->start) ? $request->start : 0;
        return DataTables::of($data)
                ->setOffset($start)
                ->with([
                    "recordsTotal"      => $totalRecord,
                    "recordsFiltered"   => $totalRecord
                ])
                ->addIndexColumn()
                ->editColumn('bill_date',function($row) use($user_type) {
                    return date('Y-m-d',strtotime($row['bill_date']));
                })
                ->editColumn('vendor_code',function($row) use($user_type) {
                    $linktext           = '<a title="View Vendor Details" data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row['vendor_id'])]).'" data-service-type="W" data-title="'.__('company::vendor.vendor_code').'# '.$row['vendor_code'].'"><b class="text-sm">'.$row['vendor_code'].'</b></a>';
                    return $linktext;
                })
                ->editColumn('vendor_name',function($row) use ($user_type) {
                    if($user_type == COMPANY_USER_TYPE) {
                        if ($row['is_msme_act'] == 1) {
                            $text = $row['vendor_name'].' <img src="'.asset("assets/images/icons/msme.png").'" style="width: 2.8em;margin-left: 5px">';
                        } else {
                            $text = $row['vendor_name'];
                        }
                    } else {
                        $text = $row['vendor_name'];
                    }
                    return $text;
                })
                ->rawColumns(['bill_date','vendor_code','vendor_name'])
                ->make(true);
    }
}

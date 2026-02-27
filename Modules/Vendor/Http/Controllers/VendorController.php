<?php

namespace Modules\Vendor\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\VendorServices;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorBranches;
use Modules\Admin\Entities\CompanyUser;
use Modules\Admin\Entities\CountryMaster;
use Auth;

class VendorController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('vendor::index');
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function dashboard()
    {
        $po_pending_count                   = 0;
        $po_approve_count                   = 0;
        $po_reject_count                    = 0;
        $po_closed_count                    = 0;
        $po_checked_count                   = 0;
        $po_expired_count                   = 0;
        $po_verified_count                  = 0;
        $invoice_pending_count              = 0;
        $invoice_approve_count              = 0;
        $invoice_reject_count               = 0;
        $po_acknowledge_pending_count       = 0;
        $po_acknowledge_success_count       = 0;

        $user                       = Auth::guard(VENDOR_GUARD_WEB)->user();
        $user_id                    = $user->id;
        $user_type                  = VENDOR_TYPE;
        $company_id                 = $user->company_id;

        $vendor_po_invoice_count            = VendorPOInvoiceMaster::vendorPoInvoiceStatuscount($user_type,$user_id);
        foreach ($vendor_po_invoice_count as $vendorpoinvoiceData) {
            if(!empty($vendorpoinvoiceData) && $vendorpoinvoiceData['status_name'] == 1){
                $invoice_approve_count = $vendorpoinvoiceData['count'];
            }
            if(!empty($vendorpoinvoiceData) && $vendorpoinvoiceData['status_name'] == 0){
                $invoice_pending_count = $vendorpoinvoiceData['count'];
            }
            if(!empty($vendorpoinvoiceData) && $vendorpoinvoiceData['status_name'] == 2){
                $invoice_reject_countt = $vendorpoinvoiceData['count'];
            }
        }
        $po_status_count                    = VendorPO::po_status_count($user_type,$user_id,$company_id);
        foreach ($po_status_count as $poData) {
            if(!empty($poData) && isset($poData['status_name'])){
                if(!empty($poData) && $poData['status_name'] == 0){
                    $po_pending_count = $poData['count'];
                }
                if(!empty($poData) && $poData['status_name'] == 1){
                    $po_approve_count = $poData['count'];
                }
                if(!empty($poData) && $poData['status_name'] == 2){
                    $po_reject_count = $poData['count'];
                }
                if(!empty($poData) && $poData['status_name'] == 3){
                    $po_closed_count = $poData['count'];
                }
                if(!empty($poData) && $poData['status_name'] == 4){
                    $po_checked_count = $poData['count'];
                }
                if(!empty($poData) && $poData['status_name'] == 5){
                    $po_verified_count = $poData['count'];
                }
                if(!empty($poData) && $poData['status_name'] == 6){
                    $po_expired_count = $poData['count'];
                }
            } else {
                if(!empty($poData) && $poData['is_acknowledge'] == 0){
                    $po_acknowledge_pending_count = $poData['count'];
                }
                if(!empty($poData) && $poData['is_acknowledge'] == 1){
                    $po_acknowledge_success_count = $poData['count'];
                }
            }
        }
        $quotation_count                = QuotationMaster::getQuotationCount($user_id,$user_type);
        return view('vendor::dashboard',compact('po_pending_count','po_approve_count','po_reject_count','po_closed_count','po_checked_count','po_verified_count','po_expired_count','invoice_pending_count','invoice_approve_count','invoice_reject_count','quotation_count','po_acknowledge_pending_count','po_acknowledge_success_count'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('vendor::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('vendor::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('vendor::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
    /*
    Use     : List of country
    Date    : 10 July 2023
    Author  : Hardik
    */
    public function countryList(Request $request,$id)
    {
        $request->request->add(['regional_segment' => $id]);
        $countryList = CountryMaster::getcountryList($request);
        return sendResponse($countryList,'Country List');
    }
    /*
    Use     : auto Complate Vendor Services
    Date    : 16 August 2022
    Author  : Arun
    */
    public function autoComplateVendorService(Request $request)
    {
        $result = [];
        $data   = VendorServices::autoComplateVendorService($request);
        if(!empty($data)) {
            $result = $data;
        }
        if(isset($request->web) && $request->web == 1){
            return $result;
        } else {
            return sendResponse($result, 'Vendor Services');
        }
    }

    /*
    Use     : Auto Complete Company User
    Date    : 10/02/23
    Author  : Hardik
    */
    public static function autoCompleteCompanyUser(Request $request)
    {
        $result = [];
        $data   = CompanyUser::UserList($request);
        return $data;
    }

    /*
    Use     : auto Complate Vendor
    Date    : 17 Feb 2023
    Author  : Arun
    */
    public static function autoComplateVendorBranch(Request $request)
    {
        $result = [];
        $data   = VendorBranches::autoComplateVendorBranch($request);
        if(!empty($data)) {
            $result = response()->json($data);
        }
        return $result;
    }
}

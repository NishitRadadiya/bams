<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\PettycashDetailMaster;
use Modules\Company\Entities\PettycashMaster;
use Modules\Company\Entities\UserExpenseBalanceLog;
use Modules\Company\Entities\ExpenseMaster;
use Auth;
use DB;
use Modules\Company\Http\Requests\VendorApproveRequest;

class CompanyUserController extends Controller
{	
	/*
	Use 	: item Approve
	Date 	: 23 Feb 2022
	Author 	: Hasmukhi
	*/
	public function vendorApprove(VendorApproveRequest $request){
		try {
			$vendor_id 	= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			$status 	= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
			$user_id 	= Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
			$user_type 	= COMPANY_USER_TYPE;
			$data 		= VendorMaster::approveVendor($request,$vendor_id,$user_id,$user_type);
			if($status == 1 ) {
				return sendResponse(['name' => VENDOR], trans('message.VENDOR_APPROVAL_SUCCESSFULLY'));
			}else if($status == 3 ) {
				return sendResponse(['name' => VENDOR], trans('message.VENDOR_VERIFIED_SUCCESSFULLY'));
			}else if($status == 2 ) {
				return sendResponse(['name' => VENDOR], trans('message.VENDOR_REJECTED_SUCCESSFULLY'));
			} else {
				return sendResponse(['name' => VENDOR], trans('message.VENDOR_NOT_APPROVAL_SUCCESSFULLY'));
			}
		}
		catch (\Exception $e) {
			return sendError($e->getMessage(),[],INTERNAL_SERVER_ERROR);
		}    	
	}

	/*
    Use     : Get Current Pettycash Status
    Date    : 21/07/23
    Author  : Hardik
    */
    public static function updatePettycashStatus(Request $request)
    {
        $data   = PettycashMaster::PettycashStatus($request);
        return sendResponse($data, $data->success_message);
    }

    /*
    Use     : Get Expense
    Date    : 26/07/2023
    Author  : Hardik
    */
	public function getExpenseList() 
	{
		$data = ExpenseMaster::get();
		return sendResponse($data, 'EXPENSE LIST');
	}

    /*
    Use     : Save Pettycash
    Date    : 24/07/2023
    Author  : Hardik
    */
	public function savePettycash(Request $request) 
	{
		$data = $request->all();

		$items     = json_decode($data['item'], true);

		if(is_array($items)) {
			$data['item'] = $items;
		}
		$count = count($data);
		$j=0;
		foreach($data['item'] as $key=>$value) {
			for($i=0;$i<$count;$i++) {
				$index = 'item_'.$j.'_document_'.$i;
				if (array_key_exists($index, $data)) {
					$data['item'][$key]['expense_docs'][] = $data[$index];
					unset($data[$index]);
				}
			}
			$j++;
		}
		$data = PettycashMaster::savePettyCash($data);
		return sendResponse($data, trans('message.EXPENSE_CREATE'));
	}

    /*
    Use     : Get Pettycash List
    Date    : 24/07/23
    Author  : Hardik
    */
    public static function ListPettycash(Request $request)
    {
    	$user 				 = Auth::guard(COMPANY_GUARD_WEB)->user();
		if(empty($user)) {
			$user 			 = Auth::guard(COMPANY_GUARD_API)->user();
		}
    	$user_id 	= $user->companyuserid;
    	$request->request->add(['user_id' => $user_id]);
        $result 	= PettycashMaster::getAll($request,true,false);
        $total_given_amount = UserExpenseBalanceLog::select(DB::raw('SUM(amount) as amount'))->where('user_id',$user_id)->first();
        $data['total_given_amount'] = $total_given_amount->amount;
        $data['available_balance'] 	= $user->main_balance;
        $data['approved_balance'] 	= 0;
        $data['data'] = $result;

        return sendResponse($data, 'Pettycash List');
    }

    /*
    Use     : Petty Cash Details By Id
    Date    : 25/07/23
    Author  : Hardik
    */
    public function pettyCashDetailsById(Request $request) 
    {
    	$data   = $request->all();
    	$expense_id = $data['id'];
        $user 	= Auth::guard(COMPANY_GUARD_API)->user();
        $data = PettyCashMaster::GetPettyCashDetailByID($user,$expense_id);
        return sendResponse($data, 'Pettycash Detail');
    }

    /*
    Use     : Delete Expense
    Date    : 04/08/23
    Author  : Hardik
    */
    public function deleteExpense(Request $request)
    {
    	$id 			= $request->id;
        $data   		= PettycashDetailMaster::deleteExpense($id);
        return sendResponse($data, 'Pettycash Expense Deleted Successfully');
    }
    /*
    Use     : auto Complate Department User
    Date    : 18 Oct 2023
    Author  : Arun
    */
    public static function autoComplateDepartmentUser(Request $request)
    {
        $result = [];
        $user 			= Auth::guard(COMPANY_GUARD_API)->user();
        $user_id        = $user->companyuserid;
        $department_id 	= CompanyUser::where('companyuserid',$user_id)->value('department_id');
        $request->request->add(['department_id' => $department_id]);
        $data   = CompanyUser::autoComplateUserEmail($request);
        if(!empty($data)) {
            $result = $data;                  
        }
        return sendResponse($result, 'User List');
    }
}
<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Company\Entities\CompanyGroupMaster;
use Modules\Company\Entities\CompanyGroupRightsTransaction;
use Modules\Company\Entities\CompanyTransaction;
use Modules\Company\Entities\CompanyTransactionGroups;
use Modules\Company\Entities\CompanyUserRights;

class CompanyUserRightsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function permission($group_id)
    {
        try {
            $users = CompanyGroupRightsTransaction::where('group_id', $group_id)->pluck('trnid')->toArray();
            return response()->json(['code' => SUCCESS, "msg" => trans('message.RECORD_FOUND'), "data" => $users]);
        } catch (\Exception $e) {
            return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
        }
    }
    public function showRights(Request $request)
    {
        $showRights     = array();
        $rights         = array();
        $company        = CompanyGroupMaster::find(Auth::guard(COMPANY_GUARD_WEB)->user()->user_type);
        if (!empty($company)) {
            $showRights = CompanyTransactionGroups::whereHas('transaction', function ($query) {
                $query->where('showtrnflg', 'Y');
                $query->orderBy('menuorder');
            })
                ->orderBy('trngrouporder')
                ->get();
            if (!empty($showRights)) {
                foreach ($showRights as $key => $value) {
                    $data = CompanyTransaction::where('trngroupid', $value['trngroupid'])->where('showtrnflg', 'Y')->orderBy('menuorder')->get();
                    $showRights[$key]['transaction'] = $data;
                }
            }
        }
        // $groups = CompanyGroupMaster::all();
        $groups = CompanyGroupMaster::getUserType();
        return view('company::users.index', compact('groups', 'showRights'));
    }

    public function changeGroupRights(Request $request)
    {
        DB::beginTransaction();
        $data       = [];
        $trnId      = null;

        $validation = $request->validate([
            'group_id'      => 'required',
        ]);

        try {
            $group = CompanyGroupMaster::find($request->group_id);
            if ($group) {
                $group_id = $request->group_id;
                CompanyGroupRightsTransaction::removeGroupRights($group_id);
                if (isset($request->transactionIds) && !empty($request->transactionIds)) {
                    CompanyUserRights::changeGroupRights($request->transactionIds, $group_id);
                    $data = CompanyGroupRightsTransaction::getTransectionIdByGroup($group_id);
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('company.user-rights')->withErrors('message','Err :'.$data);
        }
        return redirect()->route('company.user-rights')->with('message','Successfully Update Transection Right');
    }

    
}

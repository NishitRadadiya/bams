<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Modules\Admin\Entities\AdminGroupMaster;
use Modules\Admin\Entities\AdminGroupRightsTransaction;
use Modules\Admin\Entities\AdminTransaction;
use Modules\Admin\Entities\AdminTransactionGroups;
use Modules\Admin\Entities\AdminUserRights;

class UserRightsController extends Controller
{

    public function permission($group_id)
    {
        try {
            $users = AdminGroupRightsTransaction::where('group_id', $group_id)->pluck('trnid')->toArray();
            return response()->json(['code' => SUCCESS, "msg" => trans('message.RECORD_FOUND'), "data" => $users]);
        } catch (\Exception $e) {
            return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
        }
    }
    public function showRights(Request $request)
    {
        $showRights     = array();
        $rights         = array();
        $company        = AdminGroupMaster::find(Auth::guard(ADMIN_GUARD_WEB)->user()->user_type);
        if (!empty($company)) {
            $showRights = AdminTransactionGroups::whereHas('transaction', function ($query) {
                $query->where('showtrnflg', 'Y');
                $query->orderBy('menuorder');
            })
                ->orderBy('trngrouporder')
                ->get();
            if (!empty($showRights)) {
                foreach ($showRights as $key => $value) {
                    $data = AdminTransaction::where('trngroupid', $value['trngroupid'])->where('showtrnflg', 'Y')->orderBy('menuorder')->get();
                    $showRights[$key]['transaction'] = $data;
                }
            }
        }
        // $groups = AdminGroupMaster::all();
        $groups = AdminGroupMaster::getUserType();
        return view('admin::users.index', compact('groups', 'showRights'));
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
            $group = AdminGroupMaster::find($request->group_id);
            if ($group) {
                $group_id = $request->group_id;
                AdminGroupRightsTransaction::removeGroupRights($group_id);
                if (isset($request->transactionIds) && !empty($request->transactionIds)) {
                    AdminUserRights::changeGroupRights($request->transactionIds, $group_id);
                    $data = AdminGroupRightsTransaction::getTransectionIdByGroup($group_id);
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('admin.user-rights')->withErrors('message','Err :'.$data);
        }
        return redirect()->route('admin.user-rights')->with('message','Successfully Update Transection Right');
    }
}

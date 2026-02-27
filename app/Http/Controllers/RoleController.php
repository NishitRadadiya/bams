<?php
/*
|--------------------------------------------------------------------------
| Role Controller
|--------------------------------------------------------------------------
| This controller handles the Role Management Module
|
*/
namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

use Validator;
use Redirect;
use DB;
use DataTables;

use App\Models\Role;
use App\Models\AdminTransaction;
use App\Models\AdminActionLog;

class RoleController extends Controller
{
	use AuthenticatesUsers;

    public $redirectPath = '';
    public $redirectAfterLogout = '';

    /**
     * Create a new authentication controller instance.
     *
     * @return void
     */
    public function __construct()
    {

    }

    /**
    * Function Name : index
    * @param
    * @return
    * @author Kalpak Prajapati
    */
    public function index()
    {
        $Role       = new Role;
        $Role->id   = 1;
        SaveAdminActionLog((new AdminActionLog)->actionEditRole,$Role->id,"Role updated");
    	$this->TRANSACTION_ID = (new AdminTransaction)->TrnList_Role;
        CheckTransactionAccess($this->TRANSACTION_ID);
    	return view('admin.roles.list',['AdminTransaction'=>(new AdminTransaction),'PAGE_TITLE'=>"Manage User Roles"]);
    }

    /**
    * Function Name : getRoleList
    * @param mixed $request
    * @return mixed
    * @author Kalpak Prajapati
    */
    public function getRoleList(Request $request) {
    	$this->TRANSACTION_ID = (new AdminTransaction)->TrnList_Role;
    	$HTTP_CODE = ValidateTransactionAccess($this->TRANSACTION_ID);
    	if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {

            $model = Role::select(RDADMIN_TBL_USERTYPES.".*","U1.display_name as Created","U2.display_name as Updated")
                    ->leftjoin(RDADMIN_TBL_USER." as U1",RDADMIN_TBL_USERTYPES.".created_by","=","U1.adminuserid")
                    ->leftjoin(RDADMIN_TBL_USER." as U2",RDADMIN_TBL_USERTYPES.".updated_by","=","U2.adminuserid");
        		return Datatables::eloquent($model)
		                ->editColumn('status', function(Role $row) {
		                	$Params 	= ['status' => $row->status];
		                    return view("admin.roles.status",$Params)->render();
		                })
		                ->editColumn('created_at', '{{ dateFormat($created_at,LIST_DATETIME_FORMAT) }}')
		                ->editColumn('updated_at', '{{ dateFormat($updated_at,LIST_DATETIME_FORMAT) }}')
		                ->addColumn('action', function(Role $row) {
		                    $row->encid = encode($row->id);
		                    $Params 	= ['row' => $row,'AdminTransaction'=> new AdminTransaction];
		                    return view("admin.roles.action",$Params)->render();
		                })
		                ->rawColumns(['status', 'action'])
		                ->filter(function ($query)
		                {
		                    $search_text 	= request()->get("search");
		                    $keyword 		= "";
		                    if (isset($search_text['value'])) {
		                    	$keyword = $search_text['value'];
		                    }
		                    if(!empty($keyword)) {
		                    	$query->where(function ($query) use ($keyword) {
		                    		$query->where(RDADMIN_TBL_USERTYPES.'.group_desc', 'LIKE', '%'.$keyword.'%')
                                          ->orWhere(RDADMIN_TBL_USERTYPES.'.group_code', 'LIKE', '%'.$keyword.'%')
                                          ->orWhere('U1.display_name', 'LIKE', '%'.$keyword.'%')
                                          ->orWhere('U2.display_name', 'LIKE', '%'.$keyword.'%');
								});
		                    }
		                })
                		->make(true);
    	} else {
    		return $HTTP_CODE;
    	}
    }

    /**
    * Function Name : editrole
    * @param string $UID
    * @param mixed $request
    * @return mixed
    * @author Kalpak Prajapati
    */
    public function editrole($UID="",Request $request)
    {
        $this->TRANSACTION_ID = empty($UID)?(new AdminTransaction)->TrnAdd_Role:(new AdminTransaction)->TrnEdit_Role;
        CheckTransactionAccess($this->TRANSACTION_ID);
        if ($request->isMethod('post'))
        {
            $UID        = $request->get("id");
            $ID         = decode($UID);
            $ModelID    = "";
            if (!empty($ID)) {
                $ModelID = ",".$ID;
            }
            $validator = Validator::make($request->all(), [
                'group_desc'    => 'required|max:255|regex:/[0-9A-Za-z ]/',
                'group_code'    => 'required|max:255|regex:/[A-Z_]/|unique:'.RDADMIN_TBL_USERTYPES.',group_code'.$ModelID,
                'status'        => 'required|max:1|min:1',
            ]);
            if ($validator->fails()) {
                $messages   = $validator->messages();
                return response()->json(['status' => 1, 'message' => implode("<br />",$messages->all())]);
            }
            if (!empty($UID)) {
                $Role   = Role::find($ID);
                if (!empty($Role)) {
                    $Role->group_desc    = $request->get("group_desc");
                    $Role->group_code    = $request->get("group_code");
                    $Role->status        = $request->get("status");
                    $Role->updated_by    = GetLoginUserID();
                    $Role->save();
                    SaveAdminActionLog((new AdminActionLog)->actionEditRole,$Role->id,"Role updated");
                    return response()->json(['status' => 0, 'message' => "Role updated !!!"]);
                } else {
                    return response()->json(['status' => 1, 'message' => "Please select valid record."]);
                }
            } else {
                $Role                = new Role;
                $Role->group_desc    = $request->get("group_desc");
                $Role->group_code    = $request->get("group_code");
                $Role->status        = $request->get("status");
                $Role->created_by    = GetLoginUserID();
                $Role->updated_by    = GetLoginUserID();
                $Role->save();

                SaveAdminActionLog((new AdminActionLog)->actionEditRole,$Role->id,"New Role added");

                return response()->json(['status' => 0, 'message' => "Role saved !!!"]);
            }
        }
        if (!empty($UID)) {
            $ID     = decode($UID);
            $Role   = Role::find($ID);
            if (!empty($Role)) {
                $Role->encid = encode($Role->id);
                return view('admin.roles.modify',['Role'=>$Role]);
            } else {
                session()->flash('errormessage',"This is not the page you are looking for.");
                return view('admin.roles.errorpage');
            }
        } else {
            return view('admin.roles.modify',['Role'=>new Role,'PAGE_TITLE'=>"Manage Role"]);
        }
    }

    /**
    * Function Name : removerole
    * @param mixed $request
    * @return mixed
    * @author Kalpak Prajapati
    */
    public function removerole(Request $request)
    {
        $this->TRANSACTION_ID = (new AdminTransaction)->TrnDelete_Role;
        $HTTP_CODE  = ValidateTransactionAccess($this->TRANSACTION_ID);
        if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
            $UID        = $request->get("id");
            $ID         = decode($UID);
            $Role       = Role::find($ID);
            if (!empty($Role)) {
                $Role->status = 'I';
                $Role->save();
                SaveAdminActionLog((new AdminActionLog)->actionDeleteRole,$Role->id,"Role removed");
                return response()->json(['status' => 0, 'message' => "Role removed !!!"]);
            } else {
                return response()->json(['status' => 1, 'message' => "Please select valid record."]);
            }
        } else {
            return response()->json(['status' => 1, 'message' => UNAUTHORIZED_ACCESS_MESSAGE]);
        }
    }
}
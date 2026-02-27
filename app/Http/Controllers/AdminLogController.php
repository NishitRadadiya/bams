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

class AdminLogController extends Controller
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
        $this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminLogReport;
        CheckTransactionAccess($this->TRANSACTION_ID);
    	return view('admin.adminlog.list',['PAGE_TITLE'=>"Adminuser Activity Logs"]);
    }

    /**
    * Function Name : getLogList
    * @param mixed $request
    * @return mixed
    * @author Kalpak Prajapati
    */
    public function getLogList(Request $request) {
    	$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminLogReport;
    	$HTTP_CODE = ValidateTransactionAccess($this->TRANSACTION_ID);
    	if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {

            $model = AdminActionLog::select(RDADMIN_TBL_ADMINLOG.".*","LM.description as LogAction","U1.display_name as Created")
                    ->join(RDADMIN_TBL_ACTION." as LM",RDADMIN_TBL_ADMINLOG.".actionid","=","LM.actionid")
                    ->leftjoin(RDADMIN_TBL_USER." as U1",RDADMIN_TBL_ADMINLOG.".adminuserid","=","U1.adminuserid")
                    ->orderBy(RDADMIN_TBL_ADMINLOG.".logid","DESC");
        		return Datatables::eloquent($model)
		                ->editColumn('created_at', '{{ dateFormat($created_at,LIST_DATETIME_FORMAT) }}')
		                ->editColumn('updated_at', '{{ dateFormat($updated_at,LIST_DATETIME_FORMAT) }}')
		                ->filter(function ($query)
		                {
		                    $search_text 	= request()->get("search");
		                    $keyword 		= "";
		                    if (isset($search_text['value'])) {
		                    	$keyword = $search_text['value'];
		                    }
		                    if(!empty($keyword)) {
		                    	$query->where(function ($query) use ($keyword) {
		                    		$query->where(RDADMIN_TBL_ADMINLOG.'.remark', 'LIKE', '%'.$keyword.'%')
                                          ->orWhere('LM.description', 'LIKE', '%'.$keyword.'%')
                                          ->orWhere('U1.display_name', 'LIKE', '%'.$keyword.'%')
                                          ->orWhere(RDADMIN_TBL_ADMINLOG.'.ip', 'LIKE', '%'.$keyword.'%');
								});
		                    }
		                })
                		->make(true);
    	} else {
    		return $HTTP_CODE;
    	}
    }
}
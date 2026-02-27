<?php
/*
|--------------------------------------------------------------------------
| User Controller
|--------------------------------------------------------------------------
| This controller handles the User Management Module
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

use App\Models\AdminIP;
use App\Models\AdminTransaction;
use App\Models\AdminActionLog;

class AdminIPController extends Controller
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
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminIPList;
		CheckTransactionAccess($this->TRANSACTION_ID);
		return view('admin.ipaddress.list',['AdminTransaction'=>(new AdminTransaction),'PAGE_TITLE'=>"Manage IP Address"]);
	}

	/**
	* Function Name : getIPList
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function getIPList(Request $request) {
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminIPList;
		$HTTP_CODE = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			$model = AdminIP::select(RDADMIN_TBL_IP.".*","U1.display_name as Created","U2.display_name as Updated")
					->leftjoin(RDADMIN_TBL_USER." as U1",RDADMIN_TBL_IP.".created_by","=","U1.adminuserid")
					->leftjoin(RDADMIN_TBL_USER." as U2",RDADMIN_TBL_IP.".updated_by","=","U2.adminuserid");
				return Datatables::eloquent($model)
						->editColumn('status', function(AdminIP $row) {
							$Params 	= ['status' => $row->status];
							return view("admin.ipaddress.status",$Params)->render();
						})
						->editColumn('created_at', '{{ dateFormat($created_at,LIST_DATETIME_FORMAT) }}')
						->editColumn('updated_at', '{{ dateFormat($updated_at,LIST_DATETIME_FORMAT) }}')
						->addColumn('action', function(AdminIP $row) {
							$row->encid = encode($row->id);
							$Params 	= ['row' => $row,'AdminTransaction'=> new AdminTransaction];
							return view("admin.ipaddress.action",$Params)->render();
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
									$query->where(RDADMIN_TBL_IP.'.location', 'LIKE', '%'.$keyword.'%')
										  ->orWhere(RDADMIN_TBL_IP.'.ipaddress', 'LIKE', '%'.$keyword.'%')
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
	* Function Name : editipaddress
	* @param string $UID
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function editipaddress($UID="",Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminIPList;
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
				'ipaddress' => 'required|ip|unique:'.RDADMIN_TBL_IP.',ipaddress'.$ModelID,
				'location'  => 'required|max:255|regex:/[0-9A-Za-z ]/',
				'status'    => 'required|max:1|min:1',
			]);
			if ($validator->fails()) {
				$messages   = $validator->messages();
				return response()->json(['status' => 1, 'message' => implode("<br />",$messages->all())]);
			}
			if (!empty($UID)) {
				$AdminIP   = AdminIP::find($ID);
				if (!empty($AdminIP)) {
					$AdminIP->ipaddress     = $request->get("ipaddress");
					$AdminIP->location      = $request->get("location");
					$AdminIP->status        = $request->get("status");
					$AdminIP->updated_by    = GetLoginUserID();
					$AdminIP->save();
					SaveAdminActionLog((new AdminActionLog)->actionEditIpaddress,$AdminIP->id,"IP Address updated ".$AdminIP->ipaddress);
					return response()->json(['status' => 0, 'message' => "IP Address updated !!!"]);
				} else {
					return response()->json(['status' => 1, 'message' => "Please select valid record."]);
				}
			} else {
				$AdminIP                = new AdminIP;
				$AdminIP->ipaddress     = $request->get("ipaddress");
				$AdminIP->location      = $request->get("location");
				$AdminIP->status        = $request->get("status");
				$AdminIP->created_by    = GetLoginUserID();
				$AdminIP->updated_by    = GetLoginUserID();
				$AdminIP->save();
				SaveAdminActionLog((new AdminActionLog)->actionAddIpaddress,$AdminIP->id,"IP Address added ".$AdminIP->ipaddress);
				return response()->json(['status' => 0, 'message' => "IP Address saved !!!"]);
			}
		}
		if (!empty($UID)) {
			$ID        = decode($UID);
			$AdminIP   = AdminIP::find($ID);
			if (!empty($AdminIP)) {
				$AdminIP->encid = encode($AdminIP->id);
				return view('admin.ipaddress.modify',['AdminIP'=>$AdminIP]);
			} else {
				session()->flash('errormessage',"This is not the page you are looking for.");
				return view('admin.ipaddress.errorpage');
			}
		} else {
			return view('admin.ipaddress.modify',['AdminIP'=>new AdminIP]);
		}
	}

	/**
	* Function Name : removeipaddress
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function removeipaddress(Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminIPList;
		$HTTP_CODE  = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			$UID    = $request->get("id");
			$ID     = decode($UID);
			$AdminIP   = AdminIP::find($ID);
			if (!empty($AdminIP)) {
				$AdminIP->status = 'I';
				$AdminIP->save();
				SaveAdminActionLog((new AdminActionLog)->actionDeleteIpaddress,$AdminIP->id,"IP Address removed ".$AdminIP->ipaddress);
				return response()->json(['status' => 0, 'message' => "IP Address removed !!!"]);
			} else {
				return response()->json(['status' => 1, 'message' => "Please select valid record."]);
			}
		} else {
			return response()->json(['status' => 1, 'message' => UNAUTHORIZED_ACCESS_MESSAGE]);
		}
	}
}
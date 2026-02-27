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
use Maatwebsite\Excel\Facades\Excel;

use Validator;
use Redirect;
use DB;
use DataTables;
use File;

use App\User;
use App\Exports\UsersExport;
use App\Models\AdminTransaction;
use App\Models\Role;
use App\Models\AdminActionLog;
use App\Models\Parameter;

class UserController extends Controller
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
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminUserList;
		CheckTransactionAccess($this->TRANSACTION_ID);
		return view('admin.users.list',['AdminTransaction'=>(new AdminTransaction),'PAGE_TITLE'=>"Manage Admin Users"]);
	}

	/**
	* Function Name : getUserList
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function getUserList(Request $request) {
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminUserList;
		$HTTP_CODE = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			$model = User::select(RDADMIN_TBL_USER.".*","UT.group_desc as user_type","DP.para_value AS Department","DS.para_value AS Designation")
						->leftjoin(RDADMIN_TBL_USERTYPES." as UT",RDADMIN_TBL_USER.".user_type","=","UT.group_code")
						->leftjoin(RDADMIN_TBL_PARAMETER." as DP",RDADMIN_TBL_USER.".para_department_id","=","DP.para_id")
						->leftjoin(RDADMIN_TBL_PARAMETER." as DS",RDADMIN_TBL_USER.".para_designation_id","=","DS.para_id")
						->where(RDADMIN_TBL_USER.".adminuserid","!=",GetLoginUserID());
				return Datatables::eloquent($model)
						->editColumn('status', function(User $row) {
							$Params 	= ['status' => $row->status];
							return view("admin.users.status",$Params)->render();
						})
						->editColumn('created_at', '{{ dateFormat($created_at,LIST_DATETIME_FORMAT) }}')
						->editColumn('last_login_at', '{{ dateFormat($last_login_at,LIST_DATETIME_FORMAT) }}')
						->editColumn('updated_at', '{{ dateFormat($updated_at,LIST_DATETIME_FORMAT) }}')
						->addColumn('action', function(User $row) {
							$row->encid = encode($row->adminuserid);
							$Params 	= ['row' => $row,'AdminTransaction'=> new AdminTransaction];
							return view("admin.users.action",$Params)->render();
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
									$query->where(RDADMIN_TBL_USER.'.username', 'LIKE', '%'.$keyword.'%')
										  ->orWhere(RDADMIN_TBL_USER.'.mobile', 'LIKE', '%'.$keyword.'%')
										  ->orWhere(RDADMIN_TBL_USER.'.display_name', 'LIKE', '%'.$keyword.'%')
										  ->orWhere('UT.group_desc', 'LIKE', '%'.$keyword.'%')
										  ->orWhere('DP.para_value', 'LIKE', '%'.$keyword.'%')
										  ->orWhere('DS.para_value', 'LIKE', '%'.$keyword.'%')
										  ->orWhere(RDADMIN_TBL_USER.'.status', 'LIKE', '%'.$keyword.'%');
								});
							}
						})
						->make(true);
		} else {
			return $HTTP_CODE;
		}
	}

	/**
	* Function Name : getUserList
	* @param string $UID
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function showLoginInfo($UID="",Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnViewAdminUserPass;
		$HTTP_CODE = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			$ID 	= decode($UID);
			$User 	= User::find($ID);
			if (!empty($User)) {
				return view('admin.users.logininfo',['UserInfo'=>$User]);
			} else {
				return view('admin.users.errorpage');
			}
		} else {
			return view('admin.not_authorized');
		}
	}

	/**
	* Function Name : edituser
	* @param string $UID
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function edituser($UID="",Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminUserModify;
		CheckTransactionAccess($this->TRANSACTION_ID);
		$Roles  		= Role::pluck("group_desc","group_code")->toArray();
		$DEPARTMENTS	= Parameter::retrieveParamerList(PARA_DEPARTMENT_TYPE_ID);
		$DESIGNATIONS	= Parameter::retrieveParamerList(PARA_DESIGNATION_TYPE_ID);
		if (!empty($UID))
		{
			$ID     		= decode($UID);
			$User   		= User::find($ID);
			if (!empty($User)) {
				$User->encid = encode($User->adminuserid);
				return view('admin.users.modifyuser',[	'UserInfo'=>$User,
														'Roles'=>$Roles,
														'updateprofile'=>encode(0),
														'DEPARTMENTS'=>$DEPARTMENTS,
														'DESIGNATIONS'=>$DESIGNATIONS,
														'PAGE_TITLE'=>"Edit User"]);
			} else {
				session()->flash('errormessage',"This is not the page you are looking for.");
				return view('admin.users.errorpage');
			}
		} else {
			return view('admin.users.modifyuser',[	'UserInfo'=>(new User),
													'Roles'=>$Roles,
													'updateprofile'=>encode(0),
													'DEPARTMENTS'=>$DEPARTMENTS,
													'DESIGNATIONS'=>$DESIGNATIONS,
													'PAGE_TITLE'=>"Edit User"]);
		}
	}



	/**
	* Function Name : editprofile
	* @param string $UID
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function editprofile(Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminUserModify;
		CheckTransactionAccess($this->TRANSACTION_ID);
		$Roles  			= Role::pluck("group_desc","group_code")->toArray();
		$DEPARTMENTS		= Parameter::retrieveParamerList(PARA_DEPARTMENT_TYPE_ID);
		$DESIGNATIONS		= Parameter::retrieveParamerList(PARA_DESIGNATION_TYPE_ID);
		$ID     			= GetLoginUserID();
		$User   			= User::find($ID);
		if (!empty($User)) {
			$User->encid = encode($User->adminuserid);
			return view('admin.users.modifyuser',[	'UserInfo'=>$User,
													'Roles'=>$Roles,
													'updateprofile'=>encode(1),
													'DEPARTMENTS'=>$DEPARTMENTS,
													'DESIGNATIONS'=>$DESIGNATIONS,
													'PAGE_TITLE'=>"Edit Profile"]);
		} else {
			session()->flash('errormessage',"This is not the page you are looking for.");
			return view('admin.users.errorpage');
		}
	}

	/**
	* Function Name : removeuser
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function removeuser(Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminUserModify;
		$HTTP_CODE  = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			$UID    = $request->get("adminuserid");
			$ID     = decode($UID);
			$User   = User::find($ID);
			if (!empty($User)) {
				$User->status = 'I';
				$User->save();
				SaveAdminActionLog((new AdminActionLog)->actionDeleteAdminUser,$User->id,"User information removed");
				return response()->json(['status' => 0, 'message' => "Admin user removed !!!"]);
			} else {
				return response()->json(['status' => 1, 'message' => "Please select valid record."]);
			}
		} else {
			return response()->json(['status' => 1, 'message' => UNAUTHORIZED_ACCESS_MESSAGE]);
		}
	}

	/**
	* Function Name : saveuser
	* @param string $UID
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function saveuser($UID="",Request $request)
	{
		$ID 		= "";
		$ModelID	= "";
		if (!empty($UID)) {
			$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminUserModify;
			$ID     = decode($UID);
			$User   = User::find($ID);
			if (empty($User)) {
				return view('admin.users.errorpage');
			}
		} else {
			$this->TRANSACTION_ID = (new AdminTransaction)->TrnEditAdminUser;
		}
		CheckTransactionAccess($this->TRANSACTION_ID);
		if (!empty($User)) {
			$ModelID = ",".$ID.",adminuserid";
		}
		$CHANGE_PASSWORD    = $request->get('CHANGE_PASSWORD');
		$updateprofile    	= decode($request->get('updateprofile'));
		$SAVE_PASSWORD      = 0;
		$arrValidation      = [ 'username'      		=> 'required|regex:/[0-9A-Za-z]/|min:5|unique:'.RDADMIN_TBL_USER.',username'.$ModelID,
								'display_name'  		=> 'required|regex:/[0-9A-Za-z]/|min:3|max:20',
								'email'         		=> 'nullable|email|max:255|unique:'.RDADMIN_TBL_USER.',email'.$ModelID,
								'status'        		=> 'required|min:1|max:1',
								'para_department_id'    => 'nullable|exists:'.RDADMIN_TBL_PARAMETER.',para_id',
								'para_designation_id'   => 'nullable|exists:'.RDADMIN_TBL_PARAMETER.',para_id',
								'mobile'        		=> 'nullable|regex:/[0-9]{10}/'];
		if (!$updateprofile) {
			$arrValidation['user_type'] = 'required|exists:'.RDADMIN_TBL_USERTYPES.',group_code';
		}
		if (empty($ID) || $CHANGE_PASSWORD) {
			$SAVE_PASSWORD = 1;
			$arrValidation['password'] = 'required|min:6|required_with:password_confirmation|same:password_confirmation';
		}
		$validator = Validator::make($request->all(),$arrValidation);
		if ($validator->fails()) {
			$messages   = $validator->messages();
			return response()->json(['status' => 1, 'message' => implode("<br />",$messages->all())]);
		}
		else
		{
			$NewUser    = 0;
			if (empty($User)) {
				$User       = new User;
				$NewUser    = 1;
			}
			if (!$updateprofile) {
				$user_type = $request->get('user_type');
			} else {
				$user_type = $User->user_type;
			}
			$User->username     		= $request->get('username');
			$User->email        		= $request->get('email');
			$User->firstname    		= $request->get('firstname');
			$User->lastname     		= $request->get('lastname');
			$User->address1     		= $request->get('address1');
			$User->address2     		= $request->get('address2');
			$User->city         		= $request->get('city');
			$User->zip          		= $request->get('zip');
			$User->mobile       		= $request->get('mobile');
			$User->status       		= $request->get('status');
			$User->user_type    		= $user_type;
			$User->para_department_id   = $request->get('para_department_id');
			$User->para_designation_id  = $request->get('para_designation_id');
			$User->display_name 		= $request->get('display_name');
			if ($SAVE_PASSWORD) {
				$User->password = passencrypt($request->get("password"));
			}
			$User->save();
			if (!$NewUser) {
				SaveAdminActionLog((new AdminActionLog)->actionAddAdminUser,$User->id,"User information added");
			} else {
				SaveAdminActionLog((new AdminActionLog)->actionEditAdminUser,$User->id,"User information updated");
			}
			$successmessage = "User information saved !!!";
			if ($updateprofile) {
				$successmessage = "Profile information saved !!!";
			}
			return response()->json(['status' => 0, 'message' => $successmessage]);
		}
	}

	/**
	* Function Name : edituserpermission
	* @param string $UID
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function edituserpermission($UID="",Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnUserRights;
		$HTTP_CODE = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE)
		{
			if ($request->isMethod('post'))
			{
				$ID             = decode($UID);
				$User           = User::find($ID);
				if (!empty($User)) {
					$permissions = $request->get("permissions");
					if (!in_array((new AdminTransaction)->TrnWelcomeAdmin,$permissions)) {
						array_push($permissions,(new AdminTransaction)->TrnWelcomeAdmin);
					}
					$User->SetAccessRights($ID,$permissions);
					SaveAdminActionLog((new AdminActionLog)->actionModifyUserRights,$User->id,"User permissions updated");
					session()->flash('success',"User permission updated.");
					return redirect(route("admin-user-right",[$UID]));
				} else {
					session()->flash('errormessage',"This is not the page you are looking for.");
					return view('admin.users.errorpage');
				}
			}
			$ID             = decode($UID);
			$User           = User::find($ID);
			$MenuGroupItems = (new AdminTransaction)->getModuleWisePermission();
			$UserPermission = $User->GetAccessRights($ID);
			if (!empty($User)) {
				$ViewParams = [	'UserInfo'=>$User,
								'MenuGroupItems'=>$MenuGroupItems,
								'UserPermission'=>$UserPermission,
								'PAGE_TITLE'=>"Manage User Rights"];
				return view('admin.users.userrights',$ViewParams);
			} else {
				return view('admin.users.errorpage');
			}
		} else {
			return view('admin.not_authorized');
		}
	}

	/**
	* Function Name : manageuserrights
	* @param string $UID
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function manageuserrights(Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdvancedUserRights;
		$HTTP_CODE = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE)
		{
			$MenuGroupItems = (new AdminTransaction)->getModuleWisePermission();
			$AdminUsers     = User::select(DB::raw("CONCAT(display_name,' (',username,')') as Admin_User_Name"),"adminuserid")->where("status","A")->pluck("Admin_User_Name","adminuserid")->toArray();
			if ($request->isMethod('post'))
			{
				$ID         = $request->get("adminuserid");
				$User       = User::find($ID);
				$hdnaction  = $request->get("hdnaction");
				if (!empty($User)) {
					if ($hdnaction == "save-permission") {
						$permissions = $request->get("permissions");
						if (!in_array((new AdminTransaction)->TrnWelcomeAdmin,$permissions)) {
							array_push($permissions,(new AdminTransaction)->TrnWelcomeAdmin);
						}
						$User->SetAccessRights($ID,$permissions);
						SaveAdminActionLog((new AdminActionLog)->actionModifyUserRights,$User->id,"User permissions updated");
						session()->flash('success',"User permission updated.");
						return redirect(route("manage-user-rights"));
					} else {
						$UserPermission = $User->GetAccessRights($ID);
						$ViewParams     = [ 'MenuGroupItems'=>$MenuGroupItems,
											'UserPermission'=>$UserPermission,
											'UID'=>$ID,
											'PAGE_TITLE'=>"Manage User Rights",
											'AdminUsers'=>$AdminUsers];
						return view('admin.users.manageuserrights',$ViewParams);
					}
				} else {
					session()->flash('errormessage',"This is not the page you are looking for.");
					return view('admin.users.errorpage');
				}
			}
			$UserPermission = array();
			$UID            = 0;
			$ViewParams     = [ 'MenuGroupItems'=>$MenuGroupItems,
											'UserPermission'=>$UserPermission,
											'UID'=>$UID,
											'PAGE_TITLE'=>"Manage User Rights",
											'AdminUsers'=>$AdminUsers];
			return view('admin.users.manageuserrights',$ViewParams);
		} else {
			session()->flash('errormessage',UNAUTHORIZED_ACCESS_MESSAGE);
			return view('admin.not_authorized');
		}
	}

	/**
	* Function Name : exportData
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function exportData(Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnAdminUserList;
		$HTTP_CODE = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE)
		{
			$path = public_path().'/'.'excel/';
			if (!file_exists($path)) {
				File::makeDirectory($path, $mode = 0777, true, true);
			}
			$keyword 		= $request->get("keyword");
			$filename   	= 'Adminusers';
			$header			= ['Username','Name','Email','Role','Department','Designation','Mobile','Status','Created','Updated'];
			$Users 			= User::select(	RDADMIN_TBL_USER.'.username',RDADMIN_TBL_USER.'.display_name',RDADMIN_TBL_USER.'.email',
											'UT.group_desc as user_type',"DP.para_value AS Department","DS.para_value AS Designation",
											RDADMIN_TBL_USER.'.mobile',RDADMIN_TBL_USER.'.status',
											RDADMIN_TBL_USER.'.created_at',RDADMIN_TBL_USER.'.updated_at')
									->leftjoin(RDADMIN_TBL_USERTYPES." as UT",RDADMIN_TBL_USER.".user_type","=","UT.group_code")
									->leftjoin(RDADMIN_TBL_PARAMETER." as DP",RDADMIN_TBL_USER.".para_department_id","=","DP.para_id")
									->leftjoin(RDADMIN_TBL_PARAMETER." as DS",RDADMIN_TBL_USER.".para_designation_id","=","DS.para_id");
			if (!empty($keyword)) {
				$Users->where(function ($query) use ($keyword) {
					$query->where(RDADMIN_TBL_USER.'.username', 'LIKE', '%'.$keyword.'%')
						->orWhere(RDADMIN_TBL_USER.'.mobile', 'LIKE', '%'.$keyword.'%')
						->orWhere(RDADMIN_TBL_USER.'.display_name', 'LIKE', '%'.$keyword.'%')
						->orWhere(RDADMIN_TBL_USER.'.email', 'LIKE', '%'.$keyword.'%')
						->orWhere(RDADMIN_TBL_USER.'.status', 'LIKE', '%'.$keyword.'%');
				});
			}
			$UserData 		= $Users->get();
			$finalExcel 	= array();
			foreach ($UserData as $UserRow)
			{
				$USER_STATUS	= ($UserRow->status = 'A')?"Active":"In-Active";
				$Created 		= dateFormat($UserRow->created_at,LIST_DATETIME_FORMAT);
				$Updated 		= dateFormat($UserRow->updated_at,LIST_DATETIME_FORMAT);
				$finalExcel[] 	= array("Username"=>$UserRow->username,
										"Name"=>$UserRow->display_name,
										"Email"=>$UserRow->email,
										"Role"=>$UserRow->user_type,
										"Department"=>$UserRow->Department,
										"Designation"=>$UserRow->Designation,
										"Mobile"=>$UserRow->mobile,
										"Status"=>$USER_STATUS,
										"Created"=>$Created,
										"Updated"=>$Updated);
			}
			$excel 			= Excel::create($filename, function ($excel) use ($finalExcel,$header,$request) {
									$excel->setTitle('Adminusers');
									$excel->setCreator(config('app.name'))->setCompany(config('app.name'));
									$excel->sheet('Adminusers', function ($sheet) use ($finalExcel, $header) {
										$sheet->fromArray($finalExcel);
									});
								})->store('xlsx',$path);
			if (file_exists($path.$filename.".xlsx"))
			{
				$filecontent = file_get_contents($path.$filename.".xlsx");
				@unlink($path.$filename.".xlsx");
				header('Content-type: application/x-msdownload; charset=utf-16');
				header('Content-Disposition: attachment; filename='.$filename.'.xlsx');
				header('Pragma: no-cache');
				header('Expires: 0');
				echo $filecontent;
				die;
			}
		} else {
			session()->flash('errormessage',UNAUTHORIZED_ACCESS_MESSAGE);
			return view('admin.not_authorized');
		}
	}

	public function manageuserpassword()
	{
		$ViewParams = ['PAGE_TITLE'=>"Manage Users"];
		session()->flash('errormessage',"This is not the page you are looking for.");
		return view('admin.users.errorpage',$ViewParams);
		/*
		$Users 	= User::select(	RDADMIN_TBL_USER.'.adminuserid',RDADMIN_TBL_USER.'.username')
					->leftjoin(RDADMIN_TBL_USERTYPES." as UT",RDADMIN_TBL_USER.".user_type","=","UT.group_code")
					->leftjoin(RDADMIN_TBL_PARAMETER." as DP",RDADMIN_TBL_USER.".para_department_id","=","DP.para_id")
					->leftjoin(RDADMIN_TBL_PARAMETER." as DS",RDADMIN_TBL_USER.".para_designation_id","=","DS.para_id")
					->whereNotIn(RDADMIN_TBL_USER.".adminuserid",[1])
					->get();
		if (!empty($Users)) {
			foreach ($Users as $User)
			{
				$User->password 	= passencrypt($User->username);
				$User->updated_at	= date("Y-m-d H:i:s");
				$User->save();
			}
		}
		*/
	}
}
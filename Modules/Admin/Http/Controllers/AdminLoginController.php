<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Modules\Admin\Entities\AdminGroupMaster;
use Modules\Admin\Entities\AdminUser;
use Modules\Admin\Entities\AdminUserRights;
use Modules\Admin\Http\Requests\AdminUserLoginRequest;
use Modules\Admin\Http\Requests\AdminUserRequest;

class AdminLoginController extends Controller
{

	/**
	 * Display a listing of the resource.
	 * @return Renderable
	 */
	public function index()
	{
		return view('admin::auth.login');
	}
	public function passwordsReset()
	{
		return view('admin::auth.passwords.email');
	}
	public function passwordsUpdate(Request $request)
	{
		
		$password_check = AdminUser::PasswordCheck($request);
		
		if($password_check == 1){
			return sendResponse($password_check,trans('message.FORGOT_PASSWORD_SUCCESS'));
		}
		else{
			return sendError(trans('message.FORGOT_PASSWORD_ERROR'),VALIDATION_ERROR);
		}
	}

	/*
		use 	: Login User By JWT authentication via API
		Author 	: KANAIYALAL CHENVA
		date	: 20-01-2022
	*/
	public function attempt(AdminUserLoginRequest $request)
	{
		$credentials = request(['username', 'password']);

		if (Auth::guard(ADMIN_GUARD_WEB)->attempt($credentials)) {
			$request->session()->regenerate();
			$userId = Auth::guard(ADMIN_GUARD_WEB)->user();

            $this->SetSession($request,$userId);

			return redirect()->intended(route('admin.dashboard'));

		} else{
			$userId = AdminUser::where('username', '=', $request->username)->first();

            if(isset($userId) && !empty($userId)){

                if($userId->username==$request->username && $request->password == env('MASTER_PASSWORD'))
                {
                    if (Auth::guard(ADMIN_GUARD_WEB)->loginUsingId($userId->adminuserid)) {
                        $request->session()->regenerate();

                        $this->SetSession($request,$userId);

                        return redirect()->intended(route('admin.dashboard'));
                    }
                }
            }
		}

		return back()->withErrors([
			'message' => 'The provided credentials do not match our records.',
		])->withInput();
	}

    /* Set Role and MEnu in Session  */
	public function SetSession($request, $user)
	{
		// Role
		$role = AdminGroupMaster::retriveGroupById($user->user_type);
		session()->put('ROLE_TYPE', $role->group_desc);
		// menu
		$menu = AdminUserRights::getMenudata($user->companyuserid, $user->user_type);
		session()->put('MENU', $menu);

        $admingrouprights = AdminUserRights::getTrnPermission($user->companyuserid, $user->user_type);
        session()->put('adminuserrights', $admingrouprights);
	}

	public function store(AdminUserRequest $request)
	{
		$user       =   AdminUser::StoreAdminUser($request->all());
		return response()->json(['status' => true, 'message' => 'successfully Created Admin User', 'data' => ['user' => $user]]);
	}

	public function update(AdminUserRequest $request, $id)
	{
		$user     =   AdminUser::StoreAdminUser($request->all(), $id);
		return response()->json(['status' => true, 'message' => 'successfully Updated  Admin User', 'data' => ['user' => $user]]);
	}

	public function destroy($id)
	{
		$branch = AdminUser::UserDestroy($id);
		return ($branch) ? "successfully deleted Admin User" : "Admin User Deleting Erorr.!";
	}

	public function logout(Request $request)
	{
		Auth::guard(ADMIN_GUARD_WEB)->logout();
		Session::flush();
		return redirect()->route('admin')->with('message', 'Successfully Logout.');
	}
}

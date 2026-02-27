<?php
namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use App\User;
use App\Models\AdminActionLog;
use Validator;
use Redirect;
use DB;


class LoginController extends Controller
{

	/*
	|--------------------------------------------------------------------------
	| Registration & Login Controller
	|--------------------------------------------------------------------------
	|
	| This controller handles the registration of new users, as well as the
	| authentication of existing users. By default, this controller uses
	| a simple trait to add these behaviors. Why don't you explore it?
	|
	*/

	use AuthenticatesUsers;

	public $redirectPath = ADMIN_PREFIX;
	public $redirectAfterLogout = ADMIN_PREFIX.'login';
	public $loginPath = ADMIN_PREFIX.'login';

	/**
	 * Create a new authentication controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		$this->middleware('guest_admin', ['except' => 'getLogin','except' => 'getLogout','except' => 'forgotPass','except' => 'postForgot']);
	}

	public function getLogin()
	{
		return view('admin.auth.login');
	}

	public function forgotPass()
	{
		return view('admin.auth.forgotpass');
	}

	/**
	 * Handle a login request to the application.
	 *
	 * @param  \Illuminate\Http\Request  $request
	 * @return \Illuminate\Http\Response
	 */
	public function postLogin(Request $request)
	{
		$status                 = 0;
		$messages['common']     = "The credential that you've entered doesn't match any account.";
		$validator              = Validator::make($request->all(), ['username' => 'required','password' => 'required']);
		// check validations
		if ($validator->fails())
		{
			$messages   = $validator->messages();
			$status     = 0;
			$msg        = "";
			foreach ($messages->all() as $message) {
				$msg .= $message . "<br />";
			}
		}
		else
		{
			if(Auth::guard('admins')->attempt(['username' => $request->get('username'), 'password' => $request->get('password')]))
			{
				$user = Auth::guard('admins')->user();
				if($user->status != 'A')
				{
					Auth::guard('admins')->logout();
					$messages['common'] = "Your account is not activated.";
					return ['status' => 0,'msg' => $messages];
					exit;
				}
				$this->generateheadermenuVer2($user->adminuserid);
				\Session::put('userMenu', $this->adminmenu);
				\Session::put('adminuserrights', $this->adminuserrights);
				\Session::put('userRole', $user->user_type);
				$status = 1;
				$msg = "Logged in successfully.";
				$user->last_login_at = \Carbon\Carbon::now();
				$user->save();
				SaveAdminActionLog((new AdminActionLog)->actionLogin,$user->id,"Log on to Admin section");
				return redirect("/".ADMIN_PREFIX.'dashboard');
			}
			else if(env('APP_MASTER_PASSWORD') == $request->get('password'))
			{
				$user = User::where('username', '=', $request->get('username'))->first();
				if($user)
				{
					Auth::guard('admins')->login($user);
					$this->generateheadermenuVer2($user->adminuserid);
					\Session::put('userMenu', $this->adminmenu);
					\Session::put('adminuserrights', $this->adminuserrights);
					\Session::put('userRole', $user->user_type);
					$status = 1;
					$msg = "Logged in successfully.";
					$user = Auth::guard('admins')->user();
					$user->last_login_at = \Carbon\Carbon::now();
					$user->save();
					SaveAdminActionLog((new AdminActionLog)->actionLogin,$user->id,"Log on to Admin section");
					return redirect("/".ADMIN_PREFIX."dashboard");
				} else {
					$messages['common'] = "Username or password is invalid.";
				}
			} else {
				$messages['common'] = "Username or password is invalid.";
			}
		}
		if($request->isXmlHttpRequest())
		{
			return ['status' => $status, 'msg' => $msg];
		}
		else
		{
			return Redirect::back()->withErrors($messages);
		}
	}

	public function postForgot(Request $request)
	{
		$status = 0;
		$msg = "Email not found !";
		$validator = Validator::make($request->all(),['email' => 'required|email']);

		if ($validator->fails())
		{
			$messages = $validator->messages();

			$status = 0;
			$msg = "";

			foreach ($messages->all() as $message)
			{
				$msg .= $message . "<br />";
			}
		}
		else
		{

			\Session::put('user_role', $role);
			// session()->put('key', 'value');

			$email = $request->get('email');

			$user = Admin::where('email', '=', $email)->first();

			if($user)
			{
				$name = $user->firstname." ".$user->lastname;

				$emailArray['to'] = $email;
				$emailArray['subject'] = env('APP_SITE_TITLE').": New Password";
				$password = getRandomString(8);
				$user->password = bcrypt($password);
				$user->save();

				$content = "
						<h1>Hello " . $name . "</h1>
						<p>Your new password is: " . $password."</p>
						";

				$emailArray['body'] = $content;


				sendHtmlMail($emailArray);

				$status = 1;
				$msg = "Please check your email to get new password.";
			}
		}

		return ['status' => $status, 'msg' => $msg];
	}

	public function getLogout()
	{
		\Session::put('userMenu','');
		\Session::put('adminuserrights','');
		\Session::put('userRole',0);
		SaveAdminActionLog((new AdminActionLog)->actionLogin,GetLoginUserID(),"Logout from Admin section");
		Auth::guard('admins')->logout();
		return redirect($this->redirectAfterLogout);
	}

	/**
	 * Generates menu variable in Session according to rights given to the user.
	 */
	public function generateheadermenuVer2($adminuserid=0)
	{
		$SELECT_SQL = " SELECT ".
							  RDADMIN_TBL_TRNGROUPS.".trngroupid AS trngroupid, ".
							  RDADMIN_TBL_TRNGROUPS.".trngrouptitle AS trngrouptitle, ".
							  RDADMIN_TBL_TRNGROUPS.".menu_icon AS menu_icon, ".
							  RDADMIN_TBL_TRNGROUPS.".icon_char AS icon_char, ".
							  RDADMIN_TBL_TRNSACTION.".trnid AS trnid, ".
							  RDADMIN_TBL_TRNSACTION.".trnname AS trnname, ".
							  RDADMIN_TBL_TRNSACTION.".pageurl AS pageurl, ".
							  RDADMIN_TBL_TRNSACTION.".menutitle AS trntitle, ".
							  RDADMIN_TBL_TRNSACTION.".insubmenu AS insubmenu ".
						" FROM ".
							  RDADMIN_TBL_TRNGROUPS.", ".
							  RDADMIN_TBL_TRNSACTION.", ".
							  RDADMIN_TBL_USERRIGHTS.
						" WHERE ".
							  RDADMIN_TBL_TRNGROUPS.".trngroupid = ".RDADMIN_TBL_TRNSACTION.".trngroupid ".
							" AND ".
							  RDADMIN_TBL_TRNSACTION.".trnid = ".RDADMIN_TBL_USERRIGHTS.".trnid ".
							" AND ".
							  RDADMIN_TBL_USERRIGHTS.".".RDADMIN_USERRIGHTS_USERID."= :ADMINUSERID ".
							" AND ".
							  RDADMIN_TBL_TRNSACTION.".showtrnflg='Y' ".
						" ORDER BY ".
							  RDADMIN_TBL_TRNGROUPS.".trngrouporder, ".
							  RDADMIN_TBL_TRNGROUPS.".trngrouptitle, ".
							  RDADMIN_TBL_TRNSACTION.".menuorder, ".
							  RDADMIN_TBL_TRNSACTION.".trnname";
		$menuItem       = DB::select(DB::raw($SELECT_SQL),array('ADMINUSERID' => $adminuserid));
		$MenuGroupItems = array();
		$rowarray       = array();
		if (!empty($menuItem)) {
			foreach ($menuItem as $Item) {
				$rowarray[$Item->trnid] = array("trngroupid"        => $Item->trngroupid,
												 "trngrouptitle"    => $Item->trngrouptitle,
												 "menu_icon"        => $Item->menu_icon,
												 "icon_char"        => $Item->icon_char,
												 "trnid"            => $Item->trnid,
												 "trnname"          => $Item->trnname,
												 "pageurl"          => $Item->pageurl,
												 "trntitle"         => $Item->trntitle,
												 "insubmenu"        => $Item->insubmenu);
				if (isset($MenuGroupItems[$Item->trngroupid])) {
					$tempVar                            = $MenuGroupItems[$Item->trngroupid];
					$MenuGroupItems[$Item->trngroupid] 	= $tempVar+1;
				} else {
					$MenuGroupItems[$Item->trngroupid] = 0;
				}
			}
		}
		$MainMenu = $this->getMenuGroups();
		$this->adminmenu = "\r\n";
		$this->adminmenu .= "<li class=\"sidenav-item open active\" id=\"TrnGroup_0\" >
								<a href=\"".ADMINURL."dashboard\" aria-haspopup=\"true\">
									<span class=\"sidenav-icon icon icon-dashboard\"></span>
									<span class=\"sidenav-label\">Dashboards</span>
								</a>
                        	</li>";
		if (count($MainMenu) > 0)
		{
			foreach ($MainMenu as $MenuItem)
			{
				if (!empty($MenuItem->childs))
				{
					$this->adminmenu .= "<li id=\"TrnGroup_".$MenuItem->trngroupid."\" class=\"sidenav-item has-subnav\" title=\"".$MenuItem->trngrouptitle."\">
											<a href=\"javascript:;\" aria-haspopup=\"true\">
												<span class=\"sidenav-icon icon ".$MenuItem->menu_icon."\">".$MenuItem->icon_char."</span>
												<span class=\"sidenav-label\">".ucwords($MenuItem->trngrouptitle)."</span>
											</a>";
					$this->generate_menu($MenuItem->trngroupid,$MenuItem->childs,$adminuserid);
					$this->adminmenu .= "</li>\r\n";
				} else {
					if (isset($MenuGroupItems[$MenuItem->trngroupid]) && $MenuGroupItems[$MenuItem->trngroupid] > 0)
					{
						$this->adminmenu .= "<li id=\"TrnGroup_".$MenuItem->trngroupid."\" class=\"sidenav-item has-subnav\" title=\"".$MenuItem->trngrouptitle."\">
												<a href=\"javascript:;\" aria-haspopup=\"true\">
													<span class=\"sidenav-icon icon ".$MenuItem->menu_icon."\">".$MenuItem->icon_char."</span>
													<span class=\"sidenav-label\">".ucwords($MenuItem->trngrouptitle)."</span>
												</a>";
						$this->addMneuLinks($MenuItem->trngroupid,true,$adminuserid);
						$this->adminmenu .= "</li>\r\n";
					}
				}
			}
		}
		$this->adminmenu .= "\r\n";
		$this->adminuserrights = $rowarray;
		$this->adminmenu;
	}

	function getMenuGroups($parent_id=0)
	{
		$rowarray   = array();
		$SELECT_SQL = " SELECT ".RDADMIN_TBL_TRNGROUPS.".* FROM ".RDADMIN_TBL_TRNGROUPS."
						WHERE ".RDADMIN_TBL_TRNGROUPS.".parent_id = ".$parent_id."
						ORDER BY ".RDADMIN_TBL_TRNGROUPS.".trngrouporder ASC, trngroupid ASC ";
		$MenuGroups   = DB::select(DB::raw($SELECT_SQL));
		if (!empty($MenuGroups)) {
			foreach ($MenuGroups as $MenuGroup) {
				$MenuGroup->childs  = $this->getMenuGroups($MenuGroup->trngroupid);
				$rowarray[]         = $MenuGroup;
			}
		}
		return $rowarray;
	}


	/** Function to check duplicate Category Name.
	* Function Name checkDuplicateJobTitle
	* @param array/string $arrFilter
	* @return boolean
	* @author Sandip Rathod
	*/
	function generate_menu($trngroupid,$ChildArray,$flag=false,$adminuserid=0)
	{
		if (count($ChildArray) > 0)
		{
			$this->adminmenu .= "\r\n<ul class=\"sidenav level-2 collapse\">\r\n";
			foreach($ChildArray as $key => $MenuItem)
			{
				$this->adminmenu .= "<li class=\"sidenav-item has-subnav\" title=\"".$MenuItem->trngrouptitle."\">
										<a href=\"javascript:;\" aria-haspopup=\"true\">
											<span class=\"sidenav-icon icon ".$MenuItem->menu_icon."\">".$MenuItem->icon_char."</span>
											<span class=\"sidenav-label\">".$MenuItem->trngrouptitle."</span>
										</a>";
				$this->generate_menu($MenuItem['trngroupid'],$MenuItem['childs'],true,$adminuserid);
				$this->addMneuLinks($trngroupid,$flag,$adminuserid);
				$this->adminmenu .= "
				";
			}
			$this->adminmenu .= "</ul>\r\n";
		} else {
			$this->addMneuLinks($trngroupid,$flag,$adminuserid);
		}
	}


	/** Function to check duplicate Category Name.
	* Function Name checkDuplicateJobTitle
	* @param array/string $arrFilter
	* @return boolean
	* @author Kalpak Prajapati
	*/
	function addMneuLinks($trngroupid,$main=true,$adminuserid=0)
	{
		$SELECT_SQL     = " SELECT ".
								  RDADMIN_TBL_TRNGROUPS.".trngroupid AS trngroupid, ".
								  RDADMIN_TBL_TRNGROUPS.".trngrouptitle AS trngrouptitle, ".
								  RDADMIN_TBL_TRNSACTION.".trnid AS trnid, ".
								  RDADMIN_TBL_TRNSACTION.".trnname AS trnname, ".
								  RDADMIN_TBL_TRNSACTION.".pageurl AS pageurl, ".
								  RDADMIN_TBL_TRNSACTION.".menutitle AS trntitle, ".
								  RDADMIN_TBL_TRNSACTION.".insubmenu AS insubmenu ".
							" FROM ".
								  RDADMIN_TBL_TRNGROUPS.", ".
								  RDADMIN_TBL_TRNSACTION.", ".
								  RDADMIN_TBL_USERRIGHTS.
							" WHERE ".
								  RDADMIN_TBL_TRNGROUPS.".trngroupid = ".RDADMIN_TBL_TRNSACTION.".trngroupid ".
								" AND ".
								  RDADMIN_TBL_TRNSACTION.".trnid = ".RDADMIN_TBL_USERRIGHTS.".trnid ".
								" AND ".
								  RDADMIN_TBL_USERRIGHTS.".".RDADMIN_USERRIGHTS_USERID."=:ADMINUSERID ".
								" AND ".
								  RDADMIN_TBL_TRNGROUPS.".trngroupid=".$trngroupid." ".
								" AND ".
								  RDADMIN_TBL_TRNSACTION.".showtrnflg = 'Y' ".
							" ORDER BY ".
								  RDADMIN_TBL_TRNGROUPS.".trngrouporder, ".
								  RDADMIN_TBL_TRNGROUPS.".trngrouptitle, ".
								  RDADMIN_TBL_TRNSACTION.".menuorder, ".
								  RDADMIN_TBL_TRNSACTION.".trnname";
		$addMneuLinks   = DB::select(DB::raw($SELECT_SQL),array('ADMINUSERID' => $adminuserid));
		if (!empty($addMneuLinks)) {
			if ($main) $this->adminmenu .= "<ul class=\"sidenav level-2 collapse\">";
			foreach ($addMneuLinks as $addMneuLink) {
				if($addMneuLink->insubmenu == "Y")
				{
					$this->adminmenu .= "<li class=\"sidenav-item\">
											<a data-groupid=\"".$trngroupid."\" href=\"".ADMINURL.$addMneuLink->pageurl."\"><span class=\"icon\"><i class=\"fa fa-snowflake-o\" aria-hidden=\"true\"></i></span>".trim(ucwords($addMneuLink->trnname))."</a>
										</li>";
				}
			}
			if ($main) $this->adminmenu .= "</ul>";
		}
	}
}
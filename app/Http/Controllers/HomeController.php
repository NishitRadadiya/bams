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
use Carbon;

class HomeController extends Controller
{
	use AuthenticatesUsers;

	public $redirectPath = '';
	public $redirectAfterLogout = '';
	public $start_date;
	public $end_date;
	public $DateRange;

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
	public function index(Request $Request)
	{
		return view('home.landingpage2');
	}
}
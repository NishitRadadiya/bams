<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\UserActivityMatrixMaster;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Admin\Entities\CompanyUser;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Auth;
use Session;
class ApprovePoInBulk extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'ApprovePoInBulk';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Approve Po in Bulk';

	/**
	 * Create a new command instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Execute the console command.
	 *
	 * @return mixed
	 */
	public function handle(Request $request)
	{
		ini_set("memory_limit", "-1");
		echo "\r\n--StartTime::".date("Y-m-d H:i:s")."--\r\n";
		$STATUS		= 1;
		$POIDS 		= array(36038,36039,36040,36014,35951,36009,35955,35904,35902,35903,35905,35948,35907,35906,35938,35908,35949,35939,35942,35933,35934,35936,35940,35941,35944,35943,35946,35945,35947,35954,35950,35972,35952,35957,35958,35956,35970,35959,35966,35960,35965,35968,35969,35962,35961,35964,35973,35967,35971,35978,35977,35974,35980,35985,35982,35984,35976,35975,35981,35986,35979,35983,35990,35988,35989,36005,35992,35987,35991,36003,36016,36007,36008,36012,36004,35993,36010,36013,36011,36015,36017,36018,35812,35868,35909,35911,35910,35912,35913,35914,35915,35916,35917,35918,35919,35920,35921,35922,35923,35925,35926,35924,35901,35899,35898,35900,35896,35897,35890,35891,35895,35893,35894,35889,35886,35885,35888,35887,35884,35821,35817,35816,35818,35883,35878,35826,35849,35824,35825,35828,35882,35880,35879,35881,35837,35827,35833,35830,35850,35852,35848,35847,35841,35836,35831,35832,35839,35846,35844,35840,35843,35842,35856,35851,35853,35859,35860,35863,35864,35861,35873,35874,35875,35876,35877,35781,35782,35784,35790,35791,35792);
		$USERID 	= 849;
		$user 		= CompanyUser::find($USERID);
		$group_id 	= $user->group_id;
		$request->request->add(['approve_flag' => $STATUS,'status'=> $STATUS, 'user' => $user]);
		if (!empty($POIDS)) {
			foreach ($POIDS as $key => $po_id) {
				$data 	= VendorPO::approvePO($request,$po_id,$USERID,COMPANY_USER_TYPE,$group_id,$user->orange_hrms_code);
			}
		}
		echo "\r\n--EndTime::".date("Y-m-d H:i:s")."--\r\n";
	}
}
<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use DataTables;


class StateMaster extends Model
{
	use HasFactory;

	protected $table = 'state_master';
	protected $primaryKey = 'state_id';
	protected $guarded = ['state_id'];

	public $timestamps = false;

    /*
		use 	: Get State List
		Author 	: KANAIYALAL CHENVA
		date	: 20-01-2022
	*/

	public static function getAll($id = null)
	{
		try {
			$state = self::all();
			if (isset($id) && !empty($id)) {
				$state = self::find($id);
			}
			if (!empty($state)) {
				return $state;
			}

			return [];
		} catch (\Exception $th) {
			return $th;
		}
	}

    /*
		use 	: Get State By Country List
		Author 	: KANAIYALAL CHENVA
		date	: 20-01-2022
	*/

	public static function getStateBycountry($country_id)
	{
		try {
			if (isset($country_id) && !empty($country_id)) {
				$state = self::where(['country_id' => $country_id])->orderBy('state_name', 'ASC')->get();
			}
			if (!empty($state)) {
				return $state;
			}

			return [];
		} catch (\Exception $th) {
			return $th;
		}
	}

    public static function stateByName($request){
        if(isset($request->state) && !empty($request->state)){
            return self::where('state_name','LIKE',"%{$request->state}%")->get();
        }
        return [];
    }


    /*
	Use 	: To check State Exists or not
	Author 	: Hasmukhi Patel
	Date 	: 10 July 2020
	*/
	public static function checkStateExists($state){
		$state_data				= self::where(DB::raw('LOWER(state_name)'),strtolower($state))->get();
		if($state_data->count() > 0){
			foreach($state_data as $state){
				$state_id = $state->state_id;
			}
		} else {
			$state_id = 0;
		}
		return $state_id;
	}

	/*
	Use 	: To Insert Store city data
	Author 	: Axay Shah
	Date 	: 08 July 2020
	*/
	public static function AddStateData($stateName,$country_id=0,$status=Inactive){
		$id 					= 0;
		$state_data 			= self::checkStateExists($stateName);
		if($state_data != 0){
			$id = $state_data;
		}
		return $id;
	}

	/*
	Use 	: Autocomplate State List
	Author 	: Arun
	Date 	: 21 July 2022
	*/
	public static function getStateList($request){

		$result = [];
		$keyword 	= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");
		$country_id = (isset($request->country_id) && (!empty($request->country_id)) ? $request->country_id : 1);

		$data = self::select('state_id','state_name')->where('country_id', $country_id)->where('status','A')->take(10);
		if (isset($keyword) && !empty($keyword)) {

			$data->where("state_name","LIKE","%".trim($keyword)."%");
		}
		$result = $data->get();
		return $result;
	}

	/*
	Use 	: Get State List DropDown
	Author 	: Nishit
	Date 	: 22/11/2024
	*/
	public static function getStateAll()
	{
		$state = self::orderBy("state_name","ASC")->get();
		return $state;
	}


		/*
	Use 	: Save State 
	Author 	: Nishit
	Date 	: 25/11/2024
	*/
	public static function addState($request)
	{
		// DB::beginTransaction();
		try {
			$user     							= Auth()->guard(COMPANY_GUARD_WEB)->user();
			$id                 				= (isset($request->id) && !empty($request->id)) ? $request->id : 0;
			$stateObject 						= (!empty($id)) ? self::find($id) : new self;
			$stateObject->state_name            = (isset($request->state_name) && !empty($request->state_name)) ? trim($request->state_name) : 0;
			$stateObject->country_id            = (isset($request->country_id) && !empty($request->country_id)) ? trim($request->country_id) : 0;
			$stateObject->status             	= (isset($request->status) && !empty($request->status)) ? trim($request->status) : "A";
			$stateObject->save();
			return $stateObject->state_id;
		} catch (\Exception $e) {
			// DB::rollback();
			return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
		}
	}

    /*
	Use 	: Get State list
	Author 	: Nishit
	Date 	: 25/11/2024
	*/
	public static function getStateListWeb($request,$user_id,$user_type){
		$data 			= self::getStateLists($request,$user_id,$user_type);
		$totalRecord 	= self::getStateLists($request,$user_id,$user_type,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord
			])
			->addIndexColumn()
			->editColumn('status',function($row) {
				if($row->status == 'A'){
					return "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Active'>A</span>";
				} else {
					return "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='InActive'>I</span>";
				}
			})
			->addColumn('action', function ($row) {
				$btn = '<button type="button" value="'. $row->state_id .'" class="btn btn-icon btn-xs p-0 btn-edit btn-link"><i class="fa fa-edit"></i></button>';
				return $btn;
			})
			->rawColumns(['status','action'])
			->make(true);
	}

 	/*
	Use 	: Get City list
	Author 	: Nishit
	Date 	: 25/11/2024
	*/

	public static function getStateLists($request,$user_id=0,$user_type=0,$count=0){
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);

		$data 			= self::getStateQuery($request,$user_id,$user_type)->orderBy('state_id','desc');

		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if($count == 0) {
				$data 	= $data->skip($start)->take($length)->get();
			} 
			$result  = 	$data;
		}
		return $result;
	}

 	/*
	Use 	: Get State list
	Author 	: Nishit
	Date 	: 25/11/2024
	*/
	public static function getStateQuery($request, $user_id = 0, $user_type = COMPANY_USER_TYPE)
	{
		$query = DB::table('state_master')
			->join('country_master', 'state_master.country_id', '=', 'country_master.country_id')
			->select('state_master.*', 'country_master.country_name');
	
		if (isset($request->name) && !empty($request->name)) {
			$query->where(DB::raw("state_master.state_name"), 'LIKE', "%{$request->name}%");
		}
		if (isset($request->country_id) && $request->country_id != '') {
			// Specify the table name to avoid ambiguity
			$query->where('state_master.country_id', '=', $request->country_id);
		}
		if (isset($request->status) && $request->status != '') {
			$query->where('state_master.status', '=', $request->status);
		}
		
		return $query;
	}

}

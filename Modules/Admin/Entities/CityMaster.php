<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use DataTables;

class CityMaster extends Model
{
    use HasFactory;

    protected $table = 'city_master';
    protected $primaryKey = 'city_id';
    protected $guarded = ['city_id'];

    public $timestamps = false;

    /*
		use 	: Get State List
		Author 	: KANAIYALAL CHENVA
		date	: 27-01-2022
	*/
    public static function gecityBystate($state_id)
	{
		try {
			if (isset($state_id) && !empty($state_id)) {
				$state = self::where('state_id',$state_id)->orderBy('city', 'ASC')->get();
			}
			if (!empty($state)) {
				return $state;
			}

			return [];
		} catch (\Exception $th) {
			return $th;
		}
	}

    public static function cityByName($request){
        if(isset($request->city) && !empty($request->city)){
            return self::where('city','LIKE',"%{$request->city}%")->get();
        }
        return [];
    }

    /*
	Use 	: To chcek city exists or not
	Author 	: Axay Shah
	Date 	: 08 July 2020
	*/
	public static function checkCityExists($city,$state_id)
	{
		// $city_data				= self::where(DB::raw('LOWER(city)'),strtolower($city))->get();
		// if($city_data->count() > 0) {
		// 	foreach($city_data as $city) {
		// 		$location_id = $city->city_id;
		// 	}
		// } else {
		// 	$location_id = 0;
		// }
		// return $location_id;
        $city_data=self::where(['city'=>$city,'state_id'=>$state_id])->first();
        if(!empty($city_data)){
            return $city_data->city_id;
        }
        return 0;
	}


    /*
	Use 	: To Insert Store city data
	Author 	: Axay Shah
	Date 	: 08 July 2020
	*/
	public static function AddLocationData($cityName,$state_id=0,$stateName=null,$status=Inactive)
	{
		$id 					= 0;
		$city_data 				= self::checkCityExists($cityName,$state_id);
		if($city_data != 0){
            $id = $city_data;
		}
		else {
			$citys 				= new self;
			$citys->city 		= (isset($cityName) && !empty($cityName)) ? $cityName : null;
			$citys->state_id		= $state_id;
			$citys->state		= (isset($stateName) && !empty($stateName)) ? $stateName : null;
			$citys->status		= ($status == Inactive) ? Inactive : Active;
			if($citys->save()){
				$id =  $citys->city_id;
			}
		}
		return $id;
	}

	/*
	Use 	: Save City 
	Author 	: Nishit
	Date 	: 22/11/2024
	*/
	public static function addCity($request)
	{
		DB::beginTransaction();
		try {
			$user     							= Auth()->guard(COMPANY_GUARD_WEB)->user();
			$id                 				= (isset($request->id) && !empty($request->id)) ? $request->id : 0;
			
			$cityObject 						= (!empty($id)) ? self::find($id) : new self;
			$cityObject->city             	    = (isset($request->city) && !empty($request->city)) ? trim($request->city) : 0;
			$cityObject->state_id             	= (isset($request->state_id) && !empty($request->state_id)) ? trim($request->state_id) : 0;
			$cityObject->status             	= (isset($request->status) && !empty($request->status)) ? trim($request->status) : "A";
			$stateName							=	StateMaster::select('state_name')->where('state_id',$request->state_id)->value('state_name');
			$cityObject->state					= $stateName;
			$cityObject->save();
			
			return $cityObject->city_id;
		} catch (\Exception $e) {
			DB::rollback();
			return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
		}
	}

    /*
	Use 	: Get City list
	Author 	: Nishit
	Date 	: 22/11/2024
	*/
	public static function getCityListWeb($request,$user_id,$user_type){
		$data 			= self::getCityList($request,$user_id,$user_type);
		$totalRecord 	= self::getCityList($request,$user_id,$user_type,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord
			])
			->addIndexColumn()
			->editColumn('status',function($row) {
				if($row['status'] == 'A'){
					return "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Active'>A</span>";
				} else {
					return "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='InActive'>I</span>";
				}
			})
			->addColumn('action', function ($row) {
				$btn = '<button type="button" value="'.$row['city_id'].'" class="btn btn-icon btn-xs p-0 btn-edit btn-link"><i class="fa fa-edit"></i></button>';
				return $btn;
			})
			->rawColumns(['status','action'])
			->make(true);
	}

 	/*
	Use 	: Get City list
	Author 	: Nishit
	Date 	: 22/11/2024
	*/

	public static function getCityList($request,$user_id=0,$user_type=0,$count=0){
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);

		$data 			= self::getCityQuery($request,$user_id,$user_type)->orderBy('city_id','desc');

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
	Use 	: Get City list
	Author 	: Nishit
	Date 	: 22/11/2024
	*/
	public static function getCityQuery($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$query 			= self::select('city_master.*');

		if(isset($request->name) && !empty($request->name)){
			$query->where(DB::raw("city_master.city"), 'LIKE', "%{$request->name}%");
		}
		if(isset($request->state_id) && $request->state_id!=''){
			$query->where(DB::raw("state_id"), '=', $request->state_id);
		}
		if(isset($request->status) && $request->status!=''){
			$query->where(DB::raw("status"), '=', $request->status);
		}
		return $query;
	}

}

<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\CityMaster;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\Entities\StateMaster;

class CityController extends Controller
{
    public function cityBystate($state_id){
        $citys = CityMaster::gecityBystate($state_id);
        if (!empty($citys)) {
            return response()->json(['status' => true,'data'=>$citys]);
        }
        return response()->json(['status'=>false,'data'=>[]]);
    }

    public function cityByname(Request $request){
        $city=CityMaster::cityByName($request);
        if($city){
            return response()->json(['status'=>true,'data'=>$city]);
        }
        return response()->json(['status'=>false,'data'=>$city]);
    }

    /*
	Use 	: Get State List DropDown
	Author 	: Nishit
	Date 	: 22/11/2024
	*/
    public function index(Request $request)
	{
		$states             = StateMaster::getStateAll();
		return view('company::city.index',compact('states'));
	}

    /*
	Use 	: Get City list
	Author 	: Nishit
	Date 	: 22/11/2024
	*/
    public function list(Request $request)
	{
		$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 		= COMPANY_USER_TYPE;
		$data 			= CityMaster::getCityListWeb($request,$userid,$user_type);
		return $data;
	}

    /*
	Use 	: Save City 
	Author 	: Nishit
	Date 	: 22/11/2024
	*/
    public function store(Request $request)
	{
		$cityGroup  =   CityMaster::addCity($request);
		if(!empty($cityGroup)){
			
			if(isset($request->id) && !empty($request->id)){
				return sendResponse($cityGroup,trans('message.CITY_UPDATED'));
			}
			return sendResponse($cityGroup,trans('message.CITY_CREATED'));
		}
		else{
			return sendError($cityGroup, trans('message.CITY_ERROR'));
		}
	}


	/*
	Use 	: Show City 
	Author 	: Nishit
	Date 	: 22/11/2024
	*/
    public function show(Request $request)
	{
		if(isset($request->id) && !empty($request->id)) {
			$id 				= $request->id;
			$city 	= CityMaster::where(['city_id'=>$id])->first();
			return sendResponse($city,'CITY DETAILS');
		}
		return sendError('Record Not Found');
	}
}

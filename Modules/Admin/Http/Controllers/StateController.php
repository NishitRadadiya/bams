<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\CountryMaster;
use Modules\Admin\Entities\StateMaster;
use Illuminate\Support\Facades\Auth;

class StateController extends Controller
{
    public function stateBycountry($country_id)
    {
        $state = StateMaster::getStateBycountry($country_id);
        if (!empty($state)) {
            return sendResponse($state,'State List');
        }
        return sendError('state list get error');
    }

    public function stateByname(Request $request){
        $state=StateMaster::stateByName($request);
        if($state){
            return sendResponse($state,'State List');
        }
        return sendError('state list get error');
    }

    /*
	Use 	: Get State List DropDown
	Author 	: Nishit
	Date 	: 25/11/2024
	*/
    public function index(Request $request)
	{
		$countries             = CountryMaster::getCountryAll();
		return view('company::state.index',compact('countries'));
	}

    /*
	Use 	: Get State list
	Author 	: Nishit
	Date 	: 25/11/2024
	*/
    public function list(Request $request)
	{
		$userid			= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
		$user_type 		= COMPANY_USER_TYPE;
		$data 			= StateMaster::getStateListWeb($request,$userid,$user_type);
		return $data;
	}

    /*
	Use 	: Save State 
	Author 	: Nishit
	Date 	: 25/11/2024
	*/
    public function store(Request $request)
	{
		$stateGroup  =   StateMaster::addState($request);
		if(!empty($stateGroup)){
			
			if(isset($request->id) && !empty($request->id)){
				return sendResponse($stateGroup,trans('message.STATE_UPDATED'));
			}
			return sendResponse($stateGroup,trans('message.STATE_CREATED'));
		}
		else{
			return sendError($stateGroup, trans('message.STATE_ERROR'));
		}
	}


	/*
	Use 	: Show state 
	Author 	: Nishit
	Date 	: 22/11/2024
	*/
    public function show(Request $request)
	{
		if(isset($request->id) && !empty($request->id)) {
			$id 				= $request->id;
			$city 	= StateMaster::where(['state_id'=>$id])->first();
			return sendResponse($city,'STATE DETAILS');
		}
		return sendError('Record Not Found');
	}
}

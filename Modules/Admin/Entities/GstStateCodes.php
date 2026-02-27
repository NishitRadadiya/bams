<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class GstStateCodes extends Model
{
	use HasFactory;

	protected $table = 'gst_state_codes';
	protected $primarykey = 'id';
	protected $guarded = ['id'];

	protected $timestemp = false;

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
				$state = self::where(['country_id' => $country_id])->get();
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
	public static function AddStateData($stateName,$stateCode="",$country_id=0,$status=Inactive){
		$id 					= 0;
		$state_data 			= self::checkStateExists($stateName);
		if($state_data != 0){
			$id = $state_data;
		} else {
			$State 				= new self();
			$State->country_id 	= $country_id;
			$State->state_name	= $stateName;
			$State->state_code 	= $stateCode;
			$State->status		= ($status == Inactive) ? Inactive : Active;
			if($State->save()){
				$id =  $State->state_id;
			}
		}
		return $id;
	}



}

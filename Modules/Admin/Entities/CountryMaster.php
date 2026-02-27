<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CountryMaster extends Model
{
    use HasFactory;

    protected $table = 'country_master';
    protected $primarykey = 'country_id';
    protected $guarded = ['country_id'];

    protected $timestemp = true;

    /*
		use 	: Get Country List
		Author 	: KANAIYALAL CHENVA
		date	: 20-01-2022
	*/

    public static function getAll($id = null)
    {
        try {
            $country = self::orderBy('country_name', 'ASC')->where("status",1)->get();
            if (isset($id) && !empty($id)) {
                $country = self::find(decode($id));
            }
            if (!empty($country)) {
                return $country;
            }
            return [];
        } catch (\Exception $th) {
            return $th;
        }
    }

    /*
	Use 	:  Store Contry
	Author 	:  Axay Shah
	Date 	:  08 July 2020
	*/
	public static function SaveCountry($countryName,$shortCode=""){
		$id 				= 0;
		$countryName 		= (!empty($countryName)) ? strtolower(preg_replace("/[^a-z0-9]/i","",$countryName)) : "";
		$countryData 		= self::where("country_name",$countryName)->first();
		if($countryData){
			/*$countryData->country_name 	= $countryName;
			$countryData->country_code 	= (!empty($shortCode)) 	? strtolower(preg_replace("/[^a-z0-9]/i","",$shortCode)) : "";
			if($countryData->save()){*/
				$id =  $countryData->country_id;
			/*}*/

		}else{
			$countryData 				= new self();
			$countryData->country_name 	= $countryName;
			$countryData->country_code 	= (!empty($shortCode)) 	? strtolower(preg_replace("/[^a-z0-9]/i","",$shortCode)) : "";
			if($countryData->save()){
				$id = $countryData->country_id;
			}
		}
		return $id;
	}

	/*
	Use 	: Autocomplate Country List
	Author 	: Arun
	Date 	: 21 July 2022
	*/
	public static function getCountryList($request){

		$result = [];
		$keyword 	= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");

		$data = self::where('status',1)->take(10);
		if (isset($keyword) && !empty($keyword)) {

			$data->where("country_name","LIKE","%".trim($keyword)."%");
		}
		$result = $data->get();
		return $result;
	}

	/*
	Use 	: Get Country List DropDown
	Author 	: Nishit
	Date 	: 25/11/2024
	*/
	public static function getCountryAll()
	{
		$state = self::orderBy("country_name","ASC")->get();
		return $state;
	}
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Parameter extends Model
{
	protected $table    = "parameter";

	 /**
	 * The attributes that are guarded.
	 *
	 * @var array
	 */
	protected $guarded = [];

	/**
	 * The attributes that are primary key.
	 *
	 * @var array
	 */
	protected $primaryKey = 'para_id';


	/**
	* Function Name : MaxParameterID
	* @param integer $para_parent_id
	* @return integer $maxid
	* @author Kalpak Prajapati
	*/
	public static function MaxParameterID($para_parent_id=0)
	{
		$maxid 			= 0;
		$MaxParameterID	= DB::table(RDADMIN_TBL_PARAMETER)
							->select(DB::raw('MAX(para_id)+1 as MaxParameterID'))
							->where(RDADMIN_TBL_PARAMETER.".para_parent_id",$para_parent_id)
							->get();
		$maxid = (isset($MaxParameterID[0]->MaxParameterID) && !empty($MaxParameterID[0]->MaxParameterID))?$MaxParameterID[0]->MaxParameterID:0;
		if ($para_parent_id > 0 && $maxid == 0) {
			$maxid = ($para_parent_id*1000)+1;
		}
		return $maxid;
	}

	/**
	* Function Name : saveParameter
	* @param integer $para_id
	* @param mixed $request
	* @return integer $para_id
	* @author Kalpak Prajapati
	*/
	public static function saveParameter($para_id=0,$request)
	{
		if($para_id == 0)
		{
			$para_parent_id				= $request->get("parent_para_id");
			$para_parent_id				= !empty($para_parent_id)?$para_parent_id:0;
			$para_id 					= self::MaxParameterID($para_parent_id);
			$Parameter 					= new self;
			$Parameter->para_id 		= $para_id;
			$Parameter->para_parent_id 	= $para_parent_id;
			$Parameter->para_level 		= $request->get("para_level");
			$Parameter->para_type 		= $request->get("para_type");
			$Parameter->para_value 		= $request->get("para_value");
			$Parameter->para_desc 		= $request->get("para_desc");
			$Parameter->para_sort_order	= $request->get("para_sort_order");
			$Parameter->para_tech_desc	= $request->get("para_tech_desc");
			$Parameter->status			= $request->get("status");
			$Parameter->created_by		= GetLoginUserID();
			$Parameter->updated_by		= GetLoginUserID();
			$Parameter->save();
			if ($Parameter->para_parent_id == 0) {
				SaveAdminActionLog((new AdminActionLog)->actionAddParameterType,$Parameter->para_id,"New Parameter Type added ".$Parameter->para_value);
			} else {
				SaveAdminActionLog((new AdminActionLog)->actionAddParameter,$Parameter->para_id,"New Parameter added ".$Parameter->para_value);
			}
			return $Parameter->para_id;
		}
		else
		{
			$Parameter 					= self::find($para_id);
			$Parameter->para_level 		= $request->get("para_level");
			$Parameter->para_type 		= $request->get("para_type");
			$Parameter->para_value 		= $request->get("para_value");
			$Parameter->para_desc 		= $request->get("para_desc");
			$Parameter->para_sort_order	= $request->get("para_sort_order");
			$Parameter->para_tech_desc	= $request->get("para_tech_desc");
			$Parameter->status			= $request->get("status");
			$Parameter->updated_by		= GetLoginUserID();
			$Parameter->save();
			if ($Parameter->para_parent_id == 0) {
				SaveAdminActionLog((new AdminActionLog)->actionAddParameterType,$Parameter->para_id,"Parameter Type updated ".$Parameter->para_value);
			} else {
				SaveAdminActionLog((new AdminActionLog)->actionAddParameter,$Parameter->para_id,"Parameter updated ".$Parameter->para_value);
			}
			return $para_id;
		}
	}

	/**
	* Function Name : removeparameter
	* @param integer $para_id
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function removeparameter($para_id=0)
	{
		$Parameter   		= self::find($para_id);
		$Parameter->status 	= 'I';
		$Parameter->save();
		if ($Parameter->para_parent_id == 0) {
			SaveAdminActionLog((new AdminActionLog)->actionDeleteParameterType,$Parameter->para_id,"Parameter Type deleted ".$Parameter->para_value);
			return response()->json(['status' => 0, 'message' => "Parameter Type removed !!!"]);
		} else {
			SaveAdminActionLog((new AdminActionLog)->actionDeleteParameter,$Parameter->para_id,"Parameter deleted ".$Parameter->para_value);
			return response()->json(['status' => 0, 'message' => "Parameter removed !!!"]);
		}
	}

	/**
	* Function Name : retrieveParamerList
	* @param integer $para_id
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public static function retrieveParamerList($para_parent_id=0)
	{
		return self::where('para_parent_id',$para_parent_id)
					->where('status','A')
					->orderBy("para_id","ASC")
					->pluck("para_value","para_id")
					->toArray();
	}
}
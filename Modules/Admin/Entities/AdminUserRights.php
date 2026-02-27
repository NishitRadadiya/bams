<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use Modules\Admin\Entities\AdminUser;
use Illuminate\Support\Facades\Validator;

class AdminUserRights extends Authenticatable
{
	protected 	$table 		=	'admin_user_rights';

	public static $MenuGroupTrns	= array();
	public static $return_output	= array();
	public static $scriptdata 		= '';
	public static $counter			= 0;
	public static $sub_counter		= 0;
	public static $arr_childs		= array();
	public static $path				= '';
	public static $selTrnGroup1		= array();
	public static $finalOutputGroup	= array();

	public function user_list_by_trn(){
		return $this->hasMany(AdminUser::class,'companyuserid','companyuserid');
	}



	/**
	 * getMenudata
	 * Behaviour : Public
	 * @param : passed looged in user id   :
	 * @defination : Method is use to set MenuGroupTrns array according to rights and permission.
	 **/
	public static function getMenudata($companyuserid=0,$group_id=0)
	{
		$results 		= self::resultuserpermission($companyuserid,$group_id);
		$MenuGroupItems = array();
		$rowarray 		= array();
		$MenuGroup 		= array();
		foreach ($results as $item) {

			//$selTrnGroup = self::getGroupdata($item->trngroupid);
			$rowarray[$item->trnid] = array("trngroupid" 	=> $item->trngroupid,
											"trngrouptitle" => $item->trngrouptitle,
											"trnid"        	=> $item->trnid,
											"trnname"       => $item->trnname,
											"pageurl"       => $item->pageurl,
											"menutitle"     => $item->menutitle,
											"insubmenu"     => $item->insubmenu);

			if (isset($MenuGroupItems[$item->trngroupid])) {
				$tempVar 							= $MenuGroupItems[$item->trngroupid];
				$MenuGroupItems[$item->trngroupid] 	= $tempVar+1;
			} else {
				$MenuGroupItems[$item->trngroupid] 	= 1;
			}
			if($item->insubmenu == "Y"){
				array_push($MenuGroup,$item->trngroupid);
			}
			self::$MenuGroupTrns[$item->trngroupid][]	= $rowarray[$item->trnid];

		}
		$selTrnGroup = array();
		//dd($item);
		foreach(array_unique($MenuGroup) as $trn_group)
		{
			$selTrnGroup   = self::getGroupdata($trn_group);
		}
		self::$finalOutputGroup = array_merge(array_unique($MenuGroup),array_unique($selTrnGroup));
		$MainMenu 				= self::getMenuGroups();
		return $MainMenu;
	}
	/**
	 * resultuserpermission
	 *
	 * Behaviour : Public
	 *
	 * @param : passed looged in user id   :
	 *
	 * @defination : Method is use to fetch data from permission query.
	 **/
	public static function resultuserpermission($companyuserid=null,$group_id=0)
	{
		if(!empty($companyuserid)){
			$company_tra_group_items = self::select('ctg.trngroupid','ctg.trngrouptitle','ct.trnid','ct.trnname','ct.pageurl','ct.menutitle','ct.insubmenu')
			->leftJoin('admin_transaction as ct','admin_user_rights.trnid','=','ct.trnid')
			->leftJoin('admin_trngroups as ctg','ct.trngroupid','=','ctg.trngroupid')
			->where(array('admin_user_rights.adminuserid'=>$companyuserid,'showtrnflg'=>'Y'))
			->orderByRaw('ctg.trngrouporder, ctg.trngrouptitle, ct.menuorder, ct.trnname');
            return ($company_tra_group_items->get());
		} else {
			$company_tra_group_items = AdminGroupRightsTransaction::select('ctg.trngroupid','ctg.trngrouptitle','ct.trnid','ct.trnname','ct.pageurl','ct.menutitle','ct.insubmenu')
			->leftJoin('admin_transaction as ct','admin_group_rights_trn.trnid','=','ct.trnid')
			->leftJoin('admin_trngroups as ctg','ct.trngroupid','=','ctg.trngroupid')
			->where(array('admin_group_rights_trn.group_id'=>$group_id,'showtrnflg'=>'Y'))
			->orderByRaw('ctg.trngrouporder, ctg.trngrouptitle, ct.menuorder, ct.trnname');
			return ($company_tra_group_items->get());
		}
	}
	/**
	 * getTrnPermission
	 *
	 * Behaviour : Public
	 *
	 * @param : passed looged in user id   :
	 *
	 * @defination : Method is use return array of admin transaction id.
	 **/
	public static function getTrnPermission($companyuserid=0,$group_id=0)
	{
		$results 		= self::resultuserpermission($companyuserid,$group_id);
		$arr_rights                     = array();
		foreach($results as $item)
		{
			$arr_rights[]               = (int)$item->trnid;
		}
		return $arr_rights;
	}
	/**
	*getMenuGroups
	*Behaviour : Public
	*@param : passed parent_id of permission :
	*@defination : Recurssion method is use tree structure or hierarchy of menu items and subitems.
	**/
	public static function getMenuGroups($parent_id=0)
	{
		$rowarray	= array();
		$child_data = DB::table('admin_trngroups as ctg')->select('*')->where('parent_id',$parent_id)->whereIn('trngroupid',self::$finalOutputGroup)->orderByRaw('trngrouporder ASC, trngroupid ASC')->get();
		if(count($child_data) > 0)
		{
			foreach($child_data as $child)
			{
				$child->title 					= $child->trngrouptitle;
				$child->route 					= 'javascript:void(0);';
				$selected_field['trngroupid']	= $child->trngroupid;
				$selected_field['title']		= $child->trngrouptitle;
				$selected_field['route'] 		= 'javascript:void(0);';
				$selected_field['icon'] 		= $child->menu_icon;
				$selected_field['children']		= self::getMenuGroups($child->trngroupid);
				$selected_field['ddclass']		= '';
				$selected_field['extralink']	= false;
				if(count($selected_field['children'])>0)
				{
					$selected_field['haschild']	= 1;
					$selected_field['class']	= 'has-arrow';
					if(array_key_exists($child->trngroupid, self::$MenuGroupTrns))
					{
						$childs_items=array();
						$counter_i=count($selected_field['children']);
						foreach(self::$MenuGroupTrns[$child->trngroupid] as $row) {
							if($row["insubmenu"]=="Y") {
								$childs_items[$counter_i]['trngroupid'] = $child->trngroupid;
								$childs_items[$counter_i]['title'] 		= $row["trnname"];
								$childs_items[$counter_i]['route']		= $row["pageurl"];
								$childs_items[$counter_i]['icon'] 		= 'PackageIcon';
								$childs_items[$counter_i]['children']	= array();
								$childs_items[$counter_i]['haschild']	= 0;
								$childs_items[$counter_i]['class']		= '';
								$childs_items[$counter_i]['ddclass']	= '';
								$childs_items[$counter_i]['extralink']	= false;
								$counter_i++;
							}
						}
						$selected_field['children']=array_merge($selected_field['children'],$childs_items);
					}
				}
				else
				{
					$selected_field['haschild']	= 0;
					$selected_field['class']	= '';
					if(array_key_exists($child->trngroupid, self::$MenuGroupTrns))
					{
						$childs_items=array();
						$counter_i=0;
						foreach(self::$MenuGroupTrns[$child->trngroupid] as $row) {
							if($row["insubmenu"]=="Y") {
								$parent_get_data = \DB::table('admin_trngroups as ctg')->select('*')->where('trngroupid',$child->trngroupid)->first();
								$append_str='';
								if(!empty($parent_get_data))
								{
									if($parent_get_data->parent_id==0)
									{
										$append_str = strtolower($parent_get_data->trngrouptitle);
									}
									else
									{
										$parent_get_data = \DB::table('admin_trngroups as ctg')->select('*')->where('trngroupid',$parent_get_data->parent_id)->first();
										$append_str = strtolower($parent_get_data->trngrouptitle);
									}
									$append_str = str_replace(array(" "), array("-"), $append_str);
									$append_str = $append_str."/";
								}

								//$parent_data_id=self::$MenuGroupTrns[$child->trngroupid];
								//print_r($parent_data_id);
								$childs_items[$counter_i]['trngroupid']	= $child->trngroupid;
								$childs_items[$counter_i]['title']		= $row["trnname"];
								$childs_items[$counter_i]['route']  	= $row["pageurl"];
								$childs_items[$counter_i]['icon'] 		= 'PackageIcon';
								$childs_items[$counter_i]['children']	= array();
								$childs_items[$counter_i]['haschild']	= 0;
								$childs_items[$counter_i]['class']		= '';
								$childs_items[$counter_i]['ddclass']	= '';
								$childs_items[$counter_i]['extralink']	= false;
								$counter_i++;
							}
						}
						$selected_field['children']=$childs_items;
					}
				}
				//$rowarray[] 	= $child;
				$rowarray[]   = $selected_field;
			}
		}
		return $rowarray;
	}
	/**
	* Function    	: addUserRightsByTrnId
	* @param 		: pass transection ids
	* @defination 	: Add user rights by its admintransection id in companyuserrights
	* Author 		: Hasmukhi
	**/
	public static function addUserRightsByTrnId($trnId,$userId){
		$count = self::where(['trnid'=>$trnId,"companyuserid"=>$userId])->count();
		if($count == 0){
			self::insert(['trnid'=>$trnId,'companyuserid'=>$userId]);
		}
	}
	/**
	* Function    	: removeUserRightsByTrnId
	* @param 		: pass transection id and userId
	* @defination 	: remove rights of user from companyuserrights
	* Author 		: Hasmukhi
	**/
	public static function removeUserRightsByTrnId($trnId = null,$userId){
		$query = self::where('companyuserid',$userId);
		if ($trnId != null)
		{
			$query->when($trnId, function ($query) use ($trnId) {
				return $query->where('trnid',$trnId);
			});
		}
		return $query->delete();
	}
	/**
	 * Function    	: removeUserRights
	 * @param 		: pass userId
	 * @defination 	: remove user rights from companyuserrights
	 * Author 		: Hasmukhi
	 **/
	public static function removeUserRights($userId){
		$query = self::where('companyuserid',$userId)->delete();
	}
	/**
	* Function    	: change user rights
	* @param 		: pass userId & trnId
	* @defination 	: Add user rights in companyuserrights
	* Author 		: Hasmukhi
	**/
	public static function changeRights($trnId,$userId){
		if(!is_array($trnId)){
			$trnId 	= json_decode($trnId,true);
		}
		foreach($trnId as $trn){
			self::insert(['trnid'=>$trn,'companyuserid'=>$userId]);
		}
	}

	/**
	* Function    	: change group user rights
	* @param 		: pass userId & trnId
	* @defination 	: Add user rights in companyuserrights
	* Author 		: Hasmukhi
	**/
	public static function changeGroupRights($trnId,$group_id){
		if(!is_array($trnId)){
			$trnId 	= json_decode($trnId,true);
		}
		foreach($trnId as $trn){
			AdminGroupRightsTransaction::insert(['trnid'=>$trn,'group_id'=>$group_id]);
		}
	}

	/**
	 * getMenudata
	 *
	 * Behaviour : Public
	 *
	 * @param : passed looged in user id   :
	 *
	 * @defination : Method is use to set MenuGroupTrns array according to rights and permission.
	 **/
	public static function getGroupdata($trngroupId)
	{
		$child_data = DB::table('admin_trngroups')->select('*')->where('trngroupid',$trngroupId)->first();
		if(!empty($child_data))
		{
			if($child_data->parent_id>0)
			{
				self::$selTrnGroup1[] = $child_data->parent_id;
				self::getGroupdata($child_data->parent_id);
			}
		}
		return self::$selTrnGroup1;
	}

	/**
	* Function    	: rules
	* @param 		: input
	* @defination 	: validation for copyUserRights()
	* Author 		: Hasmukhi
	**/
	private static function rules($input) {
		return $rules = array(
			'copyFrom'	=> 'required|exists:admin_user_rights,companyuserid',
			'copyTo'   	=> 'required'
		);
		}
	/**
	* Function    	: removeUserRights
	* @param 		: pass userId & trnId
	* @defination 	: Add user rights in companyuserrights
	* Author 		: Hasmukhi
	**/
	public static function copyUserRights($request){
		$msg 		= trans('message.RIGHTS_COPY_SUCCESSFULLY');
		$validation = Validator::make($request->all(),self::rules($request->all()));
		if ($validation->fails()) {
			return response()->json(["code" =>INTERNAL_SERVER_ERROR,"msg" =>$validation->messages(),"data" =>""]);
		}
		foreach((array)$request->copyTo as $copyTo){
			self::removeUserRights($copyTo);
			$fromUserRights = self::where('companyuserid',$request->copyFrom)->select('trnid')->get();
			if($fromUserRights->isNotEmpty()){
				foreach($fromUserRights as $UR){
					self::addUserRightsByTrnId($UR->trnid,$copyTo);
				}
			}
		}
		return response()->json(["code" =>SUCCESS,"msg" => $msg,"data" =>""]);
	}


	public static function checkUserAuthorizeForTrn($trnId, $companyuserid=0){
		if($companyuserid != 0){
			return self::where('companyuserid',$companyuserid)->where('trnid',$trnId)->count();
		}
		return self::where('companyuserid',Auth()->user()->companyuserid)->where('trnid',$trnId)->count();
	}
}

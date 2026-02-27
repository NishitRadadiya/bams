<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;

class AdminGroupRightsTransaction extends Model
{
    protected 	$table 		=	'admin_group_rights_trn';
    protected 	$primaryKey =	'auto_id'; // or null
    protected 	$guarded 	=	['auto_id'];
    public 		$timestamps = 	false;

    /*
		Use 	:	Get user rights by group vise - 17 Aug,2018
		Author 	: 	Axay Shah
	*/

    public static function getTransectionIdByGroup($groupIds){
    	return self::whereIn('group_id',array($groupIds))->get();
    }

    public static function removeGroupRights($group_id){
        $query = self::where('group_id',$group_id)->delete();
    }
}

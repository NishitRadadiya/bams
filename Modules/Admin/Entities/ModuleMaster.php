<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;

class ModuleMaster extends Model
{

    //
    protected     $table         =    'module_master';
    //protected 	$guarded 	=	['adminuserid'];
    protected     $primaryKey =    'module_id'; // or null
    /**
     * getTrnidFromPageurl
     *
     * Behaviour : Public
     *
     * @param : passed request api url in pageurl   :
     *
     * @defination : Method is use fetch trnid from admintransaction table where pageurl equal to passed pageurl
     **/
    public static function getAllModules()
    {
        $moudle_data    = self::select('*')->get();
        // $moudle_data        = array();
        // if (Auth()->guard(ADMIN_GUARD_WEB)->user()->user_type == 10 && Auth()->user()->company_id <= 0) {
        //     $moudle_data    = self::select('*')->get();
        // } else {
        //     $moduleList     = Company::find(Auth()->guard(ADMIN_GUARD_WEB)->user()->company_id)->value('module_ids');

        //     if (!empty($moduleList)) {
        //         $serilizeModule = unserialize($moduleList);
        //         $moudle_data    = self::select('*')->whereIn('module_id', $serilizeModule)->get();
        //     }
        // }

        return $moudle_data;
    }
}

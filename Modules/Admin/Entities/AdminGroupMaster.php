<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\Admin\Entities\AdminUser;

class AdminGroupMaster extends Authenticatable
{
    //
    protected     $table         =    'groupmaster';
    protected     $primaryKey =    'group_id'; // or null
    protected     $guarded     =    ['group_id'];

    /**
     * Use       : Get Group list
     * Author    : KANAIYALAL CHENVA
     * Date      : 25 january,2022
     */

    public static function getAll($id = null)
    {
        try {
            $groups = self::all();
            if (isset($id) && !empty($id)) {
                $groups = self::where(["group_id" => $id])->get();
            }
            if (!empty($groups)) {
                return $groups;
            }
            return [];
        } catch (\Exception $th) {
            return $th;
        }
    }

    /**
     * Use       : Get user list
     * Author    : Hasmukhi
     * Date      : 31 Aug,2018
     */

    public function userType()
    {
        return $this->hasMany(AdminUser::class, 'user_type');
    }

    public static function getUserType()
    {
        return self::where('company_id', Auth(ADMIN_GUARD_WEB)->user()->company_id)->select('group_id', 'group_desc', 'group_code')->get();
    }
    public static function addDefaultGroup($company_id)
    {
        $groupObj = self::create([
            'group_desc'    => 'Admin',
            'company_id'    => $company_id,
            'status'        => 'Active',
            'group_code'    => 'A',
            'created_by'    => Auth()->user()->adminuserid,
            'updated_by'    => Auth()->user()->adminuserid,
        ]);
        return $groupObj->group_id;
    }

    /**
     * Use       : Get group by id
     * Author    : KANAIYALAL
     * Date      : 27 January 2022
     */
    public static function retriveGroupById($code)
    {
        return self::where(['group_id' => $code, 'status' => 'Active'])->first();
    }
    /**
     * Use       : Get group by Code
     * Author    : Hasmukhi
     * Date      : 14 Oct 2021
     */
    public static function retriveGroupByCode($code = "")
    {
        return self::whereIn('group_code', array($code))->company()->groupStatus()->get();
    }
}

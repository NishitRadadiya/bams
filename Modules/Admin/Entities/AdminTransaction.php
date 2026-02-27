<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;

class AdminTransaction extends Model
{

    protected     $table         =    'admin_transaction';
    protected     $guarded     =    ['trngroupid'];
    protected     $primaryKey =    'trngroupid'; // or null

    /*
	Get TransectionGroup by TransactionGroupId.
	Author   : Hasmukhi
	Date     : 24 Aug,2018
	*/
    public function transactionGroup()
    {
        return $this->belongsTo(AdminTransactionGroups::class, 'trngroupid', 'trngroupid');
    }

    public function childrenAccounts()
    {
        return $this->hasMany('admin_transaction', 'act_parent', 'act_id');
    }

    public function allChildrenAccounts()
    {
        return $this->childrenAccounts()->with('allChildrenAccounts');
    }

    /**
	USe 		: Get user by transactionid
	Author      : Hasmukhi
	Date 		: 14 Oct 2021
     */
    public function current_user_rights()
    {
        return $this->hasMany(AdminUserRights::class, 'trnid');
    }
    /**
	Use 		: getTrnidFromPageurl
	Author      : Hasmukhi
	Date 		: 14 Oct 2021
     */
    public static function getTrnidFromPageurl($pageurl)
    {
        $page_data = self::select('trnid')->where('pageurl', $pageurl)->where('showtrnflg', 'Y')->first();
        if (!empty($page_data)) {
            return $page_data->trnid;
        }
        return false;
    }
    /**
	Use 		: getAdminTrnByGroup
	Author      : Hasmukhi
	Date 		: 14 Oct 2021
     */
    public static function getAdminTrnByGroup($groupIds)
    {
        return self::whereIn('trngroupid', array($groupIds));
    }
}

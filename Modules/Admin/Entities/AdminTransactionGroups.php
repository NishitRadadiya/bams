<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;


class AdminTransactionGroups extends Authenticatable
{
	protected 	$table 		=	'admin_trngroups';
	protected 	$guarded 	=	['trngroupid'];
	protected 	$primaryKey =	'trngroupid'; // or null

	/**
	 * Get Admintrnasaction by TransactionGroupId.
	 * Author 	: Hasmukhi
	 * Date 	: 11 Oct 2021
	*/
	public function transaction()
	{
		return $this->hasMany(AdminTransaction::class,'trngroupid');
	}

	public function transactionData()
	{
		return $this->hasMany(AdminTransaction::class,'trngroupid');
	}

	/**
	 * get Transection group id by module id
	 * Author 	: Hasmukhi
	 * Date 	: 11 Oct 2021
	 */
	public static function getTrnGroupByModule($moduleIds){
		return self::whereIn('module_id',array($moduleIds))->get();
	}
}



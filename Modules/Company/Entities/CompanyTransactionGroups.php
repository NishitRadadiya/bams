<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;


class CompanyTransactionGroups extends Authenticatable
{
	protected 	$table 		=	'company_trngroups';
	protected 	$guarded 	=	['trngroupid'];
	protected 	$primaryKey =	'trngroupid'; // or null

	/**
	 * Get Admintrnasaction by TransactionGroupId.
	 * Author 	: Hasmukhi
	 * Date 	: 11 Oct 2021
	*/
	public function transaction()
	{
		return $this->hasMany(CompanyTransaction::class,'trngroupid');
	}

	public function transactionData()
	{
		return $this->hasMany(CompanyTransaction::class,'trngroupid');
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



<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;

class VendorUpdateLog extends Model
{
	protected $table 		= 'vendor_update_log';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= 	false;
}
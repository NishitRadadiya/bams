<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Documents extends Model
{
    protected $table    = RDADMIN_TBL_DOCUMENTS;

    public $STATUS_NOT_ASSIGNED = 4001;
    public $STATUS_ASSIGNED 	= 4002;
    public $STATUS_APPROVED 	= 4003;
    public $STATUS_REJECTED 	= 4004;
    public $STATUS_CLOSED       = 4005;
    public $STATUS_DELETED 		= 4006;


    public static function GetDocumentCode()
    {
    	$PREFIX = "T-";
		$MAXID	= DB::table(RDADMIN_TBL_DOCUMENTS)->select(DB::raw('MAX(id)+1 as MAXID'))->get();
		$maxid 	= (isset($MAXID[0]->MAXID) && !empty($MAXID[0]->MAXID))?$MAXID[0]->MAXID:0;
		if ($maxid > 0) {
			$NextID = str_pad($maxid,5,"0",STR_PAD_LEFT);
		} else {
			$NextID = str_pad(1,5,"0",STR_PAD_LEFT);
		}
		return $PREFIX.$NextID;
    }
}
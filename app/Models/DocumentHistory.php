<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class DocumentHistory extends Model
{
    protected $table    = RDADMIN_TBL_DOCUMENT_HISTORY;

	public function GetActivityAge($Activity_Date)
	{
		return $Activity_Date->toDayDateTimeString();

		$CurrentDate 	= Carbon::now();
		$diff   		= 0;
        $period 		= 'seconds';
        if (!empty($Activity_Date) && !empty($CurrentDate)) {
            $dayStr = '';
            $days   = $CurrentDate->diffInDays($Activity_Date);
            if($days > 0) {
                $dayStr = $days."d ";
            }
            $hourStr    = '';
            $hours      = $CurrentDate->diff($Activity_Date)->format('%H');
            if($hours > 0) {
                $hourStr = $hours."h ";
            }
            $minStr     = '';
            $minutes    = $CurrentDate->diff($Activity_Date)->format('%I');
            if($minutes > 0) {
                $minStr = $minutes."m ";
            }
            $diff = $dayStr.$hourStr.$minStr;
        }
        return $diff;
	}
}
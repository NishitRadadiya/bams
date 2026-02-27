<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\VendorPODocument;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\VendorMaster;
use Modules\Admin\Entities\StateMaster;
use Modules\Company\Entities\CompanyLog;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\HsnCodeMaster;
use App\Models\MasterCodes;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use App\Models\SendSMSAction;
use App\Classes\SendSMS;
use App\Models\VendorPOQueryGenerateMaster;
use DataTables;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class EprToBamsRequestLog extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'epr_to_bams_request_log';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];
	public 	$timestamps 	= true;

	public static function AddEprRequestLog($request,$po_id=0){
		$add = new self;
		$add->wma_id 			= (isset($request['wma_id']) && (!empty($request['wma_id'])) ? $request['wma_id'] : 0);
		$add->epr_id 			= (isset($request['epr_id']) && (!empty($request['epr_id'])) ? $request['epr_id'] : 0);
		$add->po_id 			= $po_id;
		$add->request_params 	= json_encode($request);
		if($add->save()){
			return $add->id;
		}
		return $id;
	}

	public static function UpdateEprResponseLog($record_id,$response,$po_id)
	{
		self::where("id",$record_id)->update(["response_params"=>json_encode($response),"po_id"=>$po_id]);
	}
}
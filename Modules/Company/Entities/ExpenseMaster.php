<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\Entities\StateMaster;
use App\Models\MediaMaster;
use App\Models\MasterCodes;
use Modules\Company\Entities\RequisitionMaster;
use Modules\Company\Entities\RequisitionItemDetail;
use Modules\Company\Entities\RequisitionVendorDetail;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\QuotationMediaMaster;
use Modules\Company\Entities\PettycashDetailMediaMaster;
use Modules\Company\Entities\PettycashDetailMaster;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Admin\Entities\CompanyUser;
use App\Facades\LiveServices;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use App\Classes\SendSMS;
use App\Models\SendSMSAction;
use DataTables;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class ExpenseMaster extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'expense_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	true;
	public function getCreatedAtAttribute($date)
	{
		return date('Y-m-d H:i:s',strtotime($date));
	}
	public function getUpdatedAtAttribute($date)
	{
		 return date('Y-m-d H:i:s',strtotime($date));
	}
}
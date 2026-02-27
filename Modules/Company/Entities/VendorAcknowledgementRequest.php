<?php

namespace Modules\Company\Entities;

use Illuminate\Contracts\Filesystem\FileNotFoundException as FilesystemFileNotFoundException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use OwenIt\Auditing\Auditable as AuditingAuditable;
use OwenIt\Auditing\Contracts\Auditable;
use stdClass;

class VendorAcknowledgementRequest extends Model implements Auditable{

	use AuditingAuditable;
	public $guarded = ['id'];
	public $timestamps = true;

	public static function createAcknowledgementRequest($acknowledmentReqData)
	{
		try {
			return  self::create($acknowledmentReqData);
		} catch (\Exception $e) {
			Log::error("Error in creating acknowledgement request: " . $e->getMessage());
			 return false;
		}
	}

	public static function approveAcknowledgementRequest($id, $user_id = 0)
	{
		$changeStatus = self::changeStatus($id, 1, null, $user_id);
		if($changeStatus){
			//update po status to accepted
			self::updatePo(1, $changeStatus->vendor_id, $changeStatus->po_id);
		}
		return $changeStatus;
	}

	public static function rejectAcknowledgementRequest($id, $requestRejectedRemarks, $user_id = 0,$finalReject = false)
	{
		$changeStatus = self::changeStatus($id, 2, $requestRejectedRemarks, $user_id);
		if($changeStatus && $finalReject){
			//update po status to accepted
			self::updatePo(2, $changeStatus->vendor_id, $changeStatus->po_id, $requestRejectedRemarks);
		}
		return $changeStatus;
	}

	public static function changeStatus($id, $status, $requestRejectedRemarks= null, $user_id = 0)
	{
		try {
			$acknowledgementRequest = self::find($id);
			if ($acknowledgementRequest) {
				$acknowledgementRequest->status 		= $status;
				$acknowledgementRequest->approved_by 	= $user_id;
				$acknowledgementRequest->updated_by 	= $user_id;
				$acknowledgementRequest->approved_at 	= now();

				if($status == 2)
					$acknowledgementRequest->request_rejected_remarks = $requestRejectedRemarks;
					
				$acknowledgementRequest->save();
				return $acknowledgementRequest;
			}
			return false;
		} catch (\Exception $e) {
			Log::error("Error in changing acknowledgement request status: " . $e->getMessage());
			 return false;
		}
	}

	protected static function updatePo($status, $vendorId, $poId, $remark = ""){
		$request				= new stdClass();
		$request->status		= $status;
		$request->remark		= $remark;
		$request->vendor_id		= $vendorId;
		VendorPO::poAcceptance($request,$poId);
	}

	public static function getAcknowledgementRequestDetails($poId,$forApproval = true)
	{
		$query		= self::select(
									'vendor_acknowledgement_requests.id', 
									'vendor_acknowledgement_requests.po_id', 
									'vendor_po.po_number', 
									'vendor_acknowledgement_requests.vendor_id',
									DB::raw("vendor_master.name as vendor_name"),
									DB::raw("vendor_master.email as vendor_email"),
									'vendor_acknowledgement_requests.status',
									DB::raw("CASE WHEN vendor_acknowledgement_requests.status = 0 THEN 'Pending' WHEN vendor_acknowledgement_requests.status = 1 THEN 'Approved' WHEN vendor_acknowledgement_requests.status = 2 THEN 'Rejected' END as status_name"), 
									'vendor_acknowledgement_requests.request_rejected_remarks', 
									'vendor_acknowledgement_requests.requested_by',
									'vendor_acknowledgement_requests.requested_at', 
									'vendor_acknowledgement_requests.approved_by',
									DB::raw("CONCAT(request_from.firstname, ' ', request_from.lastname) as requested_by_name"),
									DB::raw("CONCAT(approver.firstname, ' ', approver.lastname) as approved_by_name"),
									'vendor_acknowledgement_requests.approved_at',
									DB::raw("CONCAT(media.image_path, '/', media.server_name) as image_path")
								)->leftJoin('vendor_po', 'vendor_po.id', '=', 'vendor_acknowledgement_requests.po_id')
								->leftJoin('vendor_master', 'vendor_master.id', '=', 'vendor_acknowledgement_requests.vendor_id')
								->leftJoin('company_user as request_from','request_from.companyuserid','=','vendor_acknowledgement_requests.requested_by')
								->leftJoin('company_user as approver','approver.companyuserid','=','vendor_acknowledgement_requests.approved_by')
								->leftJoin('media_master as media','media.id','=','vendor_acknowledgement_requests.media_id')
								->where('vendor_acknowledgement_requests.po_id', $poId);

		if($forApproval){
			$query->where('vendor_acknowledgement_requests.status', 0);
		}
		$data		= $query->first();
		
		if(!empty($data)){
			try{
				$imageData 			= Storage::disk('public')->get($data->image_path);
				$mimeType 			= finfo_file(finfo_open(FILEINFO_MIME_TYPE), storage_path('app/public/' . $data->image_path));
				$data->image 		= 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
			}catch(FilesystemFileNotFoundException $e){
				Log::error("Acknowledgement image not found: " . $e->getMessage());
				$data->image 	= null;
			}
		}
		return $data;
	}
}
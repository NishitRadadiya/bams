<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Models\MediaMaster;
use App\Models\MasterCodes;
use App\Models\PushNotificationAction;
use App\Models\PushNotification;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\PoGrnItems;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\UserPriceMatrix;
use Modules\Company\Entities\MaterialReceiveMediaMaster;
use Modules\Company\Entities\VendorMaster;
use App\Facades\LiveServices;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use Mail;

class PoGrnMaster extends Model implements Auditable
{
	use AuditableTrait;
	use HasFactory;
	protected $table 		= 'po_grn_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	false;

	/*
	Use 	: Store Po grn data
	Date 	: 12 Sep 2022
	Author 	: Arun
	*/
	public static function storeGRN($request,$po_id){
		DB::beginTransaction();
		$grn_items 			= (isset($request->grn_items) && (!empty($request->grn_items)) ? $request->grn_items : "");
		$status 		= (isset($request->status) && (!empty($request->status)) ? $request->status : 0);
		$quality_checked = (isset($request->quality_checked) && (!empty($request->quality_checked)) ? $request->quality_checked : 0);
		$remark 		= (isset($request->remark) && (!empty($request->remark)) ? $request->remark : "");
		$user_id 		= (isset($request->user_id) && (!empty($request->user_id)) ? $request->user_id : "");
		$user_type 		= (isset($request->user_type) && (!empty($request->user_type)) ? $request->user_type : "");
		$file_cnt 		= (isset($request->file_cnt) && (!empty($request->file_cnt)) ? $request->file_cnt : 0);
		$POData 		= VendorPO::find($po_id);
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		$code_data 		= MasterCodes::getMasterCode(MASTER_CODES_GRN);
		$grn_number 	= $code_data->prefix.LeadingZero($code_data->code_value+1);
		
		$grn_id 	= 0;
		if(!empty($POData)) {
			$vendor_id				= $POData->vendor_id;
			$created_by 			= $POData->created_by;
			$po_number 				= $POData->po_number;

			$grnData 				= new self;
			$grnData->po_id 		= $po_id;
			$grnData->grn_code 		= $grn_number;
			$grnData->status		= $status;
			$grnData->is_quality_checked = $quality_checked;
			$grnData->remark 		= $remark;
			$grnData->created_by	= $user_id;
			$grnData->updated_by	= $user_id;
			$grnData->created_at 	= CURRENTDATETIME();
			$grnData->updated_at 	= CURRENTDATETIME();
			if($grnData->save()) {
				$grn_id 			= $grnData->id;
				MasterCodes::updateMasterCode(MASTER_CODES_GRN, $code_data->code_value + 1);
				PoGrnItems::storeGRNItems($request,$grn_id);
				######### MULTIPLE MEDIA UPLOAD - 18 AUG,2022 #########
				self::UploadMaterialImg($request,$grn_id,$po_id,$POData->company_id);
				######### MULTIPLE MEDIA UPLOAD - 18 AUG,2022 #########
				if($user_type ==  COMPANY_USER_TYPE) {
					if(!empty($POData)) {
						$title 		= trans('message.PO_MATERIAL_RECEIVED_TITLE',['NO' => $grn_number]);
						$message 	= trans('message.PO_MATERIAL_RECEIVED_MESSAGE',['NO' => $grn_number]);
						$notification_action_id = (new PushNotificationAction)->actionPOApprove;
						$customeData = array("id" => (int)$po_id,"status"=>(int)$notification_action_id);
						PushNotification::sendPushNotificationToUser($user_id,$vendor_id,COMPANY_USER_TYPE,VENDOR_TYPE,$po_id,$notification_action_id,"vendor_po",$title,$message,$customeData);
					}
				}
				$grn_used_qty = self::leftjoin('po_grn_items','po_grn_items.grn_id','po_grn_master.id')->where("po_grn_master.po_id",$po_id)->groupBy('po_id')->sum('po_grn_items.received_qty');
				$total_po_qty = VendorPO::leftjoin('vendor_po_item','vendor_po_item.po_id','vendor_po.id')->where("po_id",$po_id)->groupBy('po_id')->sum('vendor_po_item.qty');

				if($total_po_qty == $grn_used_qty){
					VendorPO::where('id',$po_id)->update(['material_received' => 1, 'material_received_at' => CURRENTDATETIME()]);
				}

				$vendor_name = VendorMaster::where('id',$vendor_id)->value(\DB::raw("name"));

				$poCareator = '';
				if (!empty($created_by)) {
					$poCareator = CompanyUser::select('companyuserid','email',\DB::raw("CONCAT(firstname,' ',lastname) as creater"))->where('companyuserid',$created_by)->get();
				}

				$FromEmail['Email'] = env("MAIL_FROM_ADDRESS");
				$FromEmail['Name'] 	= env("MAIL_FROM_NAME");
				$Subject 			= $grn_number." added - ".$vendor_name;

				$ToEmail  			= $poCareator[0]->email;
				$creater  			= $poCareator[0]->creater;
				$companyuserid  	= $poCareator[0]->companyuserid;

				$mediaMaterial = MaterialReceiveMediaMaster::select('server_name','image_path')
							->where('material_receive_media_master.grn_id',$grn_id)
							->leftjoin('media_master','media_master.id','=','material_receive_media_master.media_id')
							->get();

				if(!empty($ToEmail && $companyuserid!=$user_id)){
					$sendEmail      	= Mail::send("company::emails.add_grn",array("PO_NUMBER"=>$po_number,"USER_NAME"=>$creater,"vendor_name"=>$vendor_name,"grnCreator"=>$user_name_data), function ($message) use ($ToEmail,$FromEmail,$Subject,$mediaMaterial) {
						$message->from($FromEmail['Email'], $FromEmail['Name']);
						$message->to($ToEmail);
						$message->bcc('deepaksingh.tomar@nepra.co.in');
						$message->subject($Subject);
						if(!empty($mediaMaterial)) {
							if(count($mediaMaterial) > 0) {
								foreach($mediaMaterial as $file) {
									$imagePath = storage_path('app/public/'.$file->image_path.$file->server_name);
									$message->attach($imagePath, array(
					                    'as' => $file->server_name)
					                );
								}
							}
						}
					});
				}

				SaveCompanyActionLog((new CompanyLog)->actionVendorPOMaterialReceived,$po_id,"Vendor PO Material Received","vendor_po",$user_id_data,$user_name_data);
			}
		}
		DB::commit();
		return $grn_id;
	}

	/*
	Use 	: Image upload for Material Receive
	Author 	: Arun Baghel
	Date 	: 12 Sep,2022
	*/
	public static function UploadMaterialImg($REQUEST,$grn_id=0,$po_id=0,$COMPANY_ID=0){
		$CNT 	= (isset($REQUEST->file_cnt) && !empty($REQUEST->file_cnt)) ? $REQUEST->file_cnt : 0;
		$PATH 	= PO_MATERIAL_PATH."/".$grn_id."/";
		if($files=$REQUEST->file('material_file')){
			foreach($files as $key => $image){
				$imageName  = "media-".sha1(time().rand()). '.' . $image->getClientOriginalExtension();
				$uploadPath = (isset($PATH) && (!empty($PATH)) ? $PATH : "");
				if(!is_dir(storage_path('app/public/'.$uploadPath))) {
					mkdir(storage_path('app/public/'.$uploadPath),0777,true);
				}
				$mime_type 	= $image->getClientOriginalExtension();
				$image->move(storage_path('app/public/'.$uploadPath),$imageName);
				$type 		= 0;
				$user_id 	= 0;
				$mediaData = MediaMaster::create(array(    
					'server_name'	=> $imageName,
					'image_path' 	=> $uploadPath,
					'original_name'	=> $image->getClientoriginalName(),
					'user_id'		=> $user_id,
					'media_type'	=> $type,
					'mime_type' 	=> $mime_type,
					'company_id' 	=> $COMPANY_ID)
				);
				$MEDIA_ID 		= ($mediaData) ? $mediaData->id : 0;
				if($MEDIA_ID > 0){
					MaterialReceiveMediaMaster::SaveMaterialMedia($grn_id,$po_id,$MEDIA_ID);
				}
			}
		}
		if($CNT > 0){
			for($i=0;$i < $CNT;$i++){
				if($REQUEST->hasFile("file".$i)){
					$FILED_NAME 	= "file".$i;
					$MEDIA_DATA 	= MediaMaster::UploadMedia($REQUEST,$FILED_NAME,$PATH,0,$COMPANY_ID);
					$MEDIA_ID 		= ($MEDIA_DATA) ? $MEDIA_DATA->id : 0;
					if($MEDIA_ID > 0){
						MaterialReceiveMediaMaster::SaveMaterialMedia($grn_id,$po_id,$MEDIA_ID);
					}
				}
			}
		}
	}

	/*
	Use 	: Get GRN List
	Author 	: Arun Baghel
	Date 	: 12 Sep,2022
	*/
	public static function grnList($request,$user_type,$user_id){
		$po_id 		= (isset($request->po_id) && !empty($request->po_id)) ? $request->po_id : 0;
		$grn_id 	= (isset($request->grn_id) && !empty($request->grn_id)) ? $request->grn_id : 0;
		$head_user 		= '';
		$cost_type_user = '';

		if($user_type == COMPANY_USER_TYPE){
			$head_user 		= CompanyUser::getUserData($user_id);
			$cost_type_user	= UserPriceMatrix::GetTypeWisePriceMatrixUser("",$user_id);
		}

		$grnData 	= self::select("po_grn_master.*",'VM.vendor_code','VM.name as vendor_name','VM.regional_segment','VM.pan_no','VB.gst_no','VB.address','VM.mobile','vendor_po.po_number','vendor_po.discount_amount','vendor_po.advance_amount','vendor_po.gross_amount','vendor_po.gst_amount','vendor_po.net_amount','vendor_po.vendor_id','vendor_po.business_segment','vendor_po.approved_at as po_approve_date',
						DB::raw("BS.para_value as business_segment_name"),
						DB::raw("IFNULL(po_grn_master.invoice_id,0) AS invoice_id"),
						DB::raw("
						CASE WHEN 1=1 THEN
						(
							SELECT IFNULL(SUM(advance_amount),0)
							FROM vendor_po_invoice_master
							WHERE vendor_po_invoice_master.po_id = vendor_po.id AND vendor_po_invoice_master.status != 2
						) END AS total_invoice_advance_amount"),
						DB::raw("RemainInvoiceAmt(po_grn_master.po_id) as remain_invoice_amount"),
						DB::raw("CONCAT(company_user.firstname,' ',company_user.lastname) AS created_by_name"))
						->leftJoin("vendor_po","po_grn_master.po_id","=","vendor_po.id")
						->leftJoin("vendor_master as VM","vendor_po.vendor_id","=","VM.id")
						->leftJoin("vendor_branches as VB","VB.vendor_id","=","VM.id")
						->leftJoin("company_user","po_grn_master.created_by","=","company_user.companyuserid")
						->leftjoin('company_parameter as BS','vendor_po.business_segment',"BS.para_id")
						->with(['itemList' => function ($query) {
						$query->select('grn_id','po_item_id as item_id','received_qty as qty','vpi.item_id as id','vpi.hsn_code_id','vpi.hsn_code','vpi.rate','vpi.cgst_amount','vpi.cgst','vpi.sgst_amount','vpi.sgst','vpi.igst_amount','vpi.igst','vpi.gross_amount','vpi.gst_amount','vpi.net_amount','vpi.same_state_flag','vpi.uom','CP.para_value as uom_name','PM.title','vpi.description as product_description');
						$query->leftjoin('vendor_po_item as vpi','po_grn_items.po_item_id','=','vpi.id');
						$query->leftjoin('product_master as PM','PM.id','vpi.item_id');
						$query->leftjoin('company_parameter as CP','CP.para_id','vpi.uom');
					}]);
		$grnData->where('VB.is_head_qtr',1);
		if(!empty($po_id) && $po_id > 0){
			$grnData = $grnData->where('po_grn_master.po_id',$po_id);
		}
		if(!empty($grn_id) && $grn_id > 0){
			$grnData = $grnData->where('po_grn_master.id',$grn_id);
		}
		if (isset($request->pono) && !empty($request->pono)) {
			$grnData->where(DB::raw("vendor_po.po_number"), 'like', "%{$request->pono}%");
		}
		if (isset($request->grnno) && !empty($request->grnno)) {
			$grnData->where(DB::raw("po_grn_master.grn_code"), 'like', "%{$request->grnno}%");
		}

		if($user_type == COMPANY_USER_TYPE) {

			$grnData->where(function($query) use ($user_type,$user_id,$head_user,$cost_type_user) {
				if(!empty($head_user)){
					$query->orwhere('po_grn_master.created_by',$user_id);
					$query->orWhereIn('po_grn_master.created_by',$head_user);
				}
				if(!empty($cost_type_user)) {
					$query->orWhereIn('po_grn_master.created_by',$cost_type_user);
				}
				$query->orWhere('vendor_po.created_by',$user_id);
			});

		} else {
			$grnData->where(function($query) use ($user_type,$user_id) {
				$query->orWhere('vendor_po.created_by_type',$user_type);
				$query->orWhere('vendor_po.created_by',$user_id);
				$query->orWhere('vendor_po.vendor_id',$user_id);

			});
		}

		if (isset($request->status) && !empty($request->status)) {
			if($request->status == 1){
				$grnData->where(DB::raw("po_grn_master.status"), '=', "{$request->status}");
			} else if($request->status == "-1"){ 
				$grnData->where(DB::raw("po_grn_master.status"), '=', "{$request->status}");
			}
		}
		$grnData = $grnData->get()->toArray();
		if(!empty($grnData)){
			foreach ($grnData as $key => $grn) {
				$grnData[$key]['remaining_advance_amount'] = ($grn['advance_amount'] - $grn['total_invoice_advance_amount']);
				$grnData[$key]['grn_docs'] = MaterialReceiveMediaMaster::GetMaterialMediaData($grn['id']);
			}
		}
		return $grnData;
	}

	/*
	Use 	: Item List
	Author 	: Arun Baghel
	Date 	: 12 Sep,2022
	*/
	public function itemList(){
		 return $this->hasMany(PoGrnItems::class,'grn_id');
	}

	/*
	Use 	: Get GRN List for Invoice
	Author 	: Arun Baghel
	Date 	: 29 Sep,2022
	*/
	public static function remainingGRNrnList($request){
		$po_id 		= (isset($request->po_id) && !empty($request->po_id)) ? $request->po_id : 0;
		$grn_id 	= (isset($request->grn_id) && !empty($request->grn_id)) ? $request->grn_id : 0;
		$grnData 	= self::select("po_grn_master.id","po_grn_master.grn_code",'vendor_po.discount_amount','vendor_po.advance_amount',
			DB::raw("
			CASE WHEN 1=1 THEN
			(
				SELECT IFNULL(SUM(advance_amount),0)
				FROM vendor_po_invoice_master
				WHERE vendor_po_invoice_master.po_id = vendor_po.id AND vendor_po_invoice_master.status != 2
			) END AS total_invoice_advance_amount"))
		->leftJoin("vendor_po","po_grn_master.po_id","=","vendor_po.id")
		->where('po_grn_master.invoice_id',0);
						
		if(!empty($po_id) && $po_id > 0){
			$grnData = $grnData->where('po_grn_master.po_id',$po_id);
		}
		if(!empty($grn_id) && $grn_id > 0){
			$grnData = $grnData->where('po_grn_master.id',$grn_id);
		}
		$grnData = $grnData->get()->toArray();
		if(!empty($grnData)){
			foreach ($grnData as $key => $grn) {
				$grnData[$key]['remaining_advance_amount'] = ($grn['advance_amount'] - $grn['total_invoice_advance_amount']);
				$grnData[$key]['grn_docs'] = MaterialReceiveMediaMaster::GetMaterialMediaData($grn['id']);
			}
		}
		$segmentData = VendorPO::select('vendor_po.business_segment',
									DB::raw("cp.para_value as business_segment_name"))
								->leftjoin('company_parameter as cp','vendor_po.business_segment',"cp.para_id")
								->where('vendor_po.id',$po_id)->get()->toArray();

		$result = [];

		$result['GRN_List'] 				= $grnData;
		$result['business_segment'] 		= $segmentData[0]['business_segment'];
		$result['business_segment_name']    = $segmentData[0]['business_segment_name'];

		return !empty($result) ? $result : array();
	}
}
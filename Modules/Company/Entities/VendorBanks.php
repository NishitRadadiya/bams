<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use App\Models\MediaMaster;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use Modules\Company\Entities\VendorBranches;
use DB;
use DataTables;

class VendorBanks extends Model implements Auditable
{
	use AuditableTrait;
	protected $table = 'vendor_banks';
	protected $primarykey = 'id';
	protected $guarded = ['id'];

	protected $timestemp = true;
	protected $dates = ['deleted_at'];

	protected $fillable = [];

	public function accounttype(){
		return $this->belongsTo(CompanyParameter::class,'account_type');
	}
	/*
		Use 	: Create Vendor Conatct Person
		Author	: KANAIYALAL CHENVA
		Date 	: 11-02-2022
	*/
	public static function StoreVendorBank($request)
	{
		try {
			$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
			$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : "");
			$branch_id 		= (isset($request->branch_id) && (!empty($request->branch_id)) ? $request->branch_id : "");
			$banks			= (isset($request->banks) && (!empty($request->banks)) ? $request->banks : "");
			$bank_count 	= (isset($request->bank_count) && (!empty($request->bank_count)) ? $request->bank_count : "");
			$regional_segment = (isset($request->regional_segment) && !empty($request->regional_segment)) ? $request->regional_segment : "";
			$directBranch   = (isset($request->directBranch) && (!empty($request->directBranch)) ? $request->directBranch : "");
			$request_head_qtr = (isset($request->request_head_qtr) && (!empty($request->request_head_qtr)) ? $request->request_head_qtr : "");
			$flag 			= false;
			if (!is_array($banks)) {
				$banks 		= json_decode($banks, true);
			}

			if($web==1) {
				if($regional_segment==1) {
					unset($banks[1]);
				} else if($regional_segment==2) {
					unset($banks[0]);
				}
			} else {
				$vendorData = VendorMaster::find($vendor_id);
				$regional_segment = ($vendorData) ? $vendorData->regional_segment : 0;
			}
			if (!empty($banks)){
				foreach ($banks as $key => $bnk) {
					$bank_id 			= (isset($bnk["id"]) && !empty($bnk["id"])) ? (array)$bnk["id"]  : "";
					$bank_vendor_id 	= (isset($bnk["vendor_id"])   && !empty($bnk["vendor_id"])) ? $bnk["vendor_id"] : "";
					if(!empty($bank_id)){
						self::whereNotIn('id',$bank_id)->where('vendor_id',$bank_vendor_id)->delete();
					}
				}
				$storage_path = 'vendor/' . $request->vendor_id;
				if (count($banks)) {
					foreach ($banks as $key => $bnk) {
						$bank_id 			= (isset($bnk["id"]) && !empty($bnk["id"])) ? $bnk["id"]  : "";
						$vendorBankData 	= self::where('id',$bank_id)->first();
						$bank_ifsc_code 	= (isset($vendorBankData['ifsc_code']) && (!empty($vendorBankData['ifsc_code']) && $regional_segment==1) ? $vendorBankData['ifsc_code'] : "");
						$bank_account_no 	= (isset($vendorBankData['branch_account_no']) && (!empty($vendorBankData['branch_account_no'])) ? $vendorBankData['branch_account_no'] : "");
						$vendor_id 			= (isset($request->vendor_id) && !empty($request->vendor_id)) ? $request->vendor_id : "";
						$name_of_bank 		= (isset($bnk["name"]) && !empty($bnk["name"])) ? $bnk["name"] : "";
						$bank_branch 		= (isset($bnk["branch"]) && !empty($bnk["branch"])) ? $bnk["branch"] : "";
						$branch_address 	= (isset($bnk["address"]) && !empty($bnk["address"])) ? $bnk["address"] : "";
						$account_type 		= (isset($bnk["account_type"]) && !empty($bnk["account_type"])) ? $bnk["account_type"] : "";
						$other_details 		= (isset($bnk["other_details"]) && !empty($bnk["other_details"])) ? $bnk["other_details"] : "";
						$iban_no  			= (isset($bnk["iban_no"]) && !empty($bnk["iban_no"]) && $regional_segment==2) ? $bnk["iban_no"] : "";
						$shift_code  		= (isset($bnk["shift_code"]) && !empty($bnk["shift_code"]) && $regional_segment==2) ? $bnk["shift_code"] : "";
						$branch_account_no  = (isset($bnk["account_no"]) && !empty($bnk["account_no"])) ? $bnk["account_no"] : "";
						$intermediatory_bank = (isset($bnk["intermediatory_bank"]) && !empty($bnk["intermediatory_bank"]) && $regional_segment==2) ? $bnk["intermediatory_bank"] : "";
						$ifsc_code 			= (isset($bnk["ifsc_code"]) && !empty($bnk["ifsc_code"]) && $regional_segment==1) ? $bnk["ifsc_code"] : "";
						$status 			= (isset($bnk["status"]) && !empty($bnk["status"])) ? $bnk["status"] : 1;
						$bank 				= self::updateOrCreate(['id' => $bank_id, 'vendor_id' => $vendor_id],
																	["vendor_id"		=> $vendor_id,
																	"branch_id"			=> $branch_id,
																	"name_of_bank" 		=> $name_of_bank,
																	'bank_branch' 		=> $bank_branch,
																	'branch_address' 	=> $branch_address, 
																	'account_type' 		=> $account_type,
																	"iban_no" 			=> $iban_no,
																	"shift_code" 		=> $shift_code,
																	"branch_account_no" => $branch_account_no,
																	"intermediatory_bank" => $intermediatory_bank,
																	"ifsc_code" 		=> $ifsc_code,
																	"other_details" 	=> $other_details,
																	"status" 			=> $status,
																]);
						if($bank_ifsc_code != $ifsc_code){
							$flag 			= true;
						}
						if($bank_account_no != $branch_account_no){
							$flag 			= true;	
						}
						if($bank){
							$bank_id 				= $bank->id;
							if($request->hasFile('bank_docs_'.$key)) {
								$flag 				= true;
								if(!empty($directBranch)) {
									$flag 			= ($request_head_qtr) ? true : false;
								}
								$vendor_id			= $request->vendor_id;
								$company_id			= VendorMaster::where('id', $request->vendor_id)->value('company_id');
								$image				= $request->file('bank_docs_'.$key);
								$mediaObj			= new MediaMaster();
								$media_array_data 	= array('filename' => $request->file('bank_docs_'.$key), 'company_id' => $company_id, "path" => $storage_path, "company_user_id" => $vendor_id);
								$media_business_img	= $mediaObj->uploadImageToStorage($media_array_data);
								self::where('id',$bank_id)->update(['bank_docs'=>$media_business_img->id]);
							}
						}
					}
					if($flag){
						VendorMaster::where('id',$request->vendor_id)->update(['is_approved' => IS_NOT_APPROVE]);
					}
					VendorBranches::where('id',$branch_id)->update(['bank_id' => $bank_id]);
				}
				else{
					return "Bank Information And document count not Match..";
				}

			}
			return $bank_id;
		} catch (\Exception $e) {
			\Log::channel('vendor')->error('Vendor Bank Store Error:' . print_r($e, true));
			return $e;
		}
	}

	/*
		Use     : DeleteBanks
		Author  : KANAIYALAL CHENVA
		Date    : 11-02-2022
	*/
	public static function DeleteBanks($vendorId)
	{
		try {
			if (isset($vendorId) && !empty($vendorId)) {
				self::where('vendor_id', $vendorId)->delete();
			}
		} catch (\Exception $th) {
			return $th;
		}
	}

	/*
	Use 	: getBankDetail
	Date 	: 29 March 2022
	Author	: Hasmukhi
	*/
	public static function getBanksData($request,$vendorId=null){
		$requiredAll 		= (isset($request->requiredAll) && (!empty($request->requiredAll)) ? $request->requiredAll : 0);
		$bank_id 			= (isset($request->bank_id) && (!empty($request->bank_id)) ? $request->bank_id : 0);

		if(!empty($requiredAll)) {
			$banks 		= self::select('vendor_banks.*','vendor_master.regional_segment')->leftjoin('vendor_master','vendor_banks.vendor_id','=','vendor_master.id')->where("vendor_banks.vendor_id",$vendorId)->get();
		} else if(!empty($bank_id)) {
			$banks 		= self::find($bank_id);
			$banks 		= array($banks);
		} else {
			$banks 		= self::select('vendor_banks.*','vendor_master.regional_segment')->leftjoin('vendor_master','vendor_banks.vendor_id','=','vendor_master.id')->where("vendor_banks.vendor_id",$vendorId)->where('vendor_banks.status',1)->get();
		}
		if(!empty($banks)){
			foreach($banks as $b_key=>$b_value){
				$bank_docs 		= (isset($b_value->bank_docs) && (!empty($b_value->bank_docs)) ? MediaMaster::getMediaFromStorageById($b_value->bank_docs) : array());
				$account_type 	= (isset($b_value->account_type) && (!empty($b_value->account_type)) ? $b_value->account_type : "");
				$b_value['bank_docs'] 			= $bank_docs;
				$b_value['account_type_name'] 	= (!empty($account_type) ? CompanyParameter::where('para_id',$account_type)->value('para_value') : "");
				$b_value['display_name'] 		= ($b_value->regional_segment==1) ? $b_value->name_of_bank.' ('.$b_value->branch_account_no.')' : ((!empty($b_value->iban_no)) ? $b_value->iban_no.' ('.$b_value->branch_account_no.')' : $b_value->branch_account_no);
			}
		}
		return $banks;
	}

	/*
	Use 	: Bank Active/Inactive
	Date 	: 21/09/23
	Author	: Hardik
	*/
	public static function bankStatus($request) {
		$user_type 		= (isset($request->user_type) && !empty($request->user_type)) ? $request->user_type : '';
		$user_id_data 	= UserIdByUserType($user_type);
		$user_name_data	= UserNameByUserType($user_type);
		$bankId 		= (isset($request->bank_id) && (!empty($request->bank_id)) ? $request->bank_id : 0);
		$isActive 		= (isset($request->isActive) && (!empty($request->isActive)) ? $request->isActive : 0);
		$VendorBank = self::find($bankId);
		if (!empty($VendorBank)) {
			if ($isActive == BANK_DEACTIVE) {
				$count = VendorBranches::where('bank_id',$bankId)->count();
				if($count > 0) {
					return 2;
				}
			}
			$VendorBank->status = $isActive;
			$VendorBank->save();
			$message = ($isActive==1)?'Bank Activated':'Bank Deactivated';
			SaveCompanyActionLog((new CompanyLog)->actionBankChangeStatus,$bankId,$message,"vendor_banks",$user_id_data,$user_name_data);
			return $VendorBank->status;
		}
	}

	/*
	use 	: list query of bank
	Author 	: Hardik
	date	: 25/09/23
	*/
	public static function getBankListQuery($request,$user_type=0,$user_id=0) {
		$table			= new self;
		$table			= $table->getTable();
		$vendor_id 		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		$keyword 		= (isset($request->keyword) && (!empty($request->keyword)) ? $request->keyword : "");
		$query			= self::select("$table.*",
								DB::raw("vendor_master.name as vendor_name"),
								DB::raw("vendor_master.vendor_code as vendor_code"),
								DB::raw("vendor_master.regional_segment as regional_segment")
							)
						->leftJoin("vendor_master","$table.vendor_id","=","vendor_master.id")
						->orderBy("$table.id",'desc');

		if($user_type == VENDOR_TYPE){
			$query->where(DB::raw("$table.vendor_id"), $user_id);
		}
						
		if(!empty($vendor_id)){
			$query->where(DB::raw("$table.vendor_id"), $vendor_id);
		}
		if(isset($request->vendor_code) && !empty($request->vendor_code)){
			$query->where(DB::raw("vendor_master.vendor_code"), 'LIKE', "%{$request->vendor_code}%");
		}
		if(isset($request->vendor_name) && !empty($request->vendor_name)){
			$query->where('vendor_master.name', 'LIKE', "%{$request->vendor_name}%");
		}
		if(isset($request->bank_name) && !empty($request->bank_name)){
			$query->where(DB::raw("$table.name_of_bank"), 'LIKE', "%{$request->bank_name}%");
		}
		if(isset($request->branch) && !empty($request->branch)){
			$query->where(DB::raw("$table.bank_branch"), 'LIKE', "%{$request->branch}%");
		}
		if(isset($request->status)){
			if($request->status == '2'){
				$query->where(DB::raw("$table.status"), "0");
			} else if($request->status == '1'){
				$query->where(DB::raw("$table.status"), "1");
			}
		}
		//LiveServices::toSqlWithBinding($query);
		return $query;
	}

	/*
	use 	: list of bank
	Author 	: Hardik
	date	: 25/09/23
	*/
	public static function getAll($request,$user_type=0,$user_id=0,$paginate=false,$count=0) {
		$page 	= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 	= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$data = self::getBankListQuery($request,$user_type,$user_id);

		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->get()->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if($count == 0) {
				$data 	= $data->skip($start)->take($length);
			}
			if($paginate){
				$result = $data->paginate($limit);
			} else {
				$result = $data->get();
				foreach($result as $key=>$value) {
					$docs 		= (isset($value['bank_docs']) && (!empty($value['bank_docs'])) ? MediaMaster::getMediaFromStorageById($value['bank_docs']) : array());
					$result[$key]['docs'] = (isset($docs[0]['url']) && !empty($docs[0]['url'])) ? $docs[0]['url'] : '';
				}
			}
		}
		return $result;
	}

	/*
	Use 	: Bank list on web
	Author 	: Hardik
	Date 	: 25/09/23
	*/
	public static function bankListWeb($request,$paginate=false) {
		$data 			= self::getAll($request,0,0,$paginate);
		$totalRecord 	= self::getAll($request,0,0,$paginate,1);
		$start 			= ($request->start) ? $request->start : 0;
		$accountList 	= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
		return  DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord
			])
			->addIndexColumn('id')
			->editColumn('vendor_code',function($row) {
				$linktext = '<a title="View Vendor Details" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.route('company.vendor.view-vendor',['id'=>encode($row->vendor_id)]).'" data-title="'.__('company::vendor.vendor_code').'# '.$row->vendor_code.'"><b class="text-sm">'.$row->vendor_code.'</b></a>';
				return $linktext;
			})
			->editColumn('regional_segment', function ($row) {
				if ($row['regional_segment'] == 1) {
					return '<span class="badge badge-glow bg-primary" data-toggle="tooltip" title="Domestic">Domestic</span>';
				}else {
					return '<span class="badge badge-glow bg-success" data-toggle="tooltip"  title="International">International</span>';
				}
			})
			->editColumn('account_type', function ($row) use ($accountList) {
				foreach($accountList as $key=>$val) {
					if ($val['para_id'] == $row['account_type']) {
						return $val['para_value'];
					}
				}
			})
			->editColumn('docs', function ($row) {
				$link = '';
				if (!empty($row['docs'])) {
					$link = '<a href="'.$row['docs'].'" target="_blank"><i class="fa fa-file" aria-hidden="true" ></i></a>';
				}
				return $link;
			})
			->editColumn('status', function ($row) {
				if ($row['status']==1) {
					return '<span class="badge badge-glow bg-success" title="Active">A</span>';
				}
				return '<span class="badge badge-glow bg-danger"  title="Inactive">I</span>';
			})
			->addColumn('action', function ($row) {
				$action = ['row' => $row];
				return view("company::vendor.bank.action", $action)->render();
			})
			->rawColumns(['vendor_code','status','regional_segment','account_type','docs','action'])
			->make(true);
	}
}

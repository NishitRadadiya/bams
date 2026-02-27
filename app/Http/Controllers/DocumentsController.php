<?php
/*
|--------------------------------------------------------------------------
| Documents Controller
|--------------------------------------------------------------------------
| This controller handles the Documents Management Module
|
*/
namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

use Validator;
use Redirect;
use DB;
use DataTables;
use Carbon\Carbon;
use Carbon\CarbonInterval;

use App\User;
use App\Models\Documents;
use App\Models\DocumentHistory;
use App\Models\AdminTransaction;
use App\Models\AdminActionLog;
use App\Models\Media;

class DocumentsController extends Controller
{
	use AuthenticatesUsers;

	public $redirectPath = '';
	public $redirectAfterLogout = '';

	/**
	 * Create a new authentication controller instance.
	 *
	 * @return void
	 */
	public function __construct()
	{

	}

	/**
	* Function Name : index
	* @param
	* @return
	* @author Kalpak Prajapati
	*/
	public function index(Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnList_Documents;
		CheckTransactionAccess($this->TRANSACTION_ID);
		return view('admin.documents.list',['AdminTransaction'=>(new AdminTransaction),
											'AssignedTo'=>$request->get("AssignedTo"),
											'PAGE_TITLE'=>"Manage Documents"]);
	}

	/**
	* Function Name : getRecordList
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function getRecordList(Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnList_Documents;
		$HTTP_CODE = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE)
		{
			$Document 	= new Documents;
			$model 		= Documents::select(RDADMIN_TBL_DOCUMENTS.".*",
											"AT.display_name as AssignedTo",
											"LC.display_name as LastCommentBy",
											DB::raw("IF(".RDADMIN_TBL_DOCUMENTS.".status = ".$Document->STATUS_CLOSED.",'-',DATEDIFF('".date("Y-m-d H:i:s")."',".RDADMIN_TBL_DOCUMENTS.".last_comment_on)) AS Doc_Since"),
											"DS.para_value as Doc_Status",
											"U1.display_name as Created",
											"U2.display_name as Updated")
					->leftjoin(RDADMIN_TBL_PARAMETER." as DS",RDADMIN_TBL_DOCUMENTS.".status","=","DS.para_id")
					->leftjoin(RDADMIN_TBL_USER." as AT",RDADMIN_TBL_DOCUMENTS.".last_assigned_to","=","AT.adminuserid")
					->leftjoin(RDADMIN_TBL_USER." as LC",RDADMIN_TBL_DOCUMENTS.".last_comment_by","=","LC.adminuserid")
					->leftjoin(RDADMIN_TBL_USER." as U1",RDADMIN_TBL_DOCUMENTS.".created_by","=","U1.adminuserid")
					->leftjoin(RDADMIN_TBL_USER." as U2",RDADMIN_TBL_DOCUMENTS.".updated_by","=","U2.adminuserid");
				// $model->where(function ($query) {
				// 	$query->where(RDADMIN_TBL_DOCUMENTS.'.created_by',GetLoginUserID())
				// 			->orWhere(RDADMIN_TBL_DOCUMENTS.'.last_assigned_to',GetLoginUserID());
				// });
				return Datatables::eloquent($model)
						->editColumn('status', function(Documents $row) {
							$Params = ['status' => $row->status,'Document'=>$row];
							return view("admin.documents.status",$Params)->render();
						})
						->editColumn('AssignedTo', function(Documents $row) {
							return (!empty($row->AssignedTo)?$row->AssignedTo:"-");
						})
						->editColumn('last_comment_on', '{{ dateFormat($last_comment_on,LIST_DATETIME_FORMAT) }}')
						->editColumn('created_at', '{{ dateFormat($created_at,LIST_DATETIME_FORMAT) }}')
						->editColumn('updated_at', '{{ dateFormat($updated_at,LIST_DATETIME_FORMAT) }}')
						->addColumn('action', function(Documents $row) {
							$row->encid = encode($row->id);
							$Params 	= ['row' => $row,'AdminTransaction'=> new AdminTransaction];
							return view("admin.documents.action",$Params)->render();
						})
						->rawColumns(['status', 'action'])
						->filter(function ($query)
						{
							$Document 		= new Documents;
							$search_text 	= request()->get("search");
							$AssignedTo 	= request()->get("AssignedTo");
							$keyword 		= "";
							if (isset($search_text['value'])) {
								$keyword = $search_text['value'];
							}
							if(!empty($keyword)) {
								$query->where(function ($query) use ($keyword) {
									$query->where(RDADMIN_TBL_DOCUMENTS.'.code', 'LIKE', '%'.$keyword.'%')
										  ->orWhere(RDADMIN_TBL_DOCUMENTS.'.title', 'LIKE', '%'.$keyword.'%')
										  ->orWhere('AT.display_name', 'LIKE', '%'.$keyword.'%')
										  ->orWhere('DS.para_value', 'LIKE', '%'.$keyword.'%')
										  ->orWhere('U1.display_name', 'LIKE', '%'.$keyword.'%')
										  ->orWhere('U2.display_name', 'LIKE', '%'.$keyword.'%');
								});
							}
							if (!empty($AssignedTo)) {
								if (ctype_digit($AssignedTo)) {
									$query->Where(RDADMIN_TBL_DOCUMENTS.'.last_assigned_to',intval($AssignedTo));
								} else {
									$query->Where(RDADMIN_TBL_DOCUMENTS.'.last_assigned_to',intval(decode($AssignedTo)));
								}
								$query->Where(RDADMIN_TBL_DOCUMENTS.'.status',$Document->STATUS_ASSIGNED);
							}
						})
						->make(true);
		} else {
			return $HTTP_CODE;
		}
	}

	/**
	* Function Name : editrecord
	* @param string $UID
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function editrecord($UID="",Request $request)
	{
		$this->TRANSACTION_ID = empty($UID)?(new AdminTransaction)->TrnAdd_Documents:(new AdminTransaction)->TrnEdit_Documents;
		CheckTransactionAccess($this->TRANSACTION_ID);
		if ($request->isMethod('post'))
		{
			$UID        = $request->get("id");
			$ID         = decode($UID);
			$ModelID    = "";
			if (!empty($ID)) {
				$ModelID = ",".$ID;
				$messages 		= [	'doc_file.mimes' => 'Only png, jpg, jpeg, pdf are allowed',
									'doc_file.max' => 'Sorry! Maximum allowed size for an image is 5MB'];
				$validator = Validator::make($request->all(), [	'title'		=> 'required|max:255|regex:/[0-9A-Za-z ]/',
																'doc_file'  => 'nullable|mimes:png,jpg,jpeg,pdf|max:5120',
																'doc_no'   	=> 'required|max:50|regex:/[0-9A-Za-z ]/|unique:'.RDADMIN_TBL_DOCUMENTS.',doc_no'.$ModelID]);
			} else {
				$validator = Validator::make($request->all(), [	'title'		=> 'required|max:255|regex:/[0-9A-Za-z ]/',
																'doc_no'   	=> 'required|max:50|regex:/[0-9A-Za-z ]/|unique:'.RDADMIN_TBL_DOCUMENTS.',doc_no'.$ModelID,
																'doc_file'  => 'nullable|mimes:png,jpg,jpeg,pdf|max:5120',
																'comment' 	=> 'required|max:1000']);
			}
			if ($validator->fails())
			{
				$messages   = $validator->messages();
				$status     = 0;
				$msg 		= "";
				return Redirect::back()->withInput($request->input())->withErrors($messages);
			}
			if (!empty($UID)) {
				$Document   = Documents::find($ID);
				if (!empty($Document)) {
					$AssignedTo					= $request->get("last_assigned_to");
					$LastComment 				= $request->get("comment");
					$Document->doc_no 			= $request->get("doc_no");
					$Document->title 			= $request->get("title");
					$Document->consumer_name 	= $request->get("consumer_name");
					$Document->consumer_no 		= $request->get("consumer_no");
					$Document->mobile 			= $request->get("mobile");
					$Document->address 			= $request->get("address");
					if (!empty($LastComment)) {
						$Document->last_comment 	= $LastComment;
						$Document->last_comment_on 	= date("Y-m-d H:i:s");
						$Document->last_comment_by 	= GetLoginUserID();
					}
					if (!empty($AssignedTo) && $Document->last_assigned_to != $AssignedTo) {
						$Document->last_assigned_to = $AssignedTo;
					}
					if ($Document->status == $Document->STATUS_NOT_ASSIGNED) {
						$Document->status = $Document->STATUS_ASSIGNED;
					} else if ($Document->status == $Document->STATUS_CLOSED) {
						$Document->status = $Document->STATUS_ASSIGNED;
					}
					$Document->updated_by   	= GetLoginUserID();
					if ($request->hasFile("doc_file")) {
						$doc_file  		= $request->file('doc_file');
						$mediaObj       = new Media();
						$mediaResponse  = $mediaObj->uploadImage(array('filename' => $doc_file,'user_id'=>GetLoginUserID()));
						if (isset($mediaResponse->id)) {
							$Document->doc_file = $mediaResponse->id;
						}
					}
					$Document->save();
					if (!empty($LastComment)) {
						$DocumentHistory 				= new DocumentHistory;
						$DocumentHistory->document_id 	= $Document->id;
						$DocumentHistory->comment_by 	= GetLoginUserID();
						$DocumentHistory->comments 		= $LastComment;
						$DocumentHistory->status 		= 1;
						$DocumentHistory->created_by   	= GetLoginUserID();
						$DocumentHistory->updated_by  	= GetLoginUserID();
						$DocumentHistory->save();
					}
					SaveAdminActionLog((new AdminActionLog)->actionEditDocument,$Document->id,"Document updated");
					session()->flash('success',"Document updated !!!");
					return redirect(route("view-documents"));
				} else {
					$messages[0] = "Please select valid record.";
					return Redirect::back()->withInput($request->input())->withErrors($messages);
				}
			} else {
				$Document               	= new Documents;
				$AssignedTo					= $request->get("last_assigned_to");
				$Document->doc_no 			= $request->get("doc_no");
				$Document->title    		= $request->get("title");
				$Document->consumer_name 	= $request->get("consumer_name");
				$Document->consumer_no 		= $request->get("consumer_no");
				$Document->mobile 			= $request->get("mobile");
				$Document->address 			= $request->get("address");
				$Document->code    			= Documents::GetDocumentCode();
				$Document->last_comment 	= $request->get("comment");
				$Document->last_comment_on 	= date("Y-m-d H:i:s");
				$Document->last_comment_by 	= GetLoginUserID();
				$Document->last_assigned_to = $AssignedTo;
				$Document->status       	= !empty($AssignedTo)?$Document->STATUS_ASSIGNED:$Document->STATUS_NOT_ASSIGNED;
				$Document->created_by   	= GetLoginUserID();
				$Document->updated_by  		= GetLoginUserID();
				if ($request->hasFile("doc_file")) {
					$doc_file  		= $request->file('doc_file');
					$mediaObj       = new Media();
					$mediaResponse  = $mediaObj->uploadImage(array('filename' => $doc_file,'user_id'=>GetLoginUserID()));
					if (isset($mediaResponse->id)) {
						$Document->doc_file = $mediaResponse->id;
					}
				}
				$Document->save();

				$DocumentHistory 				= new DocumentHistory;
				$DocumentHistory->document_id 	= $Document->id;
				$DocumentHistory->comment_by 	= GetLoginUserID();
				$DocumentHistory->comments 		= "Document Created by ".GetLoginUserName();
				$DocumentHistory->status 		= 1;
				$DocumentHistory->created_by   	= GetLoginUserID();
				$DocumentHistory->updated_by  	= GetLoginUserID();
				$DocumentHistory->save();

				SaveAdminActionLog((new AdminActionLog)->actionEditDocument,$Document->id,"New Document added");
				session()->flash('success',"Document updated !!!");
				return redirect(route("view-documents"));
			}
		}
		$AdminUsers 	= User::select(DB::raw("CONCAT(".RDADMIN_TBL_USER.".display_name,' (',DS.para_value,')',' - ',".RDADMIN_TBL_USER.".mobile) as Admin_User_Name"),"adminuserid")
							->leftjoin(RDADMIN_TBL_PARAMETER." as DS",RDADMIN_TBL_USER.".para_designation_id","=","DS.para_id")
							->where(RDADMIN_TBL_USER.".adminuserid","!=",GetLoginUserID())
							->where(RDADMIN_TBL_USER.".status","A")
							->pluck("Admin_User_Name","adminuserid")
							->toArray();
		if (!empty($UID)) {
			$ID     	= decode($UID);
			$Document   = Documents::find($ID);
			if (!empty($Document)) {
				$Document->encid = encode($Document->id);
				return view('admin.documents.modify',[	'Document'=>$Document,
														'AdminUsers'=>$AdminUsers,
														'PAGE_TITLE'=>"Manage Documents"]);
			} else {
				session()->flash('errormessage',"This is not the page you are looking for.");
				return view('admin.documents.errorpage');
			}
		} else {
			return view('admin.documents.modify',[	'Document'=>new Documents,
													'AdminUsers'=>$AdminUsers,
													'PAGE_TITLE'=>"Manage Documents"]);
		}
	}

	/**
	* Function Name : removerecord
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function removerecord(Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnDelete_Documents;
		$HTTP_CODE  = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			$UID        = $request->get("id");
			$ID         = decode($UID);
			$Document   = Documents::find($ID);
			if (!empty($Document)) {
				$Document->status = $Document->STATUS_DELETED;
				$Document->save();
				SaveAdminActionLog((new AdminActionLog)->actionDeleteDocument,$Document->id,"Document removed");
				return response()->json(['status' => 0, 'message' => "Document removed !!!"]);
			} else {
				return response()->json(['status' => 1, 'message' => "Please select valid record."]);
			}
		} else {
			return response()->json(['status' => 1, 'message' => UNAUTHORIZED_ACCESS_MESSAGE]);
		}
	}

	/**
	* Function Name : documenthistory
	* @param
	* @return
	* @author Kalpak Prajapati
	*/
	public function documenthistory($UID="",Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnList_Documents;
		CheckTransactionAccess($this->TRANSACTION_ID);
		$DocumentHistory = 	DocumentHistory::select(RDADMIN_TBL_DOCUMENT_HISTORY.".*",
													"LC.display_name as CommentedBy",
													"U1.display_name as Created",
													"U2.display_name as Updated")
							->leftjoin(RDADMIN_TBL_USER." as LC",RDADMIN_TBL_DOCUMENT_HISTORY.".comment_by","=","LC.adminuserid")
							->leftjoin(RDADMIN_TBL_USER." as U1",RDADMIN_TBL_DOCUMENT_HISTORY.".created_by","=","U1.adminuserid")
							->leftjoin(RDADMIN_TBL_USER." as U2",RDADMIN_TBL_DOCUMENT_HISTORY.".updated_by","=","U2.adminuserid")
							->where(RDADMIN_TBL_DOCUMENT_HISTORY.".document_id",decode($UID))
							->orderby(RDADMIN_TBL_DOCUMENT_HISTORY.".created_at","ASC")
							->get();
		if (!empty($DocumentHistory)) {
			$PrevDate = "";
			foreach ($DocumentHistory as $DocumentHistoryLog)
			{
				$TimeDiff = "";
				if (!empty($PrevDate))
				{
					$to 			= Carbon::createFromFormat('Y-m-d H:i:s',$PrevDate);
					$from 			= Carbon::createFromFormat('Y-m-d H:i:s',$DocumentHistoryLog->created_at);
					$TimeDiffHours 	= $from->diffInHours($to);
					$TimeDiffMin 	= $from->diffInMinutes($to);
					$TimeDiffSec 	= $from->diffInSeconds($to);
					$TimeDiffDays 	= $from->diffInDays($to);
					if ($TimeDiffDays >= 1) {
						$TimeDiff	= ($TimeDiffDays <= 1)?$TimeDiffDays." Day":$TimeDiffDays." Days";
					} else if ($TimeDiffHours >= 1) {
						$TimeDiff	= ($TimeDiff <= 1)?$TimeDiffHours." Hour":$TimeDiffHours." Hours";
					} else if ($TimeDiffMin >= 1) {
						$TimeDiff	= ($TimeDiffMin <= 1)?$TimeDiffMin." min":$TimeDiffMin." mins";
						$Seconds 	= ($TimeDiffSec - ($TimeDiffMin * 60));
						if ($Seconds > 0) {
							$TimeDiff = $TimeDiff." ".(($Seconds <= 1)?$Seconds." Second":$Seconds." Seconds");
						}
					} else if ($TimeDiffSec >= 1) {
						$TimeDiff	= ($TimeDiffSec <= 1)?$TimeDiffSec." Second":$TimeDiffSec." Seconds";
					}
					$DocumentHistoryLog->history_days = $TimeDiff;
				} else {
					$DocumentHistoryLog->history_days = $TimeDiff;
				}
				$PrevDate = $DocumentHistoryLog->created_at;
			}
		}
		return view('admin.documents.history',[	'AdminTransaction'=>(new AdminTransaction),
												'DocumentHistory'=>$DocumentHistory,
												'DocumentHistoryCount'=>$DocumentHistory->count(),
												'PAGE_TITLE'=>"View Document History"]);
	}

	/**
	* Function Name : forwarddocument
	* @param
	* @return
	* @author Kalpak Prajapati
	*/
	public function forwarddocument($UID="",Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnForward_Documents;
		CheckTransactionAccess($this->TRANSACTION_ID);
		if ($request->isMethod('post'))
		{
			$UID        = $request->get("id");
			$ID         = decode($UID);
			$ModelID    = "";
			$messages 	= [	'last_assigned_to.required' => 'Assigned To is required field !',
							'last_assigned_to.exists' => 'Please select valid Assigned person!',
							'status.required' => 'Please either Approve or Reject the document.'];
			$validator 	= Validator::make($request->all(), ['last_assigned_to'	=> 'required|exists:'.RDADMIN_TBL_USER.',adminuserid',
															'status'			=> 'required|min:1|max:1',
															'comment' 			=> 'required|max:1000'],$messages);
			if ($validator->fails()) {
				$messages   = $validator->messages();
				return response()->json(['status' => 1, 'message' => implode("<br />",$messages->all())]);
			}
			if (!empty($UID)) {
				$Document   = Documents::find($ID);
				if (!empty($Document))
				{
					$AssignedTo		= $request->get("last_assigned_to");
					$AssignedUser 	= User::where("adminuserid",$AssignedTo)->first();
					$LastComment 	= $request->get("comment");
					if (!empty($LastComment)) {
						$Document->last_comment 	= $LastComment;
						$Document->last_comment_on 	= date("Y-m-d H:i:s");
						$Document->last_comment_by 	= GetLoginUserID();
					}
					if (!empty($AssignedTo) && !$Document->last_assigned_to != $AssignedTo) {
						$Document->last_assigned_to = $AssignedTo;
					}
					if ($Document->status == $Document->STATUS_NOT_ASSIGNED) {
						$Document->status = $request->get("status");
					}
					if ($AssignedUser->para_designation_id == DOCUMENT_CLOSE_ID) {
						$Document->status = $Document->STATUS_CLOSED;
					}
					$Document->updated_by = GetLoginUserID();
					$Document->save();
					if (!empty($LastComment)) {
						$DocumentHistory 				= new DocumentHistory;
						$DocumentHistory->document_id 	= $Document->id;
						$DocumentHistory->comment_by 	= GetLoginUserID();
						$DocumentHistory->comments 		= $LastComment;
						$DocumentHistory->status 		= 1;
						$DocumentHistory->created_by   	= GetLoginUserID();
						$DocumentHistory->updated_by  	= GetLoginUserID();
						$DocumentHistory->save();
					}
					if ($AssignedUser->para_designation_id == DOCUMENT_CLOSE_ID) {
						SaveAdminActionLog((new AdminActionLog)->actionCloseDocument,$Document->id,"Document Closed !!!");
					} else {
						SaveAdminActionLog((new AdminActionLog)->actionForwardDocument,$Document->id,"Document forwarded !!!");
					}
					return response()->json(['status' => 0, 'message' => "Document comment updated !!!"]);
				} else {
					return response()->json(['status' => 1, 'message' => "Please select valid record."]);
				}
			} else {
				session()->flash('errormessage',"This is not the page you are looking for.");
				return view('admin.documents.errorpage');
			}
		}
		$AdminUsers     = User::select(DB::raw("CONCAT(display_name,' (',username,')') as Admin_User_Name"),"adminuserid")->where("adminuserid","!=",GetLoginUserID())->where("status","A")->pluck("Admin_User_Name","adminuserid")->toArray();
		if (!empty($UID)) {
			$ID     	= decode($UID);
			$Document   = Documents::find($ID);
			if (!empty($Document)) {
				$Document->encid = encode($Document->id);
				$doc_url			= "";
				if (!empty($Document->doc_file)) {
					$Media          = new Media;
					$Response       = $Media->getMediaList($Document->doc_file);
					$media_images   = json_decode($Response->getContent())->media_images;
					if (isset($media_images[0]) && !empty($media_images[0])) {
						$doc_url = $media_images[0]->image;
					}
				}
				$Document->doc_url = $doc_url;
				return view('admin.documents.forward',['Document'=>$Document,'AdminUsers'=>$AdminUsers,'PAGE_TITLE'=>"Manage Documents"]);
			} else {
				session()->flash('errormessage',"This is not the page you are looking for.");
				return view('admin.documents.errorpage');
			}
		} else {
			session()->flash('errormessage',"This is not the page you are looking for.");
			return view('admin.documents.errorpage');
		}
	}

	/**
	* Function Name : closedocument
	* @param
	* @return
	* @author Kalpak Prajapati
	*/
	public function closedocument($UID="",Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnForward_Documents;
		CheckTransactionAccess($this->TRANSACTION_ID);
		if ($request->isMethod('post'))
		{
			$UID        = $request->get("id");
			$ID         = decode($UID);
			$ModelID    = "";
			$validator 	= Validator::make($request->all(), ['comment'=>'required|max:1000']);
			if ($validator->fails()) {
				$messages   = $validator->messages();
				return response()->json(['status' => 1, 'message' => implode("<br />",$messages->all())]);
			}
			if (!empty($UID)) {
				$Document   = Documents::find($ID);
				if (!empty($Document))
				{
					$LastComment 	= $request->get("comment");
					if (!empty($LastComment)) {
						$Document->last_comment 	= $LastComment;
						$Document->last_comment_on 	= date("Y-m-d H:i:s");
						$Document->last_comment_by 	= GetLoginUserID();
					}
					$Document->status 		= $Document->STATUS_CLOSED;
					$Document->updated_by 	= GetLoginUserID();
					$Document->save();
					if (!empty($LastComment)) {
						$DocumentHistory 				= new DocumentHistory;
						$DocumentHistory->document_id 	= $Document->id;
						$DocumentHistory->comment_by 	= GetLoginUserID();
						$DocumentHistory->comments 		= $LastComment;
						$DocumentHistory->status 		= 1;
						$DocumentHistory->created_by   	= GetLoginUserID();
						$DocumentHistory->updated_by  	= GetLoginUserID();
						$DocumentHistory->save();
					}
					SaveAdminActionLog((new AdminActionLog)->actionCloseDocument,$Document->id,"Document Closed !!!");
					return response()->json(['status' => 0, 'message' => "Document comment updated !!!"]);
				} else {
					return response()->json(['status' => 1, 'message' => "Please select valid record."]);
				}
			} else {
				session()->flash('errormessage',"This is not the page you are looking for.");
				return view('admin.documents.errorpage');
			}
		}
		if (!empty($UID)) {
			$ID     	= decode($UID);
			$Document   = Documents::find($ID);
			if (!empty($Document)) {
				$Document->encid 	= encode($Document->id);
				$doc_url			= "";
				if (!empty($Document->doc_file)) {
					$Media          = new Media;
					$Response       = $Media->getMediaList($Document->doc_file);
					$media_images   = json_decode($Response->getContent())->media_images;
					if (isset($media_images[0]) && !empty($media_images[0])) {
						$doc_url = $media_images[0];
					}
				}
				$Document->doc_url = $doc_url;
				return view('admin.documents.closedocument',['Document'=>$Document,'PAGE_TITLE'=>"Manage Documents"]);
			} else {
				session()->flash('errormessage',"This is not the page you are looking for.");
				return view('admin.documents.errorpage');
			}
		} else {
			session()->flash('errormessage',"This is not the page you are looking for.");
			return view('admin.documents.errorpage');
		}
	}
}
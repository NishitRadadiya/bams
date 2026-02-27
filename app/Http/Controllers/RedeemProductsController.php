<?php
/*
|--------------------------------------------------------------------------
| Role Controller
|--------------------------------------------------------------------------
| This controller handles the Role Management Module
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

use App\User;
use App\Models\RedeemProducts;
use App\Models\AdminTransaction;
use App\Models\AdminActionLog;

class RedeemProductsController extends Controller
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
	public function index()
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnList_Documents;
		CheckTransactionAccess($this->TRANSACTION_ID);
		return view('admin.products.list',['AdminTransaction'=>(new AdminTransaction),'PAGE_TITLE'=>"Manage Redeem Products"]);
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
			$model = Documents::select(	RDADMIN_TBL_REDEEM_PRODUCTS.".*",
										"PM.media_title",
										"U1.display_name as Created",
										"U2.display_name as Updated")
					->leftjoin(RDADMIN_TBL_MEDIA." as PM",RDADMIN_TBL_REDEEM_PRODUCTS.".media_id","=","PM.id")
					->leftjoin(RDADMIN_TBL_USER." as U1",RDADMIN_TBL_DOCUMENTS.".created_by","=","U1.adminuserid")
					->leftjoin(RDADMIN_TBL_USER." as U2",RDADMIN_TBL_DOCUMENTS.".updated_by","=","U2.adminuserid");
				return Datatables::eloquent($model)
						->editColumn('status', function(RedeemProducts $row) {
							$Params = ['status' => $row->status,'RedeemProducts'=>$row];
							return view("admin.products.status",$Params)->render();
						})
						->editColumn('created_at', '{{ dateFormat($created_at,LIST_DATETIME_FORMAT) }}')
						->editColumn('updated_at', '{{ dateFormat($updated_at,LIST_DATETIME_FORMAT) }}')
						->addColumn('action', function(Documents $row) {
							$row->encid = encode($row->id);
							$Params 	= ['row' => $row,'AdminTransaction'=> new AdminTransaction];
							return view("admin.products.action",$Params)->render();
						})
						->rawColumns(['status', 'action'])
						->filter(function ($query)
						{
							$search_text 	= request()->get("search");
							$keyword 		= "";
							if (isset($search_text['value'])) {
								$keyword = $search_text['value'];
							}
							if(!empty($keyword)) {
								$query->where(function ($query) use ($keyword) {
									$query->where(RDADMIN_TBL_DOCUMENTS.'.code', 'LIKE', '%'.$keyword.'%')
										  ->orWhere(RDADMIN_TBL_DOCUMENTS.'.title', 'LIKE', '%'.$keyword.'%')
										  ->orWhere('AT.display_name', 'LIKE', '%'.$keyword.'%')
										  ->orWhere('U1.display_name', 'LIKE', '%'.$keyword.'%')
										  ->orWhere('U2.display_name', 'LIKE', '%'.$keyword.'%');
								});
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
				$validator = Validator::make($request->all(), [	'title'		=> 'required|max:255|regex:/[0-9A-Za-z ]/']);
			} else {
				$validator = Validator::make($request->all(), [	'title'		=> 'required|max:255|regex:/[0-9A-Za-z ]/',
																'comment' 	=> 'required|max:1000']);
			}
			if ($validator->fails()) {
				$messages   = $validator->messages();
				return response()->json(['status' => 1, 'message' => implode("<br />",$messages->all())]);
			}
			if (!empty($UID)) {
				$Document   = Documents::find($ID);
				if (!empty($Document)) {
					$AssignedTo					= $request->get("last_assigned_to");
					$LastComment 				= $request->get("comment");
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
					}
					$Document->updated_by   	= GetLoginUserID();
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
					return response()->json(['status' => 0, 'message' => "Document updated !!!"]);
				} else {
					return response()->json(['status' => 1, 'message' => "Please select valid record."]);
				}
			} else {
				$Document               	= new Documents;
				$AssignedTo					= $request->get("assigned_to");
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
				$Document->save();
				SaveAdminActionLog((new AdminActionLog)->actionEditDocument,$Document->id,"New Document added");
				return response()->json(['status' => 0, 'message' => "Document saved !!!"]);
			}
		}
		$AdminUsers     = User::select(DB::raw("CONCAT(display_name,' (',username,')') as Admin_User_Name"),"adminuserid")->where("adminuserid","!=",GetLoginUserID())->where("status","A")->pluck("Admin_User_Name","adminuserid")->toArray();
		if (!empty($UID)) {
			$ID     	= decode($UID);
			$Document   = Documents::find($ID);
			if (!empty($Document)) {
				$Document->encid = encode($Document->id);
				return view('admin.documents.modify',['Document'=>$Document,'AdminUsers'=>$AdminUsers,'PAGE_TITLE'=>"Manage Documents"]);
			} else {
				session()->flash('errormessage',"This is not the page you are looking for.");
				return view('admin.documents.errorpage');
			}
		} else {
			return view('admin.documents.modify',['Document'=>new Documents,'AdminUsers'=>$AdminUsers,'PAGE_TITLE'=>"Manage Documents"]);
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
							->orderby(RDADMIN_TBL_DOCUMENT_HISTORY.".created_at","DESC")
							->get();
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
				if (!empty($Document)) {
					$AssignedTo					= $request->get("last_assigned_to");
					$LastComment 				= $request->get("comment");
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
					$Document->updated_by   	= GetLoginUserID();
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
					SaveAdminActionLog((new AdminActionLog)->actionForwardDocument,$Document->id,"Document comment updated");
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
}
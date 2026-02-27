<?php
/*
|--------------------------------------------------------------------------
| User Controller
|--------------------------------------------------------------------------
| This controller handles the User Management Module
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

use App\Models\Parameter;
use App\Models\AdminTransaction;
use App\Models\AdminActionLog;

class ParameterController extends Controller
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
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnParameterList;
		CheckTransactionAccess($this->TRANSACTION_ID);
		return view('admin.parameter.list',['AdminTransaction'=>(new AdminTransaction),'PAGE_TITLE'=>"Manage Parameters"]);
	}

	/**
	* Function Name : getParameterList
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function getParameterList(Request $request) {
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnParameterList;
		$HTTP_CODE = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			$model = Parameter::select(RDADMIN_TBL_PARAMETER.".*","PP.para_value as ParentParameter",
									"U1.display_name as Created","U2.display_name as Updated")
					->leftjoin(RDADMIN_TBL_PARAMETER." as PP",RDADMIN_TBL_PARAMETER.".para_parent_id","=","PP.para_id")
					->leftjoin(RDADMIN_TBL_USER." as U1",RDADMIN_TBL_PARAMETER.".created_by","=","U1.adminuserid")
					->leftjoin(RDADMIN_TBL_USER." as U2",RDADMIN_TBL_PARAMETER.".updated_by","=","U2.adminuserid");
				return Datatables::eloquent($model)
						->editColumn('status', function(Parameter $row) {
							$Params     = ['status' => $row->status];
							return view("admin.parameter.status",$Params)->render();
						})
						->editColumn('created_at', '{{ dateFormat($created_at,LIST_DATETIME_FORMAT) }}')
						->editColumn('updated_at', '{{ dateFormat($updated_at,LIST_DATETIME_FORMAT) }}')
						->addColumn('action', function(Parameter $row) {
							$row->encid = encode($row->para_id);
							$Params     = ['row' => $row,'AdminTransaction'=> new AdminTransaction];
							return view("admin.parameter.action",$Params)->render();
						})
						->rawColumns(['status', 'action'])
						->filter(function ($query)
						{
							$search_text    = request()->get("search");
							$keyword        = "";
							if (isset($search_text['value'])) {
								$keyword = $search_text['value'];
							}
							if(!empty($keyword)) {
								$query->where(function ($query) use ($keyword) {
									$query->where(RDADMIN_TBL_PARAMETER.'.para_value', 'LIKE', '%'.$keyword.'%')
										  ->orWhere(RDADMIN_TBL_PARAMETER.'.para_desc', 'LIKE', '%'.$keyword.'%')
										  ->orWhere('PP.para_value', 'LIKE', '%'.$keyword.'%')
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
	* Function Name : editparameter
	* @param string $UID
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function editparameter($UID="",Request $request)
	{
		$this->TRANSACTION_ID = empty($UID)?(new AdminTransaction)->TrnParameterAdd:(new AdminTransaction)->TrnParameterEdit;
		CheckTransactionAccess($this->TRANSACTION_ID);
		$ParentParameters = Parameter::where("para_parent_id",0)->pluck("para_value","para_id")->toArray();
		if ($request->isMethod('post'))
		{
			$UID        = $request->get("id");
			$ID         = decode($UID);
			$ModelID    = "";
			if (!empty($ID)) {
				$ModelID = ",".$ID.",para_id";
			}
			$arrValidation = [  'para_value'        => 'required|regex:/[0-9A-Za-z ]/',
								'parent_para_id'    => 'required|exists:'.RDADMIN_TBL_PARAMETER.',para_id',
								'status'            => 'required|max:1|min:1'];
			$validator  = Validator::make($request->all(),$arrValidation);
			if ($validator->fails()) {
				$messages = $validator->messages();
				return response()->json(['status' => 1, 'message' => implode("<br />",$messages->all())]);
			}
			if (!empty($UID)) {
				$Parameter   = Parameter::find($ID);
				if (!empty($Parameter)) {
					Parameter::saveParameter($ID,$request);
					return response()->json(['status' => 0, 'message' => "Parameter saved successfully."]);
				} else {
					return response()->json(['status' => 1, 'message' => "Please select valid record."]);
				}
			} else {
				Parameter::saveParameter(0,$request);
				return response()->json(['status' => 0, 'message' => "Parameter saved successfully."]);
			}
		}
		if (!empty($UID)) {
			$ID             = decode($UID);
			$Parameter      = Parameter::find($ID);
			if (!empty($Parameter)) {
				$Parameter->encid = encode($Parameter->para_id);
				return view('admin.parameter.modify',[  'Parameter'=>$Parameter,
														'ParentParameters'=>$ParentParameters,
														'page_action'=>route('save-parameter')]);
			} else {
				session()->flash('errormessage',"This is not the page you are looking for.");
				return view('admin.parameter.errorpage');
			}
		} else {
			return view('admin.parameter.modify',[  'Parameter'=>new Parameter,
													'ParentParameters'=>$ParentParameters,
													'page_action'=>route('save-parameter')]);
		}
	}

	/**
	* Function Name : removeparameter
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function removeparameter(Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnParameterDelete;
		$HTTP_CODE  = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			$UID            = $request->get("id");
			$ID             = decode($UID);
			$Parameter      = Parameter::find($ID);
			if (!empty($Parameter)) {
				return $Parameter->removeparameter($ID);
			} else {
				return response()->json(['status' => 1, 'message' => "Please select valid record."]);
			}
		} else {
			return response()->json(['status' => 1, 'message' => UNAUTHORIZED_ACCESS_MESSAGE]);
		}
	}

	/**
	* Function Name : editparametertype
	* @param string $UID
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function editparametertype($UID="",Request $request)
	{
		$this->TRANSACTION_ID = empty($UID)?(new AdminTransaction)->TrnParameterTypeAdd:(new AdminTransaction)->TrnParameterTypeEdit;
		CheckTransactionAccess($this->TRANSACTION_ID);
		if ($request->isMethod('post'))
		{
			$UID        = $request->get("id");
			$ID         = decode($UID);
			$ModelID    = "";
			if (!empty($ID)) {
				$ModelID = ",".$ID.", para_id";
			}
			$validator = Validator::make($request->all(), [
				'para_value'        => 'required|regex:/[0-9A-Za-z ]/|unique:'.RDADMIN_TBL_PARAMETER.',para_value'.$ModelID,
				'status'            => 'required|max:1|min:1']);
			if ($validator->fails()) {
				$messages   = $validator->messages();
				return response()->json(['status' => 1, 'message' => implode("<br />",$messages->all())]);
			}
			if (!empty($UID)) {
				$Parameter   = Parameter::find($ID);
				if (!empty($Parameter)) {
					Parameter::saveParameter($ID,$request);
					return response()->json(['status' => 0, 'message' => "Parameter saved successfully."]);
				} else {
					return response()->json(['status' => 1, 'message' => "Please select valid record."]);
				}
			} else {
				Parameter::saveParameter(0,$request);
				return response()->json(['status' => 0, 'message' => "Parameter saved successfully."]);
			}
		}
		if (!empty($UID)) {
			$ID             = decode($UID);
			$Parameter      = Parameter::find($ID);
			if (!empty($Parameter)) {
				$Parameter->encid = encode($Parameter->para_id);
				return view('admin.parameter.modifytype',[  'Parameter'=>$Parameter,
															'page_action'=>route('save-parameter-type')]);
			} else {
				session()->flash('errormessage',"This is not the page you are looking for.");
				return view('admin.parameter.errorpage');
			}
		} else {
			return view('admin.parameter.modifytype',[  'Parameter'=>new Parameter,
														'page_action'=>route('save-parameter-type')]);
		}
	}

	/**
	* Function Name : removeparametertype
	* @param mixed $request
	* @return mixed
	* @author Kalpak Prajapati
	*/
	public function removeparametertype(Request $request)
	{
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnParameterTypeDelete;
		$HTTP_CODE  = ValidateTransactionAccess($this->TRANSACTION_ID);
		if ($HTTP_CODE == PERMISSION_ACCESS_CODE) {
			$UID    = $request->get("id");
			$ID     = decode($UID);
			$Parameter   = Parameter::find($ID);
			if (!empty($Parameter)) {
				return $Parameter->removeparameter($ID);
			} else {
				return response()->json(['status' => 1, 'message' => "Please select valid record."]);
			}
		} else {
			return response()->json(['status' => 1, 'message' => UNAUTHORIZED_ACCESS_MESSAGE]);
		}
	}
}
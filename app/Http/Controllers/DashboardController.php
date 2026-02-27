<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

use App\Models\AdminTransaction;
use App\Models\Documents;
use App\User;
use DB;

class DashboardController extends Controller
{
	public $start_date;
	public $end_date;
	public $allrecords;
	public $DateRange;

	public function SetVariables($Request)
	{
		$start_date = $Request->get("start_date");
		$end_date 	= $Request->get("end_date");
		$allrecords = $Request->get("allrecords");
		if (!empty($start_date) && !empty($end_date)) {
			$this->start_date 	= date("Y-m-d",strtotime($start_date));
			$this->end_date 	= date("Y-m-d",strtotime($end_date));
		} elseif (!$allrecords) {
			$this->start_date 	= date("Y")."-01-01";
			$this->end_date 	= date("Y-m-d");
		} else {
			$this->start_date 	= "";
			$this->end_date 	= "";
		}
		if (!$allrecords) {
			$this->DateRange	= date("M d, Y",strtotime($this->start_date))." - ".date("M d, Y",strtotime($this->end_date));
		} else {
			$this->DateRange	= "ALL DATES";
		}
	}

	public function dashboard(Request $Request)
	{
		$this->SetVariables($Request);
		$this->TRANSACTION_ID = (new AdminTransaction)->TrnWelcomeAdmin;
		CheckTransactionAccess($this->TRANSACTION_ID);
		$Documents 				= new Documents;
		$AssignedDocuments 		= $this->GetDocumentList($Request,array($Documents->STATUS_ASSIGNED,$Documents->STATUS_CLOSED));
		$RejectedDocuments 		= $this->GetDocumentList($Request,array($Documents->STATUS_REJECTED));
		if (IsSuperAdmin()) {
			$GetDocumentListCounter = $this->GetDocumentListCounter($Request,array($Documents->STATUS_ASSIGNED));
		} else {
			$GetDocumentListCounter = array();
		}
		return view('admin.dashboard',[	'PAGE_TITLE'=>"Dashboard",
										"START_DATE"=>$this->start_date,
										"END_DATE"=>$this->end_date,
										"DateRange"=>$this->DateRange,
										"DocumentListCounter"=>$GetDocumentListCounter,
										"AssignedDocuments"=>$AssignedDocuments,
										"RejectedDocuments"=>$RejectedDocuments]);
	}

	private function GetDocumentList($Request,$status)
	{
		$arrDocuments 	= array();
		$MyDocuments 	= Documents::select(RDADMIN_TBL_DOCUMENTS.".*",
											"AT.display_name as AssignedTo",
											"LC.display_name as LastCommentBy",
											"U1.display_name as Created",
											"U2.display_name as Updated")
							->leftjoin(RDADMIN_TBL_USER." as AT",RDADMIN_TBL_DOCUMENTS.".last_assigned_to","=","AT.adminuserid")
							->leftjoin(RDADMIN_TBL_USER." as LC",RDADMIN_TBL_DOCUMENTS.".last_comment_by","=","LC.adminuserid")
							->leftjoin(RDADMIN_TBL_USER." as U1",RDADMIN_TBL_DOCUMENTS.".created_by","=","U1.adminuserid")
							->leftjoin(RDADMIN_TBL_USER." as U2",RDADMIN_TBL_DOCUMENTS.".updated_by","=","U2.adminuserid")
							->where(RDADMIN_TBL_DOCUMENTS.'.last_assigned_to',GetLoginUserID())
							->whereIn(RDADMIN_TBL_DOCUMENTS.'.status',$status)
							->get();
		if (!empty($MyDocuments))
		{
			foreach ($MyDocuments as $MyDocument)
			{
				$MyDocument->encid 	= encode($MyDocument->id);
				$Params 			= ['row' => $MyDocument,'AdminTransaction'=> new AdminTransaction];
				$ActionList 		= view("admin.documents.action",$Params)->render();
				$arrDocuments[] 	= array("code"=>$MyDocument->code,
											"title"=>$MyDocument->title,
											"last_comment_by"=>$MyDocument->LastCommentBy,
											"action"=>$ActionList);
			}
		}
		return $arrDocuments;
	}

	private function GetDocumentListCounter($Request,$status)
	{
		$arrDocuments 	= array();
		$MyDocuments 	= User::select(RDADMIN_TBL_USER.".adminuserid",
											RDADMIN_TBL_USER.".display_name",
											DB::raw("	CASE WHEN 1=1 THEN
														(
															SELECT COUNT(0) FROM ".RDADMIN_TBL_DOCUMENTS."
															WHERE ".RDADMIN_TBL_DOCUMENTS.".last_assigned_to = ".RDADMIN_TBL_USER.".adminuserid
															AND ".RDADMIN_TBL_DOCUMENTS.".status IN (".implode(",", $status).")
														) END AS DOC_COUNT"))
							->groupby(RDADMIN_TBL_USER.".adminuserid")
							->havingRaw("DOC_COUNT > 0")
							->get();
		if (!empty($MyDocuments))
		{
			foreach ($MyDocuments as $MyDocument) {
				$MyDocument->encid 	= encode($MyDocument->adminuserid);
			}
		}
		return $MyDocuments;
	}
}
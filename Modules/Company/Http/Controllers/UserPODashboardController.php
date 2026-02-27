<?php

namespace Modules\Company\Http\Controllers;

use App\Models\PushNotification;
use App\Models\PushNotificationAction;
use App\Services\getOAuthAccessToken;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Company\Entities\VendorItem;
use Modules\Company\Entities\VendorMaster;
use Modules\Company\Entities\PoGrnMaster;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOItem;
use Modules\Company\Entities\PoItemAmend;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\QuotationMaster;
use Modules\Company\Entities\QuotationItemDetail;
use Modules\Company\Entities\CompanyParameter;
use Modules\Admin\Entities\CompanyBranch;
use Modules\Company\Entities\VendorBranches;
use Modules\Company\Entities\CompanyTransaction;
use Modules\Company\Entities\AccountingExportSheetMaster;
use Modules\Company\Entities\AccountingExportSheetDetailMaster;
use Modules\Company\Entities\CompanyProjects;
use Modules\Company\Http\Requests\UserPORequest;
use Modules\Company\Http\Requests\QuotationUserPORequest;
use Modules\Company\Http\Requests\VendorPOApproveRequest;
use Modules\Company\Http\Requests\POMaterialReceivedRequest;
use Modules\Company\Http\Requests\POCloseRequest;
use Yajra\DataTables\Facades\DataTables;
use Redirect;
use Illuminate\Support\Facades\DB;


class UserPODashboardController extends Controller
{
	
	/*
	Use 	: Po Dashboard
	Date 	: 31/1/2025
	Author 	: Nishit
	*/
	public function poDashboard(Request $request, $status=null, $location=null,$action_by_me="")
	{
		$is_approval 	= (!empty($status))?decode($status):'';
		$location 		= (!empty($location))?decode($location):'';
		$action_by_me 	= (!empty($action_by_me)) ? decode($action_by_me) : "";
		$company_id     = Auth::guard(COMPANY_GUARD_WEB)->user()->company_id;
		$CompanyBranchData	= CompanyBranch::getAll($request);	
		if(!empty($action_by_me)){
			$is_approval 	= -1;
		}
		$userBranch	= '';
		if(!empty($location)){
			$UserBranches	=	getLocationsWithName(array($location));
			$userBranch	= $UserBranches[0]['ho_name'];
		}

		$costTypeList		= CompanyParameter::getParameterList(COST_TYPE_PARAMETER,'para_id');
		$CompanyProjects	= CompanyProjects::getCompanyProjectDropdown($company_id);
		if ($request->ajax()) {
			$user_id 		= Auth::guard(COMPANY_GUARD_WEB)->user()->companyuserid;
			$user 			= Auth::guard(COMPANY_GUARD_WEB)->user();
			$user_type 		= COMPANY_USER_TYPE;
			$request->request->add(['user' => $user]);
			$data 			= $this->poListWeb($request,$user_type,$user_id);
			return $data;
		}
		return view('company::po.po-dashboard',["CostTypeList" => $costTypeList, "is_approval" => $is_approval, "location" => $location, "userBranch" => $userBranch,"action_by_me" => $action_by_me, "CompanyProjects" => $CompanyProjects,"CompanyBranchData" => $CompanyBranchData]);
	}
	
	/*
	Use 	: Po Dashboard List Web
	Date 	: 3/2/2025
	Author 	: Nishit
	*/
	public function poListWeb($request,$user_type,$user_id){
		$request->is_approval	=	1;
		$data 			= self::po_list($request,$user_type,$user_id);
		$totalRecord 	= self::po_list($request,$user_type,$user_id,1);
		$allowedLocations=	getAllowedLocations($user_id);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with(["recordsTotal" => $totalRecord,"recordsFiltered"=>$totalRecord])
			->addIndexColumn()
		
			->editColumn('po_number',function($row) use ($user_type) {
				$tooltipView = '
				<div class="card-body overflow-auto">
					<table class="table table-bordered table-responsive text-wrap" style="background-color:#fff;">
					<thead>
						<th>Item/Service</th>
						<th>HSN/SAC Code</th>
						<th>QTY</th>
						<th>RATE</th>
						<th>UOM</th>
						<th>Gross Amt.</th>
						<th>GST Amt.</th>
						<th>Net Amt.</th>
						</tr></thead>
						<tbody id="contacts_data text-wrap">';
				if(!empty($row->vendor_po_item)){
					foreach ($row->vendor_po_item as $key => $po_item) {
						$tooltipView .= '<tr class="details">
							<td class="text-wrap">'.$po_item->title.'<br><small>'.$po_item->description.'</small></td>
							<td class="text-center">'.$po_item->hsn_code.'</td>
							<td class="text-center">'.$po_item->qty.'</td>
							<td class="text-right">'.$po_item->rate.'</td>
							<td>'.$po_item->uom_name.'</td>
							<td class="text-right">'.$po_item->gross_amount.'</td>
							<td class="text-right">'.number_format($po_item->gst_amount,2).'</td>
							<td class="text-right">'.number_format($po_item->net_amount,2).'</td>
						</tr>';
					}
				}
				$tooltipView .= '</tbody></table></div>';
				$routeVendorPODetail 	= ($user_type == COMPANY_USER_TYPE) ? route('company.users.po.view-po',['id'=>encode($row->id)]) : route('vendor.po.get-by-id',['id'=>encode($row->id)]);
				$linktext = '<div class="tooltips"><a data-toggle="tooltip" class="text-primary view-details text-sm" onclick="javascript:return viewDetails(this);" data-url="'.$routeVendorPODetail.'"  data-title="'.__('company::vendor_po.po_no').'# '.$row->po_number.'"><b class="text-sm">'.$row->po_number.'</b></a><span class="tooltiptext"></span></div>';
				return $linktext;
			})
			->editColumn('cost_type',function($row) {
				$cost_type = "-";
				if (isset($row['cost_type']) && ($row['cost_type'] == CAPEX_PARAMETER)) {
					$cost_type  = "<span class='badge badge-glow bg-primary bg-darken-2' data-toggle='tooltip' title='Capex'>Cex.</span>";
				} else if($row['cost_type'] == OPEX_PARAMETER) {
					$cost_type  = "<span class='badge badge-glow bg-info bg-lighten-2' data-toggle='tooltip' title='Opex'>Oex.</span>";
				}
				return $cost_type;
			})
			
			->addColumn('action', function ($row) use ($user_type,$user_id) {
				
				$action = ['row' => $row,'user_type' => $user_type,'user_id' => $user_id];
				if($user_type == COMPANY_USER_TYPE){
					return view("company::po.po-dashboard-action", $action)->render();
				} else {
					return view("vendor::po.po-dashboard-action", $action)->render();
				}
			})
			->rawColumns(['state_country','vendor_code','name','discount_amount','po_accepted','is_approve_btn','status','po_number','next_approver','action','cost_type'])
			->make(true);
	}
	public function getPoDocument(Request $request)
	{
		$request->validate([
			'po_id' => 'required',
		]);
	
		$data = VendorPo::poDocumentData(decode($request->po_id));
		
		$url = "";
	
		if (!$data->isEmpty()) {
			$url = $data[0]->document_url[0]["url"];
		}
	
		return response()->json([
			'success' => !empty($url),
			'url' => $url,
			'message' => !empty($url) ? 'Document found.' : 'No document found.'
		]);
	}

	/*
	Use 	: Po Dashboard List Query
	Date 	: 3/2/2025
	Author 	: Nishit
	*/
	public function po_list($request,$user_type,$user_id,$count=0){
		
		$web 			= (isset($request->web) && (!empty($request->web)) ? $request->web : 0);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$start_date 	= (isset($request->start_date) && !empty($request->start_date)) ? date("Y-m-d",strtotime($request->start_date)) : "";
		$end_date 		= (isset($request->end_date) && !empty($request->end_date)) ? date("Y-m-d",strtotime($request->end_date)) : "";
		$keyword 		= (isset($request->keyword) && !empty($request->keyword)) ? $request->keyword : "";
		$cost_type 		= (isset($request->cost_type) && (!empty($request->cost_type)) ? $request->cost_type : 0);
		$branch_id 				= (isset($request->branch_id) && $request->branch_id!='') ?  $request->branch_id : "";
		$result 		= [];
		
		$allowedLocations = getAllowedLocations($user_id);
			$data = VendorPo::select(
				'vendor_po.id',
				'vendor_po.po_number',
				'vendor_po.cost_type',
				'vendor_po.net_amount',
				'VM.name',
				'MM.id as document_exit',
				'CB.ho_name as BranchName',
			)
			->join('vendor_master as VM', 'VM.id', '=', 'vendor_po.vendor_id')
			->leftJoin('vendor_po_document as VPD', 'VPD.po_id', '=', 'vendor_po.id') 
			->leftJoin('media_master as MM', 'MM.id', '=', 'VPD.document')
			->leftJoin('company_branches as CB','vendor_po.branch_id',"CB.id") 
			->whereIn('vendor_po.branch_id', $allowedLocations);

		if (!empty($keyword)) {
			$data->where(function($query) use ($keyword) {
				$query->where("VM.name", "like", "%" . trim($keyword) . "%");
					
			});
		}

		if (isset($request->po_number) && !empty($request->po_number)) {
			$data->where("vendor_po.po_number","LIKE","%".trim($request->po_number)."%");
		}
		if(!empty($cost_type)) {
			if($cost_type != ALL_PARAMETER) {
				$data->where(DB::raw("vendor_po.cost_type"), $cost_type);
			}
		}

		/**Added By Nishit To fileter records based on branch @since 04-03-2025 */
		if (!empty($branch_id)) {
			$data->where("vendor_po.branch_id",$branch_id);
		}
		/**End */

		if (!empty($start_date) && !empty($end_date)) {
			$data->whereBetween('vendor_po.created_at', [$start_date." 00:00:00", $end_date." 23:59:59"]);
		} elseif (!empty($start_date)) {
			$data->whereBetween('vendor_po.created_at', [$start_date." 00:00:00", $start_date." 23:59:59"]);
		} elseif (!empty($end_date)) {
			$data->whereBetween('vendor_po.created_at', [$end_date." 00:00:00", $end_date." 23:59:59"]);
		}

		if (isset($count) && $count == 1) {
			$result = $data->count();
		} else {
			$start = ($request->start) ? $request->start : 0;
			$length = ($request->length) ? $request->length : 10;
		
			if ($web) {
				$result = $data->skip($start)->take($length)->orderBy("vendor_po.id","DESC")->get();
			} else {
				$limit = (isset($request->export) && !empty($request->export)) ? $data->count() : $length; 
				$result = $data->paginate($limit);

			}
		}
		return $result;
	}
}
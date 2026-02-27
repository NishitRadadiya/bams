<?php
/**
 * Kalpak Prajapati Copyright (c) 2018.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Company\Entities\CompanyLog;
use App\Models\DesignationReporting;
use DB;
use Auth;
use DataTables;

class Designation extends Model {

	protected $table 	= 'designation';
	protected $guarded 	= ['id'];

	public static function getAll()
	{
		$designation = self::orderBy("name","ASC")->get();
		return $designation;
	}

	/*
	Use 	: Designation auto complete
	Date 	: 26-03-2024
	Author 	: Arun
	*/
	public static function autoCompleteDesignation($request)
	{
		$terms = (isset($request->terms) && !empty($request->terms) ? $request->terms : '');
		$designation = self::orderBy("name","ASC");
		if(!empty($terms)) {
			$designation->where("name","like","%".trim($terms)."%");
		}
		return $designation->get()->toArray();
	}

	/*
	Use 	: Designation Query
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public static function getDesignationQuery($request,$user_id=0,$user_type=COMPANY_USER_TYPE)
	{
		$query 			= self::select('designation.*','department.name as department')
							->leftjoin('department','department.id','=','designation.department_id')
							->where('designation.status',1);
		if(isset($request->name) && !empty($request->name)){
			$query->where(DB::raw("designation.name"), 'LIKE', "%{$request->name}%");
		}
		if(isset($request->department_id) && $request->department_id!=''){
			$query->where(DB::raw("department_id"), '=', $request->department_id);
		}
		return $query;
	}

	/*
	Use 	: Designation List
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public static function getDesignationList($request,$user_id=0,$user_type=0,$count=0){
		$page 			= (isset($request->record_per_page) && (!empty($request->record_per_page)) ? $request->record_per_page : PAGE_NUMBER);
		$limit 			= (isset($request->limit) && (!empty($request->limit)) ? $request->limit : LIMIT_PAGE);
		$data 			= self::getDesignationQuery($request,$user_id,$user_type)->orderBy('designation.id','desc');
		$result 		= [];
		if(isset($count) && $count == 1){
			$result = $data->count();
		} else {
			$start 		= ($request->start) ? $request->start : 0;
			$length 	= ($request->length) ? $request->length : 10;
			if($count == 0) {
				$data 	= $data->skip($start)->take($length)->get();
			}
			if(!empty($data)) {
				foreach($data as $key=>$value) {
					$reporting_to = DesignationReporting::select('d.name as reporting_designation')
						->leftjoin('designation','designation.id','=','designation_reporting.designation_id')
						->leftjoin('designation as d','d.id','=','designation_reporting.reporting_designation_id')
						->where('designation_id',$value->id)
						->get()->toArray();
					$data[$key]['reporting_to'] = $reporting_to;
				}
			}
			$result  = 	$data;
		}
		return $result;
	}

	/*
	Use 	: Designation List on Web
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public static function getDesignationListWeb($request,$user_id,$user_type){
		$data 			= self::getDesignationList($request,$user_id,$user_type);
		$totalRecord 	= self::getDesignationList($request,$user_id,$user_type,1);
		$start 			= ($request->start) ? $request->start : 0;
		return DataTables::of($data)
			->setOffset($start)
			->with([
				"recordsTotal" 		=> $totalRecord,
				"recordsFiltered" 	=> $totalRecord
			])
			->addIndexColumn()
			->editColumn('reporting_to',function($row) {
				$link = '';
				if(!empty($row->reporting_to)) {
					$tooltipView = '<div class="card-body overflow-auto">';
						foreach($row->reporting_to as $key=>$value) {
							$tooltipView 	.= "<span class='badge badge-glow bg-primary mb-1' data-toggle='tooltip' title='".$value['reporting_designation']."'>".$value['reporting_designation']."</span><br>";
						}
					$tooltipView .= '</div>';
					if(count($row->reporting_to) > 2) {
						foreach($row->reporting_to as $key=>$value) {
							$link 	.= '&nbsp;'."<span class='badge badge-glow bg-primary mb-1' data-toggle='tooltip' title='".$value['reporting_designation']."'>".$value['reporting_designation']."</span>";
							if($key>=1){break;}
						}
						$link 	.= '<br><div class="tooltips"><a title="View More" data-toggle="tooltip" class="text-primary view-details text-sm" data-url="" href="#"><b class="text-sm">View More...</b></a><span class="tooltiptext">'.$tooltipView.'</span></div>';
					} else {
						foreach($row->reporting_to as $key=>$value) {
							$link 	.= '&nbsp;'."<span class='badge badge-glow bg-primary mb-1' data-toggle='tooltip' title='".$value['reporting_designation']."'>".$value['reporting_designation']."</span>";
						}
					}
				}
				return $link;
			})
			->editColumn('status',function($row) {
				if($row['status'] == 1){
					return "<span class='badge badge-glow bg-success' data-toggle='tooltip' title='Accepted'>A</span>";
				} else {
					return "<span class='badge badge-glow bg-primary' data-toggle='tooltip' title='Pending'>P</span>";
				}
			})
			->addColumn('action', function ($row) {
				$btn = '<button type="button" value="'.$row['id'].'" class="btn btn-icon btn-xs p-0 btn-edit btn-link"><i class="fa fa-edit"></i></button>';
				return $btn;
			})
			->rawColumns(['status','action','reporting_to'])
			->make(true);
	}

	/*
	Use     : Add Designation
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public static function addDesignation($request)
	{
		DB::beginTransaction();
		try {
			$userId     						= Auth()->guard(COMPANY_GUARD_WEB)->user();

			$id                 				= (isset($request->id) && !empty($request->id)) ? $request->id : 0;
			$designation 						= (!empty($id)) ? self::findOrFail($id) : new self;
			$designation->name             	    = (isset($request->name) && !empty($request->name)) ? trim($request->name) : 0;
			$designation->name_md5             	= (isset($request->name) && !empty($request->name)) ? md5($designation->name) : 0;
			$designation->department_id         = (isset($request->department_id) && !empty($request->department_id)) ? $request->department_id : 0;
			$designation->status                = (isset($request->status)) ? $request->status : 1;
			$count = self::checkSameDesignationDepartment($designation->name,$designation->department_id,$id);
			if($count) {
				return 1;
			}
			if ($designation->save()) {
				DesignationReporting::saveDepartmentDesignationMap($request,$designation->id);
				$user_id_data 	= UserIdByUserType(COMPANY_USER_TYPE);
				$user_name_data	= UserNameByUserType(COMPANY_USER_TYPE);
				if(!empty($id)) {
					SaveCompanyActionLog((new CompanyLog)->actionDesignationUpdate, $id, "Designation Updated", "designation", $user_id_data, $user_name_data);
				} else {
					SaveCompanyActionLog((new CompanyLog)->actionDesignationCreate, $designation->id, "Designation Created", "designation", $user_id_data, $user_name_data);
				}
				DB::commit();
				return ($designation) ? $designation : null;
			}
			return null;
		} catch (\Exception $e) {
			return response()->json(['code' => INTERNAL_SERVER_ERROR, "msg" => $e->getMessage(), "data" => ""]);
		}
	}

	/*
	Use     : Unique Designation in Department
	Date 	: 18/08/23
	Author 	: Hardik
	*/
	public static function checkSameDesignationDepartment($name,$department_id,$id=0) 
	{
		$query 		= self::where('name',$name)->where('department_id',$department_id)->where('status',1);
		if(!empty($id)) {
			$query = $query->where('id','!=',$id);
		}
		$rowcount 	= $query->count();
		
		if($rowcount > 0) {
			return true;
		}
		return false;
	}
}
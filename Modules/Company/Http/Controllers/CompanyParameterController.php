<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Http\Requests\CompanyParameterRequest;
use Yajra\DataTables\Facades\DataTables;

class CompanyParameterController extends Controller
{
	/**
	 * Display a listing of the resource.
	 * @return Renderable
	 */
	public function index(Request $request)
	{
		if ($request->ajax()) {
			$data = CompanyParameter::parameterList($request);
			return  DataTables::of($data)
					->addIndexColumn('para_id')
					->addColumn('action', function ($row) {
						$btn = '<button type="button" value="'.$row['para_id'].'" class="btn btn-icon btn-xs p-0 btn-edit btn-link"><i class="fa fa-edit"></i></button>';
						$btn .= '<button type="button" value=' . $row['para_id'] . ' class="btn btn-icon btn-xs p-0 btn-delete btn-link"><i class="fa fa-trash"></i></button>';
						return $btn;
					})->addColumn('create_by_wit_date',function($row){
						return strtolower($row['create_by']).'/'.date(LIST_DATE_FORMAT,strtotime($row['created_at']));
					})->addColumn('update_by_with_date',function($row){
						return strtolower($row['update_by']).'/'.date(LIST_DATE_FORMAT,strtotime($row['updated_at']));
					})->addColumn('status',function($row){
						if ($row['status']=='A') {
							return '<span class="badge badge-glow bg-success" data-toggle="tooltip" title="Active">A</span>';
						} else {
							return '<span class="badge badge-glow bg-danger" data-toggle="tooltip" title="Inactive">I</span>';
						}
					})
					->rawColumns(['status','action'])
					->make(true);
		}
		$pera_parent_list=CompanyParameter::getParameter(0);
		return view('company::parameter.list',compact('pera_parent_list'));
	}

	/**
	 * Show the form for creating a new resource.
	 * @return Renderable
	 */
	public function create()
	{
		return view('company::create');
	}

	/**
	 * Store a newly created resource in storage.
	 * @param Request $request
	 * @return Renderable
	 */
	public function store(CompanyParameterRequest $request)
	{
		$parameter=CompanyParameter::addParameterType($request);
		if(!empty($parameter)){
			return redirect()->route('company.parameter.index')->with('message','Succesfully Add parameter.');
		}
		else{
			return redirect()->route('company.parameter.index')->withInput()->withErrors('message','Parameter Creating Error.');
		}
	}
	public function paralist(Request $request){
			$paralist=CompanyParameter::getParameterType($request);

			return $paralist;
		}

	/**
	 * Show the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function show(Request $request)
	{
		if(isset($request->id) && !empty($request->id)){
			$id=$request->id;
			$parameter=CompanyParameter::where(['para_id'=>$id])->first();
			return sendResponse($parameter,'Parameter List');
		}
		if(isset($request->perent_id) && !empty($request->perent_id)){
			$parameter=CompanyParameter::getParameter($request->perent_id,'para_sort_order');
			return sendResponse($parameter,'Parameter List By perent ID');
		}
		return sendError('Record Not Found');
	}

	public function PeraPerantList(Request $request){
		CompanyParameter::getParameter($request);
	}

	/**
	 * Show the form for editing the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function edit($id)
	{
		return CompanyParameter::getParentParameter($id);
	}

	/**
	 * Update the specified resource in storage.
	 * @param Request $request
	 * @param int $id
	 * @return Renderable
	 */
	public function update(CompanyParameterRequest $request)
	{
		$parameter=CompanyParameter::updateRecord($request);
		if(!empty($parameter)){
			return redirect()->route('company.parameter.index')->with('message','Succesfully Update parameter.');
		}
		else{
			return redirect()->route('company.parameter.index')->withInput()->withErrors('message','Succesfully Update parameter.');
		}
	}

	/**
	 * Remove the specified resource from storage.
	 * @param int $id
	 * @return Renderable
	 */
	public function destroy(Request $request)
	{
		$parameter=CompanyParameter::changeStatus($request);
		if(!empty($parameter)){
			return sendResponse([],'Succesfully Delete parameter.');
		}
		else{
			return sendError('Error.');
		}
	}
}

<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Parameter;
use Modules\Admin\Http\Requests\ParameterRequest;
use Yajra\DataTables\Facades\DataTables;

class ParameterController extends Controller
{
	/**
	 * Display a listing of the resource.
	 * @return Renderable
	 */
	public function index(Request $request)
	{
		if ($request->ajax()) {
			$data = Parameter::parameterList($request);
			return  DataTables::of($data)
                    ->addIndexColumn('para_id')
                    ->addColumn('action', function ($row) {
                        $btn = '<button type="button" value="'.$row['para_id'].'" class="btn btn-icon btn-xs btn-edit btn-link"><i class="fa fa-edit"></i></button>';
                        $btn .= '<button type="button" value=' . $row['para_id'] . ' class="btn btn-icon btn-xs btn-delete btn-link"><i class="fa fa-trash"></i></button>';
                        return $btn;
                    })->addColumn('create_by_wit_date',function($row){
                        return strtolower($row['create_by']).'/'.date('M d,Y h:i:s a',strtotime($row['created_at']));
                    })->addColumn('update_by_with_date',function($row){
                        return strtolower($row['update_by']).'/'.date('M d,Y h:i:s a',strtotime($row['created_at']));
                    })
                    ->rawColumns(['action'])
                    ->make(true);
		}
        $pera_parent_list=Parameter::getParameter(0);
		return view('admin::parameter.list',compact('pera_parent_list'));
	}

	/**
	 * Show the form for creating a new resource.
	 * @return Renderable
	 */
	public function create()
	{
		return view('admin::create');
	}

	/**
	 * Store a newly created resource in storage.
	 * @param Request $request
	 * @return Renderable
	 */
	public function store(ParameterRequest $request)
	{
        $parameter=Parameter::addParameterType($request);
        if(!empty($parameter)){
            return redirect()->route('admin.parameter.index')->with('message','Succesfully Add parameter.');
        }
        else{
            return redirect()->route('admin.parameter.index')->withInput()->withErrors('message','Succesfully Add parameter.');
        }
	}

	/**
	 * Show the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function show($id)
	{
        return Parameter::find($id);
	}

	/**
	 * Show the form for editing the specified resource.
	 * @param int $id
	 * @return Renderable
	 */
	public function getParentParaType(Request $request)
	{
        if(isset($request->id) && !empty($request->id)){
            return Parameter::getParameter($request->id);
        }
        return false;
	}

	/**
	 * Update the specified resource in storage.
	 * @param Request $request
	 * @param int $id
	 * @return Renderable
	 */
	public function update(ParameterRequest $request)
	{
        $parameter=Parameter::updateRecord($request);
        if(!empty($parameter)){
            return redirect()->route('admin.parameter.index')->with('message','Succesfully Update parameter.');
        }
        else{
            return redirect()->route('admin.parameter.index')->withInput()->withErrors('message','Succesfully Update parameter.');
        }
	}

	/**
	 * Remove the specified resource from storage.
	 * @param int $id
	 * @return Renderable
	 */
	public function destroy(Request $request)
	{
        if(isset($request->id) && !empty($request->id)){
            $parameter=Parameter::changeStatus($request->id,'D');
            if(!empty($parameter)){
                return sendResponse($parameter,'Succesfully Delete parameter.');
            }
            return sendError('Error.',$parameter);
        }

	}
}

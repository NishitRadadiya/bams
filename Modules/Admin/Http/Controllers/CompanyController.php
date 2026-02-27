<?php

namespace Modules\Admin\Http\Controllers;

use App\Models\MediaMaster;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Modules\Admin\Entities\Company;
use Modules\Admin\Entities\CompanySetting;
use Modules\Admin\Entities\CountryMaster;
use Modules\Admin\Entities\ModuleMaster;
use Modules\Admin\Http\Requests\CompanyRequest;
use Modules\Company\Entities\CompanyGroupMaster;
use Yajra\DataTables\Facades\DataTables;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */

    public function index(Request $request)
    {

        if ($request->ajax()) {
            $data = Company::getCompnayRecord($request);
            return  DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('logo', function ($row) {
                    if (!empty($row->id)) {
                        if (isset($row->company_logo)) {
                            $logo = MediaMaster::getMediaFromStorageById($row->company_logo);
                            $logo = '<img src="' . $logo[0]["url"] . '" alt="logo" data-name="' . $row['company_name'] . '" style="max-width:30px;max-height:30px" class="img mb-1 pe-auto img-thubnail company-logo"></img></br>';
                            return $logo .= '<button type="button" value=' . $row->id . ' data-name="' . $row['company_name'] . '" class="btn btn-icon btn-link waves-effect btn-sm btn-upload"><i class="fa fa-upload"></i></button>';
                        } else {
                            $logo = '<button type="button" value=' . $row->id . ' data-name="' . $row['company_name'] . '" class="btn btn-icon btn-link waves-effect btn-sm btn-upload"><i class="fa fa-upload"></i></button>';
                            return $logo;
                        }
                    }
                })
                ->addColumn('status', function ($row) {
                    if ($row->is_active == 1) {
                        return '<span class="badge badge-glow bg-success" title="Active">A</span>';
                    } else {
                        return '<span class="badge badge-glow bg-danger" title="Inactive">I</span>';
                    }
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.company-edit', $row['id']) . '" class="btn btn-icon btn-xs btn-edit btn-link"><i class="fa fa-edit"></i></a>';
                    $btn .= '<button type="button" value=' . $row['id'] . ' class="btn btn-icon btn-xs btn-delete btn-link"><i class="fa fa-trash"></i></button>';
                    $btn .= '<a type="button" title="Primary Color" data-toggle="tooltip" data-value="' . $row['id'] . '" id="btn-theme-color-change" href="javascript:void(0)"><i class="fa fa-cog"></i></a>';
                    return $btn;
                })
                ->rawColumns(['logo', 'status', 'action'])
                ->make(true);
        }
        return view('admin::company.index');
    }

    public function list(Request $request)
    {
        $data = Company::getCompnayRecord($request);
        return Datatables::of($data)->make(true);
    }

    public function CompnayUploadLogo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_logo' => 'required|mimes:png,jpg,jpeg|max:2048'
        ]);

        if ($validator->fails()) {
            return sendError('Error', $validator->errors()->first('company_logo'));
        } else {
            $company = Company::CompnayUploadLogo($request);
            if ($company) {
                return sendResponse([], 'File has been uploaded successfully');
            }
            return sendError('Error', $company);
        }
    }


    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $groups = CompanyGroupMaster::getAll();
        $countrys = CountryMaster::getAll();
        $modules    = ModuleMaster::getAllModules();
        return view('admin::company.create', compact('groups', 'countrys', 'modules'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(CompanyRequest $request)
    {
        $request = $request->all();
        $company    =   Company::StoreCompanyDetail($request);

        if ($company) {
            return response()->json(['type' => 'success', 'message' => 'Successfully Created Company.', 'InserId' => $company, 'url' => route('admin.company-index')]);
        }

        return response()->json(['type' => 'error', 'message' => $company]);
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit(Request $request, $id)
    {
        $company = Company::getCompnayRecord($request->merge(['id' => $id]));
        $company['modules_ids'] = unserialize($company->modules_ids);
        $groups = CompanyGroupMaster::getAll();
        $countrys = CountryMaster::getAll();
        $modules    = ModuleMaster::getAllModules();

        return view('admin::company.edit', compact('company', 'groups', 'countrys', 'modules'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(CompanyRequest $request)
    {
        $request    = $request->all();
        $company    =   Company::UpdateCompanyDetail($request, $request['company_id']);
        if ($company) {
            return response()->json(['type' => 'success', 'message' => 'Successfully Update Company.', 'InserId' => $company, 'url' => route('admin.company-index')]);
        }

        return response()->json(['type' => 'error', 'message' => $company]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(Request $request)
    {
        $company = Company::CompnayDestroy($request->id);
        if ($company) {
            return sendResponse($company, 'Successfully Inactivate Company');
        }
        return sendError('Error Deleting..', $company);
    }

    /*
	Use 	: Company Theme Color Save
	Date 	: 24/03/2025
	Author 	: Nishit
	*/
    public function themeColorSave(Request $request)
    {
        $request->validate([
            'company_id' => 'required|integer',
            'themeValue' => 'required|string',
        ]);

        $companySettingId = CompanySetting::themeColor($request->all());

        if ($companySettingId) {
            return response()->json([
                'type' => 'success',
                'message' => 'Successfully Primary Color Saved.',
                'InserId' => $companySettingId,
                'url' => route('admin.api.company.theme-color-save')
            ]);
        }

        return response()->json(['type' => 'error', 'message' => 'Failed to save primary color.']);
    }

    /*
	Use 	: Company Theme Color get
	Date 	: 25/03/2025
	Author 	: Nishit
	*/
    public function getPrimaryColor($id)
    {
        $companySetting = CompanySetting::where('company_id', $id)
            ->where('key', PRIMARY_COLOR) 
            ->first();
    
        if ($companySetting) {
            return response()->json(['primary_color' => $companySetting->value]);
        }
    
        return response()->json(['primary_color' => null]); 
    }
}

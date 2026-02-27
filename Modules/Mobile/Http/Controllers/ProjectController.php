<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\CompanyProjects;
use Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function autoloadProject(Request $request)
    {
        if(Auth::guard(VENDOR_GUARD_API)->check()){
            $userid         = auth(VENDOR_GUARD_API)->user()->id;
            $company_id     = auth(VENDOR_GUARD_API)->user()->company_id;
            $user_type      = VENDOR_TYPE;
        }else if(Auth::guard(COMPANY_GUARD_API)->check()){
            $userid         = Auth::guard(COMPANY_GUARD_API)->user()->companyuserid;
            $company_id     = Auth::guard(COMPANY_GUARD_API)->user()->company_id;
            $user_type      = COMPANY_USER_TYPE;
        }

        $projects = CompanyProjects::autoloadProject($request,$company_id);
        return sendResponse($projects,'Company Projects.');
    }


}

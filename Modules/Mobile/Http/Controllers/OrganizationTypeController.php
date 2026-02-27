<?php

namespace Modules\Mobile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Company\Entities\OrganizationTypeMaster;

class OrganizationTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $tyeps=OrganizationTypeMaster::getOrganizationTypeList();
        return sendResponse($tyeps,trans('message.ORGANIZATION_LIST'));
    }


}

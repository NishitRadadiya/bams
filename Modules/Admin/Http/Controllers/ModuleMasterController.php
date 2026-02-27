<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\ModuleMaster;

class ModuleMasterController extends Controller
{
    public function index()
    {
        $modules=ModuleMaster::getAllModules();

        if(!empty($modules)){
            return response()->json(['status'=>true,'data'=>$modules]);
        }
        return response()->json(['status'=>false,'message'=>'record Not Found']);

    }


}

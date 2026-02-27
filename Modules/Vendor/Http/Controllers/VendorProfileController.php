<?php

namespace Modules\Vendor\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Modules\Company\Http\Requests\VendorRequest;
use Modules\Admin\Entities\CountryMaster;
use Modules\Admin\Entities\StateMaster;
use Modules\Admin\Entities\CityMaster;
use Modules\Company\Entities\CompanyParameter;
use Modules\Company\Entities\VendorMaster;
use Illuminate\Routing\Controller;
use Auth; 

class VendorProfileController extends Controller
{
    /*
		use 	: Store Vendor With Item  Details
		Author 	: Rahul Verma
		date	: 11-03-2022
	*/
    public function index(Request $request)
    {
        $vendor_id  = Auth::check() ? Auth::guard(VENDOR_GUARD_WEB)->user()->id :  0;
        $countrys   = CountryMaster::getAll();
		$vendor     = VendorMaster::getAll($request->merge(['id' => $vendor_id]));
        $accountList= CompanyParameter::getParameterList(ACCOUNT_TYPE_PARAMETER,'para_id');
        $vendor     = $vendor->first(); // convert Array to Object
		return view('vendor::profile.index', compact('countrys','vendor', 'accountList'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('vendor::create');
    }

   /*
		use 	: Store Vendor With Item  Details
		Author 	: Rahul Verma
		date	: 11-03-2022
	*/
    public function store(VendorRequest $request)
	{
        $country_id            = (isset($request->country) && !empty($request->country) ? $request->country : '');
        $state_id              = (isset($request->country) && !empty($request->country) ? $request->country : '');
        $city_id               = (isset($request->country) && !empty($request->country) ? $request->country : '');
        $country_name          = CountryMaster::where('country_id', $country_id)->value('country_name');
        $state_name            = StateMaster::where('country_id', $state_id)->value('state_name');
        $city_name             = CityMaster::where('city_id', $city_id)->value('city');

        $request->request->add(['country_name'=> $country_name]);
        $request->request->add(['state_name' => $state_name]);
        $request->request->add(['city_name' => $city_name]);

		$vendor = VendorMaster::StoreVendorDetail($request);
		if (isset($vendor) && !empty($vendor)) {
			if (isset($request->id) && !empty($request->id)) {
				return sendResponse(['vendor' => $vendor, 'url' => route('company.vendor')], 'Vendor Updated Sucessfully  :' . $vendor->vendor_code);
			}
			return sendResponse(['vendor' => $vendor, 'url' => route('company.vendor')], 'Vendor Registered Successfully Pending for approval');
		}
		return sendError('Error', []);
	}

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('vendor::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('vendor::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}

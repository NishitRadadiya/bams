<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Modules\Admin\Entities\Company;
use App\Models\MediaMaster;

class WhiteLabelsConfigurationProvider extends ServiceProvider
{
    public function boot()
    {
        // Define global variables
        $userCompanyId = auth()->user()->company_id ?? 1;

        // Fetch the logo
        $companyDetails = Company::where('id', $userCompanyId)->with('mediaMaster')->first();
        $logo = isset($companyDetails) ? MediaMaster::getMediaFromStorageById($companyDetails->company_logo)[0]['url'] : asset('path/to/default/logo.png');

        // Fetch the primary color
        $companySetting = DB::table('company_settings')
            ->where('company_id', $userCompanyId)
            ->where('key', PRIMARY_COLOR) // Ensure PRIMARY_COLOR is defined
            ->first();

        $primaryColor = $companySetting ? $companySetting->value : '#254b64';
        // Share variables globally
        view()->share('logo', $logo);
        view()->share('primaryColor', $primaryColor);
    }
}

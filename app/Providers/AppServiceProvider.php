<?php

namespace App\Providers;

use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;
use App\Observers\VendorPoUserMatrixObserver;
use App\Observers\VendorInvoiceUserMatrixObserver;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\VendorPOInvoiceMaster;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
         // VendorPO::observe(VendorPoUserMatrixObserver::class);
        Blade::if('CompanyRole', function ($Transaction_ID) {
            $CompanyUserRight = Session::get("companyuserrights");
            if (isset($CompanyUserRight) && in_array($Transaction_ID, $CompanyUserRight)) {
                return true;
            }
            return false;
        });
    }
}

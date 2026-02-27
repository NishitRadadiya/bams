<?php

use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\CityController;
use Modules\Admin\Http\Controllers\CompanyBranchController;
use Modules\Admin\Http\Controllers\StateController;
use Modules\Company\Http\Controllers\CompanyUserLoginController;
use Modules\Company\Http\Controllers\OrganizationTypeController;
use Modules\Company\Http\Controllers\VendorController;
use Modules\Company\Http\Controllers\VendorItemController;
use Modules\Company\Http\Controllers\UserPOController;

/*
|--------------------------------------------------------------------------
| API Routes COMPANY API ROUTES
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:'.COMPANY_GUARD_API)->get('/users', function (Request $request) {
//     return $request->user();

// });
Route::prefix(COMPANY_PANEL_URL_PREFIX)->group(function () {
	Route::get('get-approve-po', [UserPOController::class, 'getApprovePo'])->name('company.vendor.po.get-approve-po');

	/* Login Company User Using JWT */
	Route::middleware('auth:' . COMPANY_GUARD_API,'SecretHashKey')->group(function () {
		
		Route::prefix('vendor')->group(function () {
			Route::post('store', [VendorController::class, 'store'])->name('api.vendor.store');
			Route::post('list', [VendorController::class, 'list'])->name('api.vendor.list');
			Route::post('delete', [VendorController::class, 'destroy'])->name('api.vendor-destroy');
			Route::post('get-by-id', [VendorController::class, 'getByIdVendor'])->name('api.get-by-id');
			Route::prefix('branch')->group(function () {
				Route::post('list',[VendorBranchController::class,'list'])->name('api.company.branch.list');
			});
		});

		Route::prefix('item')->group(function () {
			Route::post('list', [VendorItemController::class, 'list'])->name('api.company.item.list');
			Route::post('store', [VendorItemController::class, 'store'])->name('api.company.item.store');
		});

		Route::get('country/state/{country_id}', [StateController::class, 'stateBycountry'])->name('company.country-by-state');
		Route::get('state/city/{state_id}', [CityController::class, 'cityBystate'])->name('company.state-by-city');

		Route::get('organization/list', [OrganizationTypeController::class, 'index'])->name('api.organization.list');
	});
});


<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\AdminLoginController;
use Modules\Admin\Http\Controllers\AdminUserLoginController;
use Modules\Admin\Http\Controllers\CityController;
use Modules\Admin\Http\Controllers\CompanyBranchController;
use Modules\Admin\Http\Controllers\CompanyController;
use Modules\Admin\Http\Controllers\ModuleMasterController;
use Modules\Admin\Http\Controllers\StateController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:admin')->get('/admin', function (Request $request) {
//     return $request->user();
// });


Route::prefix(ADMIN_PANEL_URL_PREFIX)->group(function () {
	Route::post('modules/list', [ModuleMasterController::class, 'index'])->name('company.module-list');

	Route::prefix('company')->group(function () {

		Route::get('', [CompanyController::class, 'index'])->name('admin.company');
		Route::post('store', [CompanyController::class, 'store'])->name('admin.api.company-store');
		Route::post('update', [CompanyController::class, 'update'])->name('admin.api.company-update');
		Route::post('delete', [CompanyController::class, 'destroy'])->name('admin.api.company-destroy');
        // Route::post('uploadlogo', [CompanyController::class, 'CompnayUploadLogo'])->name('admin.company.uploadlogo');
        Route::post('list',[CompanyController::class,'list'])->name('admin.company.list');
		//added by Nishit
		Route::post('theme-color-save',[CompanyController::class,'themeColorSave'])->name('admin.api.company.theme-color-save');
		
		Route::get('/primary-color/{id}', [CompanyController::class, 'getPrimaryColor'])->name('admin.api.company.get-primary-color');


		Route::prefix('user')->group(function () {
			Route::post('store', [AdminLoginController::class, 'store'])->name('admin.user-store');
			Route::put('update/{id}', [AdminLoginController::class, 'update'])->name('admin.user-update');
			Route::delete('delete/{id}', [AdminLoginController::class, 'destroy'])->name('admin.user-destroy');

		});

	});

	//
	Route::post('cityByname', [CityController::class, 'cityByname'])->name('admin.city.byname');
	Route::post('stateByname', [StateController::class, 'stateByname'])->name('admin.state.byname');

});

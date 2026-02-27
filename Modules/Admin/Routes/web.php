<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\AdminLoginController;
use Modules\Admin\Http\Controllers\CityController;
use Modules\Admin\Http\Controllers\CompanyController;
use Modules\Admin\Http\Controllers\HomeController;
use Modules\Admin\Http\Controllers\ParameterController;
use Modules\Admin\Http\Controllers\StateController;
use Modules\Admin\Http\Controllers\UserRightsController;
use Modules\Admin\Entities\CompanyUser;
use Modules\Company\Entities\UserPriceMatrix;
/*
|--------------------------------------------------------------------------
| Web Routes ADMIN WEB ROUTES
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('test',function(){
	
	// CompanyUser::generateChildData(602);

// CompanyUser::getUserData(694);
UserPriceMatrix::GetLevelWiseMatrixList(872,800000);



});


Route::prefix(ADMIN_PANEL_URL_PREFIX)->group(function () {

	Route::any('password/reset', [AdminLoginController::class, 'passwordsReset'])->name('password.request');
	Route::any('password/update', [AdminLoginController::class, 'passwordsUpdate'])->name('admin.forgot-username');
	Route::middleware(['guest:' . ADMIN_GUARD_WEB, 'PreventBackHistory'])->group(function () {
		Route::get('', [AdminLoginController::class, 'index'])->name('admin');
		Route::post('', [AdminLoginController::class, 'attempt'])->name('admin.login');
	});

	Route::middleware(['auth:' . ADMIN_GUARD_WEB, 'PreventBackHistory'])->group(function () {
		Route::post('logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
		Route::get('dashboard', [HomeController::class, 'index'])->name('admin.dashboard');

		/* Compnay Branch User Create Default By Admin */
		Route::prefix('company')->group(function () {
			Route::get('', [CompanyController::class, 'index'])->name('admin.company-index')->middleware('AdminRole:1001');
			Route::post('list', [CompanyController::class, 'index'])->name('admin.company-list')->middleware('AdminRole:1001');
			Route::get('create', [CompanyController::class, 'create'])->name('admin.company-create')->middleware('AdminRole:1002');
			Route::post('store', [CompanyController::class, 'store'])->name('admin.company-store')->middleware('AdminRole:1002');
			Route::get('edit/{id}', [CompanyController::class, 'edit'])->name('admin.company-edit')->middleware('AdminRole:1003');
			Route::post('update', [CompanyController::class, 'update'])->name('admin.company-update')->middleware('AdminRole:1003');
			Route::post('delete', [CompanyController::class, 'destroy'])->name('admin.company-destroy')->middleware('AdminRole:1004');

			Route::post('uploadlogo', [CompanyController::class, 'CompnayUploadLogo'])->name('admin.company.uploadlogo');
		});

		/* Role And Permission Route */
		Route::get('users', [UserRightsController::class, 'showRights'])->name('admin.user-rights')->middleware('AdminRole:3001');
		Route::post('users/rights', [UserRightsController::class, 'changeGroupRights'])->name('admin.user.changeGroupRights')->middleware('AdminRole:3001');

		/*Admin parameter settings*/
        Route::prefix('parameter')->group(function(){
            Route::get('', [ParameterController::class, 'index'])->name('admin.parameter.index')->middleware('AdminRole:4001');
            Route::post('list', [ParameterController::class, 'index'])->name('admin.parameter.list')->middleware('AdminRole:4001');
            Route::post('store', [ParameterController::class, 'store'])->name('admin.parameter.store')->middleware('AdminRole:4002');
            Route::get('show/{id}', [ParameterController::class, 'show'])->name('admin.parameter-show');
            Route::post('update', [ParameterController::class, 'update'])->name('admin.parameter.update')->middleware('AdminRole:4003');
            Route::post('delete', [ParameterController::class, 'destroy'])->name('admin.parameter.destroy')->middleware('AdminRole:4004');
            Route::post('getParentParaType', [ParameterController::class, 'getParentParaType'])->name('admin.parameter.getParentParaType');
        });

		Route::get('user/permissions/{group_id}', [UserRightsController::class, 'permission'])->name('admin.user-permissions')->middleware('AdminRole:3001');
	});

	/* AJAX Request*/
	Route::get('country/state/{country_id}', [StateController::class, 'stateBycountry'])->name('admin.country-by-state');
	Route::get('state/city/{state_id}', [CityController::class, 'cityBystate'])->name('admin.state-by-city');
});

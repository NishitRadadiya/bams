<?php

use Illuminate\Support\Facades\Route;
use Modules\Vendor\Http\Controllers\VendorBranchController;
use Modules\Vendor\Http\Controllers\VendorBankController;
use Modules\Vendor\Http\Controllers\VendorLoginController;
use Modules\Vendor\Http\Controllers\VendorController;
use Modules\Vendor\Http\Controllers\VendorPOController;
use Modules\Vendor\Http\Controllers\VendorInvoiceController;
use Modules\Vendor\Http\Controllers\VendorItemController;
use Modules\Vendor\Http\Controllers\RequisitionController;
use Modules\Vendor\Http\Controllers\QuotationController;
use Modules\Vendor\Http\Controllers\PushNotificationController;
use Modules\Vendor\Http\Controllers\POQueryGenerateController;
use Modules\Vendor\Http\Controllers\InvoiceQueryGenerateController;
use Modules\Vendor\Http\Controllers\ReportController;
use Modules\Admin\Http\Controllers\CityController;
use Modules\Admin\Http\Controllers\StateController;
use Modules\Admin\Http\Controllers\CompanyBranchController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::prefix(VENDOR_PANEL_URL_PREFIX)->group(function() {
	Route::middleware(['guest:' . VENDOR_GUARD_WEB, 'PreventBackHistory'])->group(function () {
		Route::get('', [VendorLoginController::class, 'login'])->name('vendor');
		Route::post('', [VendorLoginController::class, 'attempt'])->name('vendor.login');
		Route::any('forgot-password', [VendorLoginController::class, 'forgotPassword'])->name('vendor.forgot-password.request');
		Route::any('forgot-username', [VendorLoginController::class, 'forgotUsername'])->name('vendor.forgot-username');
		Route::get('/login-via-opt',function(){
			return view('vendor::auth.otpLogin');
		})->name("vendor.opt.login.view");
		Route::get('/verify-otp',function(){
			return view('vendor::auth.VerifyOTP');
		})->name("vendor.verify.opt.view");
		Route::post('send-otp', [VendorLoginController::class, 'sendOtp'])->name('vendor.web.send.otp');
		Route::post('verify-otp', [VendorLoginController::class, 'verifyOtp'])->name('vendor.web.verify.otp');
		// Route::get('reset-password', [VendorLoginController::class, 'passwordReset'])->name('vendor.password.request');
	});
	Route::middleware(['auth:' . VENDOR_GUARD_WEB,'PreventBackHistory'])->group(function () {
		Route::get('dashboard', [VendorController::class, 'dashboard'])->name('vendor.dashboard');

		Route::prefix('po')->group(function () {
			Route::get('',[VendorPOController::class,'index'])->name('vendor.po.index');
			Route::any('list/{is_acknowledge?}', [VendorPOController::class, 'index'])->name('vendor.po.list');
			Route::any('show/{id?}', [VendorPOController::class, 'show'])->name('vendor.po.get-by-id');
			Route::post('acceptance', [VendorPOController::class, 'poAcceptance'])->name('vendor.po.acceptance');
			Route::any('grn-list', [VendorPOController::class, 'GrnDatalist'])->name('vendor.po.grn.list');
			Route::get('query-generate-view/{id?}', [POQueryGenerateController::class, 'POQueryGenerateview'])->name('vendor.po.query-generate-view');
			Route::post('query-generate', [POQueryGenerateController::class, 'generatePOQuery'])->name('vendor.po.query-generate');
			Route::post('get-query-generate-list', [POQueryGenerateController::class, 'generateQueryList'])->name('vendor.po.get-query-generate-list');
			Route::get('material-receive-view/{po_id?}/{grn_id?}', [VendorPOController::class, 'POgrnItemShow'])->name('vendor.po.grn-item');
		});

		Route::any('notification', [PushNotificationController::class, 'PushNotificationList'])->name('vendor.users.notification');
		Route::any('list', [PushNotificationController::class, 'NotificationListView'])->name('vendor.users.list-notification');
		Route::any('all-notification', [PushNotificationController::class, 'AllNotification'])->name('vendor.users.all-notification');
		Route::get('countries/{id}', [VendorController::class, 'countryList'])->name('vendor.country-by-regional');

		Route::prefix('invoice')->group(function () {
			// Route::get('create', [VendorInvoiceController::class, 'index'])->name('vendor.invoice');
			// Route::post('save', [VendorInvoiceController::class, 'invoiceSave'])->name('vendor.po.invoice.save');
			Route::any('create/{invoice_id?}', [VendorInvoiceController::class, 'invoiceCreate'])->name('vendor.po.invoice-create');
			Route::post('store', [VendorInvoiceController::class, 'storeInvoice'])->name('vendor.invoice.store');
			Route::any('invoiceCreate/{invoice_id?}/{grn_id?}', [VendorInvoiceController::class, 'grnInvoiceCreate'])->name('vendor.po.grn-invoice-create');
			Route::get('edit/{invoice_id?}', [VendorInvoiceController::class, 'invoiceEdit'])->name('vendor.po.invoice-edit');
			Route::post('save', [VendorInvoiceController::class, 'invoiceSave'])->name('vendor.po.invoice.save');
			Route::get('list/{status?}', [VendorInvoiceController::class, 'invoiceList'])->name('vendor.po.invoice-list');
			Route::post('get-invoice-list', [VendorInvoiceController::class, 'getInvoiceList'])->name('vendor.po.get-invoice-list');
			Route::get('detail/{id}', [VendorInvoiceController::class, 'InvoiceDetailByID'])->name('vendor.po.invoice.detail');
			Route::get('pdf', [VendorInvoiceController::class, 'InvoicePDF'])->name('vendor.po.invoice.pdf');
			Route::post('grn-item-list', [VendorInvoiceController::class, 'grnItemList'])->name('vendor.po.grn-item-list');
			Route::get('query-generate-view/{id?}', [InvoiceQueryGenerateController::class, 'InvoiceQueryGenerateview'])->name('vendor.invoice.query-generate-view');
			Route::post('query-generate', [InvoiceQueryGenerateController::class, 'generateInvoiceQuery'])->name('vendor.invoice.query-generate');
			Route::post('get-query-generate-list', [InvoiceQueryGenerateController::class, 'generateQueryList'])->name('vendor.invoice.get-query-generate-list');
			Route::get('generate', [VendorInvoiceController::class, 'createDirectInvoice'])->name('vendor.invoice.generate');
			Route::post('store', [VendorInvoiceController::class, 'storeInvoice'])->name('vendor.invoice.store');
			Route::post('get-company-user-data', [VendorController::class, 'autoCompleteCompanyUser'])->name('vendor.autoCompleteCompanyUser');
			Route::post('get-company-branch-data', [CompanyBranchController::class, 'autoComplateCompanyBranch'])->name('vendor.autoComplateCompanyBranch');
			Route::post('get-vendor-data', [VendorController::class, 'autoComplateVendor'])->name('vendor.autoComplateVendor');
			Route::post('check-invoice-no', [VendorInvoiceController::class, 'checkInvoiceNo'])->name('vendor.inovice.check-invoice-no');
		});
		
		Route::prefix('branch')->group(function(){
			Route::get('',[VendorBranchController::class,'index'])->name('vendor.branch.index');
			Route::post('list',[VendorBranchController::class,'index'])->name('vendor.branch.list');
			Route::get('create',[VendorBranchController::class,'create'])->name('vendor.branch.create');
			Route::post('store',[VendorBranchController::class,'store'])->name('vendor.branch.store');
			Route::get('edit/{id}',[VendorBranchController::class,'edit'])->name('vendor.branch.edit');
			Route::post('update',[VendorBranchController::class,'update'])->name('vendor.branch.update');
			Route::post('destroy',[VendorBranchController::class,'destroy'])->name('vendor.branch.destroy');
			Route::post('check_name',[VendorBranchController::class,'checkBranchName'])->name('vendor.branch.check_name');
			Route::post('bank',[VendorBranchController::class,'bankDetail'])->name('vendor.branch.detail');
			Route::post('get-company-branch-data', [VendorBranchController::class, 'autoComplateCompanyBranch'])->name('vendor.autoComplateCompanyBranch');
			Route::post('get-vendor-branch-data', [VendorController::class, 'autoComplateVendorBranch'])->name('vendor.branch.get-data');
			Route::any('view-vendor-branch/{id?}',[VendorBranchController::class,'viewsVendorBranch'])->name('vendor.branch.view-vendor-branch');
		});

		Route::prefix('item')->group(function(){
			Route::get('',[VendorItemController::class,'index'])->name('vendor.item.index');
			Route::post('list',[VendorItemController::class,'index'])->name('vendor.item.list');
			Route::post('store',[VendorItemController::class,'store'])->name('vendor.item.store');
			Route::post('change/status', [VendorItemController::class, 'destroy'])->name('vendor.change.status');
			Route::post('autoComplateItemHSN',[VendorItemController::class,'autoComplateItemHSN'])->name('vendor.autoComplateItemHSN');
			Route::post('get-item-data', [VendorItemController::class, 'autoComplateVendorItem'])->name('vendor.autoComplateVendorItem');
			Route::post('hsncode',[VendorItemController::class,'get_hsncode'])->name('vendor.hsncode');
		});

		Route::prefix('requisition')->group(function(){
			Route::get('list',[RequisitionController::class,'index'])->name('vendor.requisition');
			Route::post('get-requisition-data',[RequisitionController::class,'getRequisitionData'])->name('vendor.get-requisition-data');
			Route::get('show/{requisition_id?}', [RequisitionController::class, 'requisitionListShow'])->name('vendor.requsition.show');
		});

		Route::prefix('quotation')->group(function(){
			Route::get('create/{requisition_id?}/{quotation_id?}', [QuotationController::class, 'quotationCreateView'])->name('vendor.users.quotation.create');
			Route::post('save', [QuotationController::class, 'saveQuotation'])->name('vendor.quotation.save');
			Route::get('list', [QuotationController::class, 'quotationListView'])->name('vendor.users.quotation.index');
			Route::get('edit/{quotation_id?}', [QuotationController::class, 'quotationEditView'])->name('vendor.users.quotation.edit');
			Route::post('get-quotation-data', [QuotationController::class, 'getQuotationData'])->name('vendor.users.quotation.get-quotation-data');
			Route::any('view-quotation/{id}', [QuotationController::class, 'viewsQuotation'])->name('vendor.quotation.view-quotation');
		});

		Route::prefix('report')->group(function () {
			Route::get('ledger-list', [ReportController::class, 'ledgerList'])->name('vendor.ledger-list');
			Route::post('get-ledger-list', [ReportController::class, 'getLedgerList'])->name('vendor.get-ledger-list');
			Route::post('ledger-report-export', [ReportController::class, 'ledgerReportExport'])->name('vendor.ledger-report-export');
		});

		Route::prefix('services')->group(function(){
			Route::post('services', [VendorController::class, 'autoComplateVendorService'])->name('vendor.services.list');
		});

		Route::prefix('bank')->group(function () {
			Route::get('list',[VendorBankController::class,'index'])->name('vendor.bank.index');
			Route::post('getDetail', [VendorBankController::class, 'index'])->name('vendor.bank.list');
			Route::get('create',[VendorBankController::class,'create'])->name('vendor.bank.create');
			Route::post('store',[VendorBankController::class,'store'])->name('vendor.bank.store');
			Route::get('edit/{id}',[VendorBankController::class,'edit'])->name('vendor.bank.edit');
			Route::post('bank-status',[VendorBankController::class,'bankStatus'])->name('vendor.bank.status');
			Route::post('get-by-id', [VendorBankController::class, 'getByIdVendor'])->name('vendor.getById');
		});

		Route::post('logout',[VendorLoginController::class,'logout'])->name('vendor.logout');
		Route::any('view-profile', [VendorLoginController::class, 'myProfileView'])->name('vendor.myprofile.view-profile');
		Route::any('store', [VendorLoginController::class, 'store'])->name('vendor.store');
		Route::any('myprofilesave', [VendorLoginController::class, 'myProfileSave'])->name('vendor.myprofile.my-profile-save');
		Route::any('change-password', [VendorLoginController::class, 'ChangePassword'])->name('vendor.myprofile.change-password');
		Route::any('change-password-save', [VendorLoginController::class, 'ChangePasswordSave'])->name('vendor.myprofile.change-password-save');
	});
});
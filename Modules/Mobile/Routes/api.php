<?php

use Illuminate\Http\Request;
use Modules\Mobile\Http\Controllers\VendorPOController;
use Modules\Mobile\Http\Controllers\VendorLoginController;
use Modules\Mobile\Http\Controllers\UserPOController;
use Modules\Mobile\Http\Controllers\VendorBranchController;
use Modules\Mobile\Http\Controllers\VendorItemController;
use Modules\Mobile\Http\Controllers\CompanyUserController;
use Modules\Mobile\Http\Controllers\CompanyUserRightsController;
use Modules\Mobile\Http\Controllers\CommonController;
use Modules\Mobile\Http\Controllers\UserInvoiceController;
use Modules\Mobile\Http\Controllers\VendorInvoiceController;
use Modules\Mobile\Http\Controllers\VendorController;
use Modules\Mobile\Http\Controllers\CompanyBranchController;
use Modules\Mobile\Http\Controllers\CompanyUserLoginController;
use Modules\Mobile\Http\Controllers\OrganizationTypeController;
use Modules\Mobile\Http\Controllers\RequisitionController;
use Modules\Mobile\Http\Controllers\QuotationController;
use Modules\Mobile\Http\Controllers\PushNotificationController;
use Modules\Mobile\Http\Controllers\POQueryGenerateController;
use Modules\Mobile\Http\Controllers\TransporterPOController;
use Modules\Mobile\Http\Controllers\NetSuitController;
use Modules\Mobile\Http\Controllers\ReportController;
use Modules\Mobile\Http\Controllers\ProjectController;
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

// Route::middleware('auth:api')->get('/mobile', function (Request $request) {
//     return $request->user();
// });

Route::prefix(VENDOR_PANEL_URL_PREFIX)->group(function () {

	/* Login Company User Using JWT */
	Route::post('login', [VendorLoginController::class, 'attempt'])->name('api.vendor.login')->middleware(['SecretHashKey']);
	Route::post('send-otp', [VendorLoginController::class, 'sendOtp'])->name('api.vendor.send-otp')->middleware(['SecretHashKey']);
	Route::post('verify-otp', [VendorLoginController::class, 'verifyOtp'])->name('api.vendor.verify-otp')->middleware(['SecretHashKey']);
	Route::post('profile', [VendorLoginController::class, 'profile'])->name('api.vendor.profile')->middleware(['SecretHashKey']);
	Route::post('get-version', [CompanyUserLoginController::class, 'getVersion'])->name('api.vendor.version')->middleware(['SecretHashKey']);

	Route::post('logout', [VendorLoginController::class, 'logout'])->name('api.vendor.logout');
	Route::post('refresh', [VendorLoginController::class, 'refresh'])->name('api.vendor.refresh');
	Route::post('forgot-password', [VendorLoginController::class, 'forgotPassword'])->name('api.vendor.forgot-password')->middleware(['SecretHashKey']);
	Route::get('organization/list', [OrganizationTypeController::class, 'index'])->name('api.company.organization.list');
	Route::post('user/list', [VendorController::class, 'autoCompleteCompanyUser'])->name('api.user.list');
	Route::post('transporterLogin', [VendorLoginController::class, 'transporterLoginLR']);		
	Route::prefix('common')->group(function () {
		Route::post('parameter', [CommonController::class, 'parameterList'])->name('api.company.parameter');
		Route::get('status', [CommonController::class, 'statusList'])->name('api.vendor.status');
		Route::post('country', [CommonController::class, 'countryList'])->name('api.vendor.country');
		Route::post('state', [CommonController::class, 'stateList'])->name('api.vendor.state');
		Route::post('uom', [CommonController::class, 'uomList'])->name('api.vendor.uom');
		Route::post('business-segment', [CommonController::class, 'businessSegmentList'])->name('api.vendor.business_segment');
	});
	Route::post('check-refno', [VendorController::class, 'checkRefNo'])->name('api.vendor.check-refno');
	Route::post('register', [VendorController::class, 'saveRegister'])->name('api.vendor.register');
	Route::post('gst-data', [VendorController::class, 'saveVendorGstData'])->name('api.vendor.gst-data');
	Route::post('pan-cin-data', [VendorController::class, 'saveVendorPANCINData'])->name('api.vendor.pan-cin-data');
	Route::post('bank-data', [VendorController::class, 'saveVendorBankData'])->name('api.vendor.bank-data');
	Route::post('msme-data', [VendorController::class, 'saveVendorMSMEData'])->name('api.vendor.msme-data');
	Route::post('contact-data', [VendorController::class, 'saveVendorContactPerson'])->name('api.vendor.contact-data');
	Route::post('save-disclosure-data', [VendorController::class, 'StoreVendorDisclosureData'])->name('api.vendor.disclosure.data');
	Route::group(['middleware' =>  ['auth:' . VENDOR_GUARD_API,'SecretHashKey'] ], function(){
	//Route::middleware('auth:' . VENDOR_GUARD_API)->group(function () {

		Route::post('profile-edit', [VendorController::class, 'store'])->name('api.vendor.profile-edit');
		Route::post('get-by-id', [VendorController::class, 'getByIdVendor'])->name('api.company.vendor.get-by-id');
		Route::post('change-password', [VendorLoginController::class, 'changePassword'])->name('api.vendor.change-password');
	
		Route::post('notification/list', [PushNotificationController::class, 'PushNotificationList'])->name('api.company.notification-list');

		Route::prefix('profile')->group(function () {
			Route::post('save-disclosure-data', [VendorController::class, 'StoreVendorDisclosureData'])->name('api.vendor.profile.disclosure.data');
			Route::post('register', [VendorController::class, 'saveRegister'])->name('api.vendor.profile.register');
			Route::post('gst-data', [VendorController::class, 'saveVendorGstData'])->name('api.vendor.profile.gst-data');
			Route::post('pan-cin-data', [VendorController::class, 'saveVendorPANCINData'])->name('api.vendor.profile.pan-cin-data');
			Route::post('bank-data', [VendorController::class, 'saveVendorBankData'])->name('api.vendor.profile.bank-data');
			Route::post('msme-data', [VendorController::class, 'saveVendorMSMEData'])->name('api.vendor.profile.msme-data');
			Route::post('contact-data', [VendorController::class, 'saveVendorContactPerson'])->name('api.vendor.profile.contact-data');
			
		});

		Route::prefix('company')->group(function () {
			Route::prefix('branch')->group(function () {
				Route::post('list',[VendorBranchController::class,'branchList'])->name('api.vendor.company.branch.list');
			});
		});

		Route::prefix('branch')->group(function () {
			Route::post('list',[VendorBranchController::class,'branchList'])->name('api.vendor.branch.list');
			Route::post('branch-list-data',[VendorBranchController::class,'vendorBranchListData'])->name('api.vendor.branch.list-data');
			Route::post('save',[VendorBranchController::class,'storeVendorBranch'])->name('api.vendor.branch.save');
			Route::post('get-by-id',[VendorBranchController::class,'getBranchById'])->name('api.vendor.branch.get-by-id');
			Route::post('all-list',[VendorBranchController::class,'vendorAllBranchList'])->name('api.vendor.branch.all-list');
			Route::post('change-status',[VendorBranchController::class,'changeStatus'])->name('api.vendor.branch.change-status');
			Route::post('get-company-branch-list', [CompanyBranchController::class, 'autoComplateCompanyBranch'])->name('api.vendor.autoComplateBranchs');
			Route::post('banks',[VendorBranchController::class,'vendorBankList'])->name('api.vendor.branch.banks');
			Route::post('bank-status',[VendorBranchController::class,'bankStatus']);
		});

		Route::prefix('po')->group(function () {
			Route::post('create', [VendorPOController::class, 'POCreate'])->name('api.vendor.po.create');
			Route::post('list', [VendorPOController::class, 'poList'])->name('api.vendor.po.list');
			Route::post('get-by-id', [VendorPOController::class, 'getByIdPO'])->name('api.vendor.po.get-by-id');
			Route::post('acceptance', [VendorPOController::class, 'poAcceptance'])->name('api.vendor.po.acceptance');
			Route::post('query-generate', [POQueryGenerateController::class, 'generatePOQuery'])->name('api.vendor.po.query-generate');
			Route::post('query-generate-list', [POQueryGenerateController::class, 'generateQueryList'])->name('api.vendor.po.query-generate-list');
			Route::post('grnlist', [VendorPOController::class, 'grnList'])->name('api.vendor.po.grnList');
			Route::post('epr/create', [TransporterPOController::class, 'POCreate'])->name('api.transporterPo.create');
		});

		Route::prefix('invoice')->group(function () {
			Route::post('direct-invoice', [VendorInvoiceController::class, 'storeInvoice'])->name('api.vendor.inovice.direct.generate');
			Route::post('generate', [UserInvoiceController::class, 'InvoiceCreate'])->name('api.vendor.inovice.generate');
			Route::post('list', [VendorInvoiceController::class, 'InvoiceList'])->name('api.vendor.inovice.list');
			Route::post('get-by-id', [VendorInvoiceController::class, 'InvoiceGetById'])->name('api.vendor.inovice.list');
			Route::post('grn-list', [VendorInvoiceController::class, 'remainingGRNrnList'])->name('api.vendor.inovice.grn-list');
			Route::post('grn-item-list', [VendorInvoiceController::class, 'grnItemList'])->name('api.vendor.inovice.grn-item-list');
			Route::post('check-invoice-no', [VendorInvoiceController::class, 'checkInvoiceNo'])->name('api.vendor.inovice.check-invoice-no');
		});

		Route::prefix('item')->group(function () {
			Route::post('list', [VendorItemController::class, 'list'])->name('api.vendor.item.list');
			Route::post('store', [VendorItemController::class, 'store'])->name('api.vendor.item.store');
			Route::post('hsnCodeList', [VendorItemController::class, 'hsnCodeList'])->name('api.vendor.item.hsnCodeList');
		});

		Route::prefix('requsition')->group(function () {
			Route::post('list',[RequisitionController::class,'requisitionList'])->name('api.vendor.requsition.list');
		});

		Route::prefix('quotation')->group(function () {
			Route::post('list',[QuotationController::class,'quotationList'])->name('api.vendor.quotation.list');
			Route::post('save',[QuotationController::class,'saveQuotation'])->name('api.vendor.quotation.save');
			Route::post('quotation-expiry-days',[QuotationController::class,'quotationExpiryDays'])->name('api.quotation.expiry.days');
		});
		
	});
	Route::post('services', [VendorController::class, 'autoComplateVendorService'])->name('api.vendor.services');
	
});

Route::prefix(COMPANY_PANEL_URL_PREFIX)->group(function () {
	
	Route::post('/net-suit/add-vendor-balance', [NetSuitController::class, 'AddVendorBalanceData'])->name('api.company.AddVendorBalanceData');
	Route::post('net-suit/login', [CompanyUserLoginController::class, 'login'])->name('api.company.login');
	Route::post('login', [CompanyUserLoginController::class, 'login'])->name('api.company.login')->middleware(['SecretHashKey']);
	Route::post('profile', [CompanyUserLoginController::class, 'profile'])->name('api.company.profile')->middleware(['SecretHashKey']);
	Route::post('logout', [CompanyUserLoginController::class, 'logout'])->name('api.company.logout');
	Route::post('refresh', [CompanyUserLoginController::class, 'refresh'])->name('api.company.refresh');
	Route::post('get-version', [CompanyUserLoginController::class, 'getVersion'])->name('api.company.version')->middleware(['SecretHashKey']);

	Route::post('auto-login', [CompanyUserLoginController::class, 'AutoLogin'])->name('api.company.auto-login');

	Route::post('otplogin', [CompanyUserLoginController::class, 'otpLogin'])->name('api.company.otplogin');
	Route::post('verify', [CompanyUserLoginController::class, 'otpVerify'])->name('api.company.otp.verify');
	
	Route::post('forgot-password', [CompanyUserLoginController::class, 'forgotPassword'])->name('api.company.forgot-password')->middleware(['SecretHashKey']);

	Route::get('organization/list', [OrganizationTypeController::class, 'index'])->name('api.company.organization.list');

	Route::prefix('common')->group(function () {
		Route::post('parameter', [CommonController::class, 'parameterList'])->name('api.company.parameter');
		Route::get('status', [CommonController::class, 'statusList'])->name('api.company.status');
		Route::post('country', [CommonController::class, 'countryList'])->name('api.company.country');
		Route::post('city', [CommonController::class, 'cityList'])->name('api.company.city');
		Route::post('state', [CommonController::class, 'stateList'])->name('api.company.state');
		Route::post('uom', [CommonController::class, 'uomList'])->name('api.company.uom');
		Route::post('ons-categories', [CommonController::class, 'onsCategoryList'])->name('api.company.ons_category');
		Route::post('expense-types', [CommonController::class, 'expenseTypeList'])->name('api.company.expense_type');
		Route::post('vendor-reject-reasons', [CommonController::class, 'vendorRejectReasonList'])->name('api.company.vendor-reject-reasons');
	});

	Route::get('invoice-pdf/{invoice_id?}', [UserInvoiceController::class, 'InvoicePDF'])->name('api.company.invoice-pdf');
	Route::get('po-pdf/{po_id?}', [UserPOController::class, 'POPDF'])->name('api.company.po-pdf');
	Route::get('quotation-pdf/{quotation_id?}', [QuotationController::class, 'QuotationPDF'])->name('api.company.quotation-pdf');
	Route::post('vendor/bams-vendor-ledger-report', [VendorController::class, 'BAMSVendorLedgerReport']);
	Route::post('vendor/lr-vendor-ledger-report', [VendorController::class, 'LRVendorLedgerReport']);
	Route::group(['middleware' =>  ['auth:' . COMPANY_GUARD_API,'SecretHashKey'] ], function(){
		Route::post('change-password', [CompanyUserLoginController::class, 'changePassword'])->name('api.company.change-assword')->middleware(['SecretHashKey']);
		Route::post('change-profile', [CompanyUserLoginController::class, 'changeProfile'])->name('api.vendor.change-profile');

		Route::post('notification/list', [PushNotificationController::class, 'PushNotificationList'])->name('api.company.notification-list');

		Route::prefix('user')->group(function () {
			Route::post('rights', [CompanyUserRightsController::class, 'CompanyUserRights'])->name('api.company.user.rights');
		});	

		Route::prefix('pettycash')->group(function () {
			Route::post('expenses', [CompanyUserController::class, 'getExpenseList']);
			Route::post('create', [CompanyUserController::class, 'savePettycash']);
			Route::post('list', [CompanyUserController::class, 'ListPettycash']);
			Route::post('updatestatus', [CompanyUserController::class, 'updatePettycashStatus'])->name('api.company.updatestatus');
			Route::post('detail', [CompanyUserController::class, 'pettyCashDetailsById'])->name('company.pettycash.detail');
			Route::post('approve', [CompanyUserController::class, 'updatePettycashStatus']);
			Route::post('delete-expense', [CompanyUserController::class, 'deleteExpense']);
		});

		Route::prefix('po')->group(function () {
			Route::post('create', [UserPOController::class, 'POCreate'])->name('api.company.vendor.po.create');
			Route::post('amend', [UserPOController::class, 'POAmend'])->name('api.company.vendor.po.amend');
			Route::post('list', [UserPOController::class, 'poList'])->name('api.company.vendor.po.list');
			Route::post('approve', [UserPOController::class, 'poApprove'])->name('api.company.vendor.po.approve');
			Route::post('get-by-id', [UserPOController::class, 'getByIdPO'])->name('api.company.vendor.po.get-by-id');
			Route::post('close', [UserPOController::class, 'POClose'])->name('api.company.vendor.po.close');
			Route::post('resolved-query', [UserPOController::class, 'resolvedGeneratedQuery'])->name('api.company.vendor.po.resolved-query');
			Route::post('material-received', [UserPOController::class, 'POMaterialReceived'])->name('api.company.material-received');
			Route::post('query-generate', [POQueryGenerateController::class, 'generatePOQuery'])->name('api.company.po.query-generate');
			Route::post('query-generate-list', [POQueryGenerateController::class, 'generateQueryList'])->name('api.company.po.query-generate-list');
			Route::post('grnlist', [UserPOController::class, 'grnList'])->name('api.company.vendor.po.grnList');
			Route::post('transporter/create', [TransporterPOController::class, 'POCreate'])->name('api.transporterPo.create');
			Route::post('epr/create', [TransporterPOController::class, 'POCreate'])->name('api.transporterPo.create');
			Route::post('checkExistItem', [UserPOController::class, 'checkExistItem'])->name('api.company.po.check_exist_item');
			Route::post('checkPOStatus', [UserPOController::class, 'checkPOStatus'])->name('api.company.po.check_po_status');//Added By Jaimin
		});

		Route::prefix('item')->group(function () {
			Route::post('approve', [VendorItemController::class, 'itemApprove'])->name('api.vendor.item.approve');
			Route::post('hsnCodeList', [VendorItemController::class, 'hsnCodeList'])->name('api.company.item.hsnCodeList');
		});

		Route::prefix('invoice')->group(function () {
			Route::post('create', [UserInvoiceController::class, 'directInvoiceCreate'])->name('api.company.inovice.create');
			Route::post('generate', [UserInvoiceController::class, 'InvoiceCreate'])->name('api.company.inovice.generate');
			Route::post('transporter/generate', [UserInvoiceController::class, 'transporterInvoiceCreate'])->name('api.company.transporterInovice.generate');
			Route::post('epr/generate', [UserInvoiceController::class, 'transporterInvoiceCreate'])->name('api.company.epr.invoice.generate');
			Route::post('list', [UserInvoiceController::class, 'InvoiceList'])->name('api.company.inovice.list');
			Route::post('get-by-id', [UserInvoiceController::class, 'InvoiceGetById'])->name('api.company.inovice.list');
			Route::post('approve', [UserInvoiceController::class, 'invoiceApprove'])->name('api.company.inovice.approve');
			Route::post('grn-list', [UserInvoiceController::class, 'remainingGRNrnList'])->name('api.comany.inovice.grn-list');
			Route::post('grn-item-list', [UserInvoiceController::class, 'grnItemList'])->name('api.comany.inovice.grn-item-list');
			Route::post('check-invoice-no', [UserInvoiceController::class, 'checkInvoiceNo'])->name('api.company.inovice.check-invoice-no');
		});
		
		Route::post('list',[VendorBranchController::class,'branchList'])->name('api.company.branch.list');
		Route::prefix('vendor')->group(function () {
			Route::post('send-link', [VendorController::class, 'sendlinkToVendor'])->name('api.vendor.send-link');
			Route::post('approve', [CompanyUserController::class, 'vendorApprove'])->name('vendor.approve');
			Route::post('store', [VendorController::class, 'store'])->name('api.vendor.store');
			Route::post('updateVendorDetail', [VendorController::class, 'updateVendorDetail'])->name('api.vendor.update');
			Route::post('list', [VendorController::class, 'list'])->name('api.vendor.list');
			Route::post('delete', [VendorController::class, 'destroy'])->name('api.vendor-destroy');
			Route::post('get-by-id', [VendorController::class, 'getByIdVendor'])->name('api.get-by-id');
			Route::prefix('branch')->group(function () {
				Route::post('list',[VendorBranchController::class,'vendorBranchList'])->name('api.company.vendor.branch.list');
				Route::post('branch-list-data',[VendorBranchController::class,'vendorBranchListData'])->name('api.vendor.branch.list-data');
			});
			
			Route::post('register', [VendorController::class, 'saveRegister'])->name('api.company.register');
			Route::post('gst-data', [VendorController::class, 'saveVendorGstData'])->name('api.company.gst-data');
			Route::post('pan-cin-data', [VendorController::class, 'saveVendorPANCINData'])->name('api.company.pan-cin-data');
			Route::post('bank-data', [VendorController::class, 'saveVendorBankData'])->name('api.company.bank-data');
			Route::post('msme-data', [VendorController::class, 'saveVendorMSMEData'])->name('api.company.msme-data');
			Route::post('contact-data', [VendorController::class, 'saveVendorContactPerson'])->name('api.company.contact-data');
			Route::any('save-disclosure-data', [VendorController::class, 'StoreVendorDisclosureData'])->name('api.vendor.disclosure.data');
			Route::post('send-reference-no', [VendorController::class, 'sendReferenceNo'])->name('api.company.send-reference-no');
			Route::post('get-reference-no', [VendorController::class, 'getReferenceNo'])->name('api.company.get-reference-no');
			Route::post('vendor-data-for-lr', [TransporterPOController::class, 'VendorDataForLR'])->name('api.company.vendor-data-for-lr');

		});

		Route::prefix('branch')->group(function () {
			Route::post('list',[CompanyBranchController::class,'list'])->name('api.company.branch.list-datav2');
			Route::post('store', [CompanyBranchController::class, 'store'])->name('api.company.branch-store');
			Route::post('update', [CompanyBranchController::class, 'update'])->name('api.company.branch-update');
			Route::post('delete', [CompanyBranchController::class, 'destroy'])->name('api.company.branch-destroy');
			Route::post('get-company-branch-list', [CompanyBranchController::class, 'autoComplateCompanyBranch'])->name('api.company.autoComplateBranchs');
		});
		
		Route::prefix('requsition')->group(function () {
			Route::post('list',[RequisitionController::class,'requisitionList'])->name('api.company.requsition.list');
			Route::post('save', [RequisitionController::class, 'saveRequsition'])->name('api.company.requsition.save');
			Route::post('approve-requisition',[RequisitionController::class,'requisitionApprove'])->name('api.vendor.requisition.approve');
			Route::post('get-by-id',[RequisitionController::class,'GetRequisitionDataById'])->name('api.company.requsition.get-by-id');
			Route::post('get-by-id-to-generate-po',[RequisitionController::class,'requisitionByIdToGeneratePO'])->name('api.company.requsition.get-by-id-to-generate-po');
		});
		Route::prefix('project')->group(function () {
			Route::post('autoloadProject', [ProjectController::class, 'autoloadProject'])->name('api.company.autoloadProject');
		});

		Route::prefix('quotation')->group(function () {
			Route::post('list',[QuotationController::class,'quotationList'])->name('api.company.quotation.list');
		});
		Route::prefix('report')->group(function () {
			Route::post('lr-bams-ledger-report', [ReportController::class, 'getlrbamsReport']);
		});
		Route::post('department-User-list',[CompanyUserController::class,'autoComplateDepartmentUser'])->name('api.company.autoCompleteUser');

	});
});
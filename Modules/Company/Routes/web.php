<?php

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

use Illuminate\Support\Facades\Request;
use Modules\Admin\Http\Controllers\CityController;
use Modules\Admin\Http\Controllers\StateController;
use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\CompanyBranchController;
use Modules\Company\Http\Controllers\CompanyLoginController;
use Modules\Company\Http\Controllers\CompanyParameterController;
use Modules\Company\Http\Controllers\CompanyUserController;
use Modules\Company\Http\Controllers\CompanyUserRightsController;
use Modules\Company\Http\Controllers\HomeController;
use Modules\Company\Http\Controllers\UserPOController;
use Modules\Company\Http\Controllers\UserPODashboardController;
use Modules\Company\Http\Controllers\VendorController;
use Modules\Company\Http\Controllers\VendorItemController;
use Modules\Company\Http\Controllers\UserInvoiceController;
use Modules\Company\Http\Controllers\PaymentController;
use Modules\Company\Http\Controllers\RequisitionController;
use Modules\Company\Http\Controllers\QuotationController;
use Modules\Company\Http\Controllers\POQueryGenerateController;
use Modules\Company\Http\Controllers\InvoiceQueryGenerateController;
use Modules\Company\Http\Controllers\PushNotificationController;
use Modules\Company\Http\Controllers\VendorBranchController;
use Modules\Company\Http\Controllers\VendorBankController;
use Modules\Company\Http\Controllers\CompanyLogController;
use Modules\Company\Http\Controllers\CompanyDepartmentController;
use Modules\Company\Http\Controllers\ReportController;
use Modules\Company\Http\Controllers\AssignController;
use Modules\Company\Http\Controllers\OCRController;
use Modules\Company\Entities\VendorPO;
use Modules\Company\Entities\UserActivityMatrixMaster;

use Modules\Company\Http\Controllers\CompanyDesignationController;
use Modules\Company\Http\Controllers\CompanyRoleController;
use Modules\Company\Http\Controllers\CompanyMatrixController;
use Modules\Company\Http\Controllers\CompanyProjectsController;

Route::get("/invoice-approval-reminder", function () {
	Artisan::call("InvoiceApprovalReminder");
});

Route::get('/reminder', function () {
	VendorPO::SendPoAcceptanceReminderEmail();
})->name("reminder");
Route::get('/po-check', function () {
	UserActivityMatrixMaster::AddInvoiceDetailsInActivity(547);
})->name("reminder");
Route::any('download-app', [HomeController::class, 'checkApplication'])->name('company.application');
Route::prefix(COMPANY_PANEL_URL_PREFIX)->group(function () {
	Route::any('checklink/{referenceno?}', [HomeController::class, 'checkLink'])->name('company.linkCheck');
	Route::middleware(['guest:' . COMPANY_GUARD_WEB, 'PreventBackHistory'])->group(function () {
		Route::get('', [CompanyLoginController::class, 'login'])->name('company');
		Route::post('', [CompanyLoginController::class, 'attempt'])->name('company.login');
		Route::any('otplogin', [CompanyLoginController::class, 'otpLogin'])->name('company.otplogin');
		Route::any('verify', [CompanyLoginController::class, 'otpVerify'])->name('company.otp.verify');
		Route::any('forgot-password', [HomeController::class, 'forgotPassword'])->name('forgot-password.request');
		Route::any('forgot-username', [HomeController::class, 'forgotUsername'])->name('company.forgot-username');
	});

	Route::middleware(['auth:' . COMPANY_GUARD_WEB, 'PreventBackHistory'])->group(function () {
		Route::post('logout', [CompanyLoginController::class, 'logout'])->name('company.logout');
		Route::get('dashboard', [HomeController::class, 'index'])->name('company.dashboard');
		// user details
		Route::post('save-expense', [HomeController::class, 'savePettycash'])->name('company.save.expense');
		Route::post('update-balance', [HomeController::class, 'updateBalance'])->name('company.update.balance');
		Route::get('user-account-balance/{id?}', [HomeController::class, 'getUserAccountBalance'])->name('company.account.balance');
		Route::post('user-account-balance', [HomeController::class, 'getUserAccountBalance'])->name('company.user.account.balance');
		Route::get('view-user', [HomeController::class, 'myUser'])->name('company.user');
		Route::get('view-pettycashuser', [HomeController::class, 'myPettycashUser'])->name('company.pettycashuser');
		Route::get('create', [HomeController::class, 'listAll'])->name('company.user.userpage');
		Route::post('list-user', [HomeController::class, 'myUser'])->name('company.user.list.data');
		Route::post('list-pettycashuser', [HomeController::class, 'myPettycashUser'])->name('company.pettycashuser.list.data');
		Route::post('user/export', [HomeController::class, 'export'])->name('company.user.user-export');
		Route::post('list-state', [HomeController::class, 'mystate'])->name('user.country-by-state');
		Route::post('list-city', [HomeController::class, 'mycity'])->name('user.state-by-city');
		Route::post('list-reporting-user', [HomeController::class, 'getReportingUsers'])->name('user.reporting.user');
		Route::post('create', [HomeController::class, 'savemyUser'])->name('company.user.save');
		Route::get('edit/{id}', [HomeController::class, 'edit'])->name('company.user.update');
		Route::get('sendpushnotification/{id}', [HomeController::class, 'SendPushNotification'])->name('company.user.sendpushnotification');
		Route::post('enable-pettycash', [HomeController::class, 'enablePettycash'])->name('company.user.enablePettycash');
		Route::post('check-account-no-pettycash', [HomeController::class, 'checkPettycashAccountno'])->name('company.user.checkaccountno');
		Route::post('ajaxdashboard', [HomeController::class, 'ajaxDashboard'])->name('company.user.dashboard');
		Route::post('ajaxchart', [HomeController::class, 'ajaxChart'])->name('company.user.chart');
		Route::post('ajaxlinechart', [HomeController::class, 'ajaxLineChart'])->name('company.user.linechart');
		Route::post('user/toggle-active', [HomeController::class, 'toggleActive'])->name('company.user.toggleActive');

		/* Role And Permission Route */
		Route::get('users', [CompanyUserRightsController::class, 'showRights'])->name('company.user-rights')->middleware('CompanyRole:3001');
		Route::post('users/rights', [CompanyUserRightsController::class, 'changeGroupRights'])->name('company.user-changeGroupRights')->middleware('CompanyRole:3001');

		/* My Profile & Change Password */
		Route::any('view-profile', [CompanyLoginController::class, 'myProfileView'])->name('company.myprofile.view-profile');
		Route::any('myprofilesave', [CompanyLoginController::class, 'myProfileSave'])->name('company.myprofile.my-profile-save');
		Route::any('change-password', [CompanyLoginController::class, 'ChangePassword'])->name('company.myprofile.change-password');
		Route::any('change-password-save', [CompanyLoginController::class, 'ChangePasswordSave'])->name('company.myprofile.change-password-save');

		/*Company Parameter Setting*/
		Route::prefix('parameter')->group(function () {
			Route::get('', [CompanyParameterController::class, 'index'])->name('company.parameter.index')->middleware('CompanyRole:4001');
			Route::post('list', [CompanyParameterController::class, 'index'])->name('company.parameter.list')->middleware('CompanyRole:4001');
			Route::post('store', [CompanyParameterController::class, 'store'])->name('company.parameter.store')->middleware('CompanyRole:4002');
			Route::post('update', [CompanyParameterController::class, 'update'])->name('company.parameter.update')->middleware('CompanyRole:4003');
			Route::get('edit/{id}', [CompanyParameterController::class, 'edit'])->name('company.parameter.edit')->middleware('CompanyRole:4003');
			Route::post('destroy', [CompanyParameterController::class, 'destroy'])->name('company.parameter.destroy');
			Route::post('show', [CompanyParameterController::class, 'show'])->name('company.parameter-show');
			Route::post('para/parant/list', [CompanyParameterController::class, 'paralist'])->name('company.para.paranet.list');
		});


		Route::prefix('branch')->group(function () {
			Route::post('get-company-branch-data', [CompanyBranchController::class, 'autoComplateCompanyBranch'])->name('company.autoComplateCompanyBranch');
			Route::post('get-company-branch-shipping-data', [CompanyBranchController::class, 'autoComplateCompanyShippingBranch'])->name('company.autoComplateCompanyShippingBranch');

			Route::get('', [CompanyBranchController::class, 'index'])->name('company.branch')->middleware('CompanyRole:5001');
			Route::post('list', [CompanyBranchController::class, 'index'])->name('company.branch.list')->middleware('CompanyRole:5001');
			Route::get('create', [CompanyBranchController::class, 'create'])->name('company.branch.create')->middleware('CompanyRole:5002');
			Route::post('store', [CompanyBranchController::class, 'store'])->name('company.branch-store')->middleware('CompanyRole:5002');
			Route::get('edit/{id}', [CompanyBranchController::class, 'edit'])->name('company.branch.edit')->middleware('CompanyRole:5003');
			Route::post('update', [CompanyBranchController::class, 'update'])->name('company.branch-update')->middleware('CompanyRole:5003');
			Route::post('delete', [CompanyBranchController::class, 'destroy'])->name('company.branch-destroy')->middleware('CompanyRole:5004');
		});

		Route::prefix('logs')->group(function () {
			Route::get('', [CompanyLogController::class, 'index'])->name('company.logs')->middleware('CompanyRole:5001');
			Route::post('list', [CompanyLogController::class, 'list'])->name('company.logs.list');
			Route::get('audits', [CompanyLogController::class, 'audits'])->name('company.logs.audits');
			Route::post('auditList', [CompanyLogController::class, 'auditList'])->name('company.logs.auditList');
			Route::post('audit-log-export', [CompanyLogController::class, 'getAuditLogExport'])->name('company.audit-logs.export');
			Route::post('log-export', [CompanyLogController::class, 'getLogExport'])->name('company.log.export');
		});

		Route::prefix('designation')->group(function () {
			Route::get('', [CompanyDesignationController::class, 'index'])->name('company.designation')->middleware('CompanyRole:1601');
			Route::post('list', [CompanyDesignationController::class, 'list'])->name('company.designation.list');
			Route::post('store', [CompanyDesignationController::class, 'store'])->name('company.designation-store');
			Route::post('show', [CompanyDesignationController::class, 'show'])->name('company.designation-show');
			Route::post('dropdown', [CompanyDesignationController::class, 'designationDropDown'])->name('company.designation.dropdown');
		});

		Route::prefix('role')->group(function () {
			Route::get('', [CompanyRoleController::class, 'index'])->name('company.role')->middleware('CompanyRole:1701');
			Route::post('list', [CompanyRoleController::class, 'list'])->name('company.role.list');
			Route::post('store', [CompanyRoleController::class, 'store'])->name('company.role-store');
			Route::post('show', [CompanyRoleController::class, 'show'])->name('company.role-show');
		});

		Route::prefix('matrix')->group(function () {
			Route::get('', [CompanyMatrixController::class, 'index'])->name('company.matrix')->middleware('CompanyRole:1801');
			Route::post('list', [CompanyMatrixController::class, 'list'])->name('company.matrix.list');
			Route::post('store', [CompanyMatrixController::class, 'store'])->name('company.matrix-store');
			Route::post('show', [CompanyMatrixController::class, 'show'])->name('company.matrix-show');
			Route::post('delete', [CompanyMatrixController::class, 'delete'])->name('company.matrix.delete');
		});
		Route::prefix('department')->group(function () {
			Route::get('', [CompanyDepartmentController::class, 'index'])->name('company.department')->middleware('CompanyRole:1501');
			Route::post('list', [CompanyDepartmentController::class, 'list'])->name('company.department.list');
			Route::post('store', [CompanyDepartmentController::class, 'store'])->name('company.department-store');
			Route::post('show', [CompanyDepartmentController::class, 'show'])->name('company.department-show');
			Route::post('exist', [CompanyDepartmentController::class, 'exist'])->name('company.department.exist');
		});

		Route::prefix('assign')->group(function () {
			Route::get('', [AssignController::class, 'index'])->name('company.assign.index');
			Route::post('store', [AssignController::class, 'store'])->name('company.assign.store');
		});

		Route::prefix('vendor')->group(function () {
			Route::post('get-vendor-data', [VendorController::class, 'autoComplateVendor'])->name('company.vendor.autoComplateVendor');
			Route::get('', [VendorController::class, 'index'])->name('company.vendor')->middleware('CompanyRole:2002');
			Route::post('list', [VendorController::class, 'index'])->name('company.vendor.list');
			Route::get('create', [VendorController::class, 'create'])->name('company.vendor.create')->middleware('CompanyRole:2001');
			Route::post('delete', [VendorController::class, 'destroy'])->name('company.vendor-destroy');
			Route::post('change-status', [VendorController::class, 'changeStatus'])->name('company.vendor.change-status');
			Route::post('generate-invoice-status', [VendorController::class, 'generateInvoiceStatus'])->name('company.vendor.generate-invoice-status');
			Route::post('store', [VendorController::class, 'store'])->name('company.vendor.store')->middleware('CompanyRole:2001'); // Sending using AJAX
			Route::get('edit/{id}', [VendorController::class, 'edit'])->name('company.vendor.edit')->middleware('CompanyRole:2003');
			Route::post('get-by-id', [VendorController::class, 'getByIdVendor'])->name('company.vendor.getById')->middleware('CompanyRole:2003');
			Route::post('approve-vendor', [VendorController::class, 'approveVendor'])->name('company.vendor.approveVendor')->middleware('CompanyRole:2003');
			Route::any('view-vendor/{id}', [VendorController::class, 'viewsVendor'])->name('company.vendor.view-vendor');
			Route::post('export', [VendorController::class, 'export'])->name('company.vendor.vendor-export');
			Route::post('sendlink', [VendorController::class, 'sendlink'])->name('company.vendor.sendlink');
			Route::post('sendReferenceNo', [VendorController::class, 'sendReferenceNo'])->name('company.vendor.sendReferenceNo');
			Route::get('reference-no-list', [VendorController::class, 'referenceNoListView'])->name('company.vendor.reference-no-list-view')->middleware('CompanyRole:2012');
			Route::post('get-reference-no', [VendorController::class, 'getReferenceNo'])->name('company.vendor.get-reference-no')->middleware('CompanyRole:2012');
			Route::get('import-vendor', [VendorController::class, 'importVendor'])->name('company.vendor.import-vendor');
			Route::get('countries/{id}', [VendorController::class, 'countryList'])->name('company.country-by-regional');
			Route::post('update-mobile', [VendorController::class, 'updateMobile'])->name('vendorUpdateMobile');
			Route::post('update-vendor-in-net-suit', [VendorController::class, 'updateVendorInNetSuit'])->name('updateVendorInNetSuit'); //Added By Jaimin to Add/update vendor data into oracle net suit @since 21-08-2025
			Route::post('update-password', [VendorController::class, 'updatePassword'])->name('vendorUpdatePassword');

			Route::prefix('po')->group(function () {
				Route::get('', [UserPOController::class, 'index'])->name('company.po.index')->middleware('CompanyRole:2006');
				Route::any('list/{status?}/{location?}/{action_by_me?}', [UserPOController::class, 'index'])->name('company.po.list')->middleware('CompanyRole:2006');
				Route::get('create', [UserPOController::class, 'create'])->name('company.po.create')->middleware('CompanyRole:2005');
				Route::get('sendPushNotification/{po_data_id?}/{po_number?}/{next_approver_name?}/{next_approver_id?}', [UserPOController::class, 'sendPushNotification'])->name('company.po.sendPushNotification'); //Added By 
				Route::post('store', [UserPOController::class, 'POCreate'])->name('company.po-store')->middleware('CompanyRole:2005');
				Route::get('edit/{id}', [UserPOController::class, 'edit'])->name('company.po.edit')->middleware('CompanyRole:2020');
				Route::get('amend/{id}', [UserPOController::class, 'amend'])->name('company.po.amend')->middleware('CompanyRole:2020');
				Route::post('get-by-id', [UserPOController::class, 'getByIdPO'])->name('company.po.get-by-id');
				Route::any('view-po/{id?}', [UserPOController::class, 'viewsPO'])->name('company.users.po.view-po');
				Route::post('update', [UserPOController::class, 'POUpdate'])->name('company.po.update');
				Route::post('POAmend', [UserPOController::class, 'POAmend'])->name('company.po.POAmend');
				Route::post('approve-po', [UserPOController::class, 'poApprove'])->name('company.po.approvePo');
				Route::post('create-quotation-po', [UserPOController::class, 'GetItemDataFromQuotation'])->name('company.po.create.quotation');
				Route::post('close', [UserPOController::class, 'POClose'])->name('company.po.close');
				Route::any('po-generate/{vendor_id?}/{quotation_id?}/{item?}', [UserPOController::class, 'PODataTransfer'])->name('company.po.generate');
				Route::any('po-generate-quote', [UserPOController::class, 'PODataTransferV2'])->name('company.po.generate-quote');
				Route::post('material-received', [UserPOController::class, 'POMaterialReceivedData'])->name('company.po.material-received');
				Route::post('syncPoToLR', [UserPOController::class, 'syncPoToLR'])->name('company.po.syncPoToLR');
				Route::get('query-generate-view/{id?}', [POQueryGenerateController::class, 'POQueryGenerateview'])->name('company.po.query-generate-view');
				Route::post('query-generate', [POQueryGenerateController::class, 'generatePOQuery'])->name('company.po.query-generate');
				Route::post('get-query-generate-list', [POQueryGenerateController::class, 'generateQueryList'])->name('company.po.get-query-generate-list');
				Route::post('query-resolved', [UserPOController::class, 'resolvedGeneratedQuery'])->name('company.po.query-resolved');
				Route::post('export', [UserPOController::class, 'getPOExport'])->name('company.po.export');
				Route::any('grn-list', [UserPOController::class, 'GrnDatalist'])->name('company.po.grn.list');
				Route::get('material-receive-view/{id?}', [UserPOController::class, 'POMaterialShow'])->name('company.po.material-receive-view');
				Route::get('material-receive-view/{po_id?}/{grn_id?}', [UserPOController::class, 'POgrnItemShow'])->name('company.po.grn-item');
				Route::any('advancePaymentList', [UserPOController::class, 'advancePOList'])->name('company.po.advancePOList')->middleware('CompanyRole:2006');
				Route::post('generate-advance-ons-sheet', [UserPOController::class, 'GenerateAdvanceOnsSheet'])->name('company.po.generate-advance-ons-sheet');
				Route::post('checkExistItem', [UserPOController::class, 'checkExistItem'])->name('company.po.check_exist_item');
				Route::get('poAmendDetail/{id?}', [UserPOController::class, 'poAmendDetail'])->name('company.po.amend-view');
				Route::post('change-status', [UserPOController::class, 'changeStatus'])->name('company.vendor.po.change-status');
				Route::post('extend-day', [UserPOController::class, 'extendDay'])->name('company.vendor.po.extend-day');
				Route::post('open-po', [UserPOController::class, 'openPo'])->name('company.vendor.po.open-po');
				/** PO Acknowledgement Functionality */
				Route::post('request-po-acknowledge', [UserPOController::class, 'requestPoAcknowledge'])->name('company.vendor.po.request-po-acknowledge');
				Route::get('po-acknowledge-details',     [UserPOController::class, 'getPoAcknowledgeDetails'])->name('company.vendor.po.po-acknowledge-details');
				Route::post('approve-request-po-acknowledge', [UserPOController::class, 'approvePoAcknowledge'])->name('company.vendor.po.approve-request-po-acknowledge');
				Route::post('reject-request-po-acknowledge', [UserPOController::class, 'rejectPoAcknowledge'])->name('company.vendor.po.reject-request-po-acknowledge');
				/** PO Acknowledgement Functionality */
				// Added By Nishit Radadiya
				Route::any('dashboard', [UserPODashboardController::class, 'poDashboard'])->name('company.po.dashboard');
				Route::post('get-po-document', [UserPODashboardController::class, 'getPoDocument'])->name('company.po.get-po-document');
			});

			Route::prefix('invoice')->group(function () {
				Route::post('hard-copy-received', [UserInvoiceController::class, 'hardCopyReceived'])->name('company.hard-copy-received');
				Route::any('create/{invoice_id?}/{grn_id?}', [UserInvoiceController::class, 'invoiceCreate'])->name('company.po.invoice-create');
				Route::any('invoiceCreate/{invoice_id?}/{grn_id?}', [UserInvoiceController::class, 'grnInvoiceCreate'])->name('company.po.grn-invoice-create');
				Route::get('edit/{invoice_id?}', [UserInvoiceController::class, 'invoiceEdit'])->name('company.po.invoice-edit');
				Route::post('save', [UserInvoiceController::class, 'invoiceSave'])->name('company.po.invoice.save');
				Route::get('list/{status?}/{location?}/{action_by_me?}', [UserInvoiceController::class, 'invoiceList'])->name('company.po.invoice-list');
				Route::get('accounting-list/{payment_due?}/{location?}', [UserInvoiceController::class, 'invoiceAccountingList'])->name('company.po.accounting-list');
				Route::get('transporter-accounting-list', [UserInvoiceController::class, 'TransporterinvoiceAccountingList'])->name('company.invoice.transporter-list');
				Route::get('transporter-list', [UserInvoiceController::class, 'invoiceTransporterList'])->name('company.invoice.transporter-list');
				Route::post('get-invoice-list', [UserInvoiceController::class, 'getInvoiceList'])->name('company.po.get-invoice-list');
				Route::post('get-accounting-list', [UserInvoiceController::class, 'getInvoiceAccountingList'])->name('company.po.get-accounting-list');
				Route::post('get-transporter-list', [UserInvoiceController::class, 'getInvoiceTransporterList'])->name('company.invoice.get-transporter-list');
				Route::post('get-transporter-accounting-list', [UserInvoiceController::class, 'getTransferInvoiceAccountingList'])->name('company.invoice.get-transporter-accounting-list');
				Route::post('grn-item-list', [UserInvoiceController::class, 'grnItemList'])->name('company.po.grn-item-list');
				Route::get('detail/{id}', [UserInvoiceController::class, 'InvoiceDetailByID'])->name('company.po.invoice.detail');
				Route::post('approve', [UserInvoiceController::class, 'invoiceApprove'])->name('company.invoice.approve');
				Route::get('pdf', [UserInvoiceController::class, 'InvoicePDF'])->name('company.po.invoice.pdf');
				Route::post('get-invoice-export', [UserInvoiceController::class, 'getInvoiceExport'])->name('company.po.get-invoice-export');
				Route::post('get-accounting-export', [UserInvoiceController::class, 'getAccountingExport'])->name('company.invoice.get-accounting-export');
				Route::post('accounting-export', [UserInvoiceController::class, 'exportAccountingInvoice'])->name('company.po.accounting-export');
				Route::post('transporter-invoice-accounting-export', [UserInvoiceController::class, 'exportAccountingTransporterInvoice'])->name('company.invoice.transporter-invoice-accounting-export');
				Route::get('generate', [UserInvoiceController::class, 'createDirectInvoice'])->name('company.invoice.generate');
				Route::post('store', [UserInvoiceController::class, 'storeInvoice'])->name('company.invoice.store');
				Route::get('accounting/{id}', [UserInvoiceController::class, 'InvoiceAccountingDetails'])->name('company.po.invoice.accounting.details');
				Route::post('accounting/store', [UserInvoiceController::class, 'StoreInvoiceAccountingData'])->name('company.po.invoice.accounting.store');
				Route::any('payment-list', [PaymentController::class, 'index'])->name('company.invoice.payment.list');
				Route::post('generate-payment-sheet', [UserInvoiceController::class, 'generatePaymentSheet'])->name('company.invoice.generate-payment-sheet');
				Route::post('generate-accounting-export-sheet', [UserInvoiceController::class, 'GenerateAccountingExportSheet'])->name('company.invoice.generate-accounting-export-sheet');
				Route::post('payment/save', [PaymentController::class, 'uploadPaymentSheet'])->name('company.payment.upload');
				Route::post('payment/ViewTrasactionList', [PaymentController::class, 'ViewTrasactionList'])->name('company.payment.ViewTrasactionList');
				Route::post('accounting-reject-invoice', [UserInvoiceController::class, 'RejectInvoiceFromAccounting'])->name('company.accounting-reject-invoice');
				Route::post('get-query-generate-list', [InvoiceQueryGenerateController::class, 'generateQueryList'])->name('company.invoice.get-query-generate-list');
				Route::post('query-generate', [InvoiceQueryGenerateController::class, 'generateInvoiceQuery'])->name('company.invoice.query-generate');
				Route::get('query-generate-view/{id?}', [InvoiceQueryGenerateController::class, 'InvoiceQueryGenerateview'])->name('company.invoice.query-generate-view');
				Route::post('check-invoice-no', [UserInvoiceController::class, 'checkInvoiceNo'])->name('company.inovice.check-invoice-no');
				Route::post('tds-amount-calculation', [UserInvoiceController::class, 'tdsAmountCalculation'])->name('company.inovice.tds-amount-calculation');
				Route::post('change-date', [UserInvoiceController::class, 'changeDate'])->name('company.vendor.invoice.change-date');
				Route::post('change-status', [UserInvoiceController::class, 'changeStatus'])->name('company.vendor.invoice.change-status');
			});

			Route::prefix('branch')->group(function () {
				Route::post('get-vendor-branch-data', [VendorController::class, 'autoComplateVendorBranch'])->name('company.vendor.branch.get-data');
				Route::post('get-vendor-service-data', [VendorController::class, 'autoComplateVendorServices'])->name('company.vendor.service.get-data');
				Route::get('list', [VendorBranchController::class, 'index'])->name('company.vendor.branch.index');
				Route::post('getDetail', [VendorBranchController::class, 'index'])->name('company.vendor.branch.list');
				Route::get('create', [VendorBranchController::class, 'create'])->name('company.vendor.branch.create');
				Route::post('store', [VendorBranchController::class, 'store'])->name('company.vendor.branch.store');
				Route::get('edit/{id}', [VendorBranchController::class, 'edit'])->name('company.vendor.branch.edit');
				Route::post('update', [VendorBranchController::class, 'update'])->name('company.vendor.branch.update');
				Route::post('destroy', [VendorBranchController::class, 'destroy'])->name('company.vendor.branch.destroy');
				Route::post('bank', [VendorBranchController::class, 'bankDetail'])->name('company.vendor.branch.bank');
				Route::any('view-vendor-branch/{id?}', [VendorBranchController::class, 'viewsVendorBranch'])->name('company.vendor.branch.view-vendor-branch');
				Route::post('approve-vendor-branch', [VendorBranchController::class, 'approveVendorBranch'])->name('company.vendor.branch.approve');
			});

			Route::prefix('bank')->group(function () {
				Route::get('list', [VendorBankController::class, 'index'])->name('company.vendor.bank.index');
				Route::post('getDetail', [VendorBankController::class, 'index'])->name('company.vendor.bank.list');
				Route::get('create', [VendorBankController::class, 'create'])->name('company.vendor.bank.create');
				Route::post('store', [VendorBankController::class, 'store'])->name('company.vendor.bank.store');
				Route::get('edit/{id}', [VendorBankController::class, 'edit'])->name('company.vendor.bank.edit');
				Route::post('bank-status', [VendorBankController::class, 'bankStatus'])->name('company.vendor.bank.status');
			});
		});

		Route::prefix('report')->group(function () {
			Route::get('lr-bams-ledger-report', [ReportController::class, 'lrbamsledgerReport'])->name('company.lrbams-ledger-report');
			Route::post('get-lr-bams-ledger-report', [ReportController::class, 'getlrbamsReport'])->name('company.get-lr-bams-ledger-report');
			Route::post('lrbams-ledger-report-export', [ReportController::class, 'lrbamsLedgerReportExport'])->name('company.lrbams-ledger-report-export');
			Route::get('ledger-list', [ReportController::class, 'ledgerList'])->name('company.ledger-list');
			Route::post('get-ledger-list', [ReportController::class, 'getLedgerList'])->name('company.get-ledger-list');
			Route::post('ledger-report-export', [ReportController::class, 'ledgerReportExport'])->name('company.ledger-report-export');
			Route::get('payment-tat-report', [ReportController::class, 'paymentTatReport'])->name('company.payment-tat-report');
			Route::post('get-tat-report', [ReportController::class, 'getTatReport'])->name('company.get-tat-report');
			Route::post('tat-report-export', [ReportController::class, 'tatReportExport'])->name('company.tat-report-export');
			Route::get('expense-report', [ReportController::class, 'expenseReport'])->name('company.expense-report');
			Route::post('get-expense-report', [ReportController::class, 'getExpenseReport'])->name('company.get-expense-report');
			Route::post('expense-report-export', [ReportController::class, 'expenseReportExport'])->name('company.expense-report-export');
			Route::get('lr-bams-ledger-report', [ReportController::class, 'lrbamsledgerReport'])->name('company.lrbams-ledger-report');
			Route::post('get-lr-bams-ledger-report', [ReportController::class, 'getlrbamsReport'])->name('company.get-lr-bams-ledger-report');
			Route::post('lrbams-ledger-report-export', [ReportController::class, 'lrbamsLedgerReportExport'])->name('company.lrbams-ledger-report-export');
			Route::get('vendor-po-ledger-report', [ReportController::class, 'vendorPoLedgerReport'])->name('company.po-ledger-report');
			Route::post('get-po-ledger-data', [ReportController::class, 'getVendorPoLedgerData'])->name('company.get-po-ledger-data');
			Route::post('po-report/{id?}', [ReportController::class, 'vendorPoList'])->name('company.vendor.po-report');
			Route::post('po-report-export', [ReportController::class, 'poReportExport'])->name('company.po-report-export');
			Route::get('vendor-invoice-report', [ReportController::class, 'vendorInvoiceReport'])->name('company.vendor-invoice-report');
			Route::post('get-invoice-report-data', [ReportController::class, 'getVendorInvoiceData'])->name('company.get-invoice-report-data');
			Route::post('invoice-report/{id?}', [ReportController::class, 'vendorInvoiceList'])->name('company.vendor.invoice-report');
			Route::post('invoice-report-export', [ReportController::class, 'invoiceReportExport'])->name('company.invoice-report-export');
			Route::get('po-item-report', [ReportController::class, 'POItemReport'])->name('company.po-item-report');
			Route::post('get-po-item-report', [ReportController::class, 'getPOItemReport'])->name('company.get-po-item-report');
			Route::post('po-item-report-export', [ReportController::class, 'poItemReportExport'])->name('company.po-item-report-export');
			Route::get('invoice-item-report', [ReportController::class, 'InvoiceItemReport'])->name('company.invoice-item-report');
			Route::post('get-invoice-item-report', [ReportController::class, 'getInvoiceItemReport'])->name('company.get-invoice-item-report');
			Route::post('invoice-item-report-export', [ReportController::class, 'invoiceItemReportExport'])->name('company.invoice-item-report-export');
		});

		Route::prefix('item')->group(function () {
			Route::post('get-item-data', [VendorItemController::class, 'autoComplateVendorItem'])->name('company.autoComplateVendorItem');
			Route::get('/', [VendorItemController::class, 'index'])->name('company.item.index')->middleware('CompanyRole:6002');
			Route::post('list', [VendorItemController::class, 'index'])->name('company.item.list')->middleware('CompanyRole:6002');
			Route::post('store', [VendorItemController::class, 'store'])->name('company.item.store')->middleware('CompanyRole:6001');
			Route::post('change/status', [VendorItemController::class, 'destroy'])->name('company.change.status')->middleware('CompanyRole:6001');
			Route::post('approve-item', [VendorItemController::class, 'Approve'])->name('company.item.approve')->middleware('CompanyRole:6001');
			Route::post('change-status', [VendorItemController::class, 'changeStatus'])->name('company.item.change-status')->middleware('CompanyRole:6004');
			Route::post('export', [VendorItemController::class, 'getItemExport'])->name('company.item.export');
			Route::post('autoComplateItemHSN', [VendorItemController::class, 'autoComplateItemHSN'])->name('company.autoComplateItemHSN');
			Route::post('hsncode', [VendorItemController::class, 'get_hsncode'])->name('company.hsncode');
		});
		Route::prefix('user')->group(function () {
			Route::get('', [CompanyUserController::class, 'index'])->name('company.users.index')->middleware('CompanyRole:7001');
			Route::post('list', [CompanyUserController::class, 'index'])->name('company.users.list')->middleware('CompanyRole:7001');
			Route::get('create', [CompanyUserController::class, 'create'])->name('company.user.create')->middleware('CompanyRole:7002');
			Route::post('store', [CompanyUserController::class, 'store'])->name('company.user.store')->middleware('CompanyRole:7002');
			Route::get('edit/{id}', [CompanyUserController::class, 'edit'])->name('company.user.edit')->middleware('CompanyRole:7003');
			Route::post('delete', [CompanyUserController::class, 'destroy'])->name('company.user.destroy')->middleware('CompanyRole:7004');
			Route::post('get-user-email', [HomeController::class, 'autoComplateUserEmail'])->name('company.user.autoComplateUserEmail');
			Route::post('get-department-user', [HomeController::class, 'autoComplateDepartmentUser'])->name('company.user.autoComplateDepartmentUser');
			Route::any('petty-cash-list', [HomeController::class, 'pettycash'])->name('company.user.pettycash');
			Route::any('petty-cash-detail/{id?}', [HomeController::class, 'pettyCashDetailsById'])->name('company.user.pettycash.detail');
			Route::get('pettycash-detail-view/{id?}', [HomeController::class, 'pettyCashDetailsView'])->name('company.user.pettycash.detail.view');
			Route::any('approve-pettycash', [HomeController::class, 'updatePettycashStatus'])->name('company.user.approvePettycash');
			Route::post('delete-expense', [HomeController::class, 'deleteExpense'])->name('company.user.deleteExpense');
		});

		Route::prefix('requisition')->group(function () {
			Route::get('list/{status?}/{location?}', [RequisitionController::class, 'requisitionListView'])->name('company.users.requsition.list')->middleware('CompanyRole:8001');
			Route::post('get-requsition-data', [RequisitionController::class, 'getRequisitionData'])->name('company.users.requsition.get-requisition-data');
			Route::get('create', [RequisitionController::class, 'requisitionCreateView'])->name('company.users.requsition.create')->middleware('CompanyRole:8002');
			Route::post('save-data', [RequisitionController::class, 'saveRequsition'])->name('company.users.requsition.save');
			Route::get('edit/{requisition_id?}', [RequisitionController::class, 'requisitionEditView'])->name('company.users.requsition.edit')->middleware('CompanyRole:8003');
			Route::get('show/{requisition_id?}', [RequisitionController::class, 'requisitionListShow'])->name('company.users.requsition.show');
			Route::post('approve-requisition', [RequisitionController::class, 'requisitionApprove'])->name('company.users.requisition.approve');
			Route::post('get-requisition-export', [RequisitionController::class, 'requisitionExport'])->name('company.users.requsition.get-requisition-export');
		});

		Route::prefix('quotation')->group(function () {
			Route::get('list', [QuotationController::class, 'quotationListView'])->name('company.users.quotation.index');
			Route::any('get-quotation-data', [QuotationController::class, 'getQuotationData'])->name('company.users.quotation.get-quotation-data');
			Route::any('view-quotation/{id}', [QuotationController::class, 'viewsQuotation'])->name('company.users.quotation.view-quotation');
			Route::any('view-quotation-v2/{id}', [QuotationController::class, 'viewsQuotationV2'])->name('company.users.quotation.view-quotation-v2');
			Route::get('quotation-detail-view/{requisition_id?}', [QuotationController::class, 'quotationDetailView'])->name('company.users.quotation.quotation-detail-view');
			Route::get('quotation-detail-view-V2/{requisition_id?}', [QuotationController::class, 'quotationDetailViewV2'])->name('company.users.quotation.quotation-detail-viewV2');
			Route::any('get-quotation-export', [QuotationController::class, 'getQuotationExport'])->name('company.users.quotation.get-quotation-export');
		});
		Route::get('user/permissions/{group_id}', [CompanyUserRightsController::class, 'permission'])->name('company.user-permissions');
		Route::any('list', [PushNotificationController::class, 'NotificationListView'])->name('company.users.list-notification');
		Route::any('notification', [PushNotificationController::class, 'PushNotificationList'])->name('company.users.notification');
		Route::any('all-notification', [PushNotificationController::class, 'AllNotification'])->name('company.users.all-notification');

		/**================================================COMPANY PROJECTS========================================================================*/
		Route::prefix('company-projects')->group(function () {
			Route::get('', [CompanyProjectsController::class, 'index'])->name('company.company-projects')->middleware('CompanyRole:9006');
			Route::post('list', [CompanyProjectsController::class, 'list'])->name('company.company-projects.list');
			Route::post('store', [CompanyProjectsController::class, 'store'])->name('company.company-projects-store');
			Route::post('show', [CompanyProjectsController::class, 'show'])->name('company.company-projects-show');
		});
		/**================================================COMPANY PROJECTS========================================================================*/
		// Added By Nishit 
		Route::prefix('city')->group(function () {
			Route::get('', [CityController::class, 'index'])->name('company.city')->middleware('CompanyRole:2101');
			Route::post('list', [CityController::class, 'list'])->name('company.city.list');
			Route::post('store', [CityController::class, 'store'])->name('company.city-store');
			Route::post('show', [CityController::class, 'show'])->name('company.city-show');
		});

		Route::prefix('state')->group(function () {
			Route::get('', [StateController::class, 'index'])->name('company.state')->middleware('CompanyRole:2201');
			Route::post('list', [StateController::class, 'list'])->name('company.state.list');
			Route::post('store', [StateController::class, 'store'])->name('company.state-store');
			Route::post('show', [StateController::class, 'show'])->name('company.state-show');
		});
		//	End
	});
	Route::get('organization/list', function () {
		return \Modules\Company\Entities\OrganizationTypeMaster::getOrganizationTypeList();
	})->name('organization.list');
});

Route::get('document/{docId?}', [VendorController::class, 'companyImage'])->name('company.image');

Route::get('vendor/register/{id?}/{reference_no?}', [VendorController::class, 'register'])->name('vendor.register');
Route::post('vendor/store_data', [VendorController::class, 'store'])->name('vendor.store_data');
Route::any('uploadDepartmentReportingWithSupervisor', function (Illuminate\Http\Request $request) {
	return App\Models\Department::uploadDepartmentReportingWithSupervisor($request);
})->name('uploadDepartmentReportingWithSupervisor');
Route::post('view-vendor-reference-no', [VendorController::class, 'viewsVendorDataByReferenceNo'])->name('vendor.detail.get-reference-no');
Route::post('company/vendor/services', [VendorController::class, 'autoComplateVendorService'])->name('company.vendor.services.dropdown');
Route::post('textractDoc', [OCRController::class, 'textractDoc'])->name('textractDoc');

Route::get("/generate-invoice-pdf", function () {
	Artisan::call("GenerateInvoicePdf");
});

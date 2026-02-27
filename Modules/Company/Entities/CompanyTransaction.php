<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;

class CompanyTransaction extends Model
{

	protected	$table		= 'company_transaction';
	protected	$guarded	= ['trngroupid'];
	protected	$primaryKey	= 'trngroupid'; // or null

	//Vendor
	public $TrnVendorCreate 				= 2001;
	public $TrnVendorList					= 2002;
	public $TrnVendorEdit					= 2003;
	public $TrnVendorDelete 				= 2004;
	public $TrnGenerateReferenceNo				= 2011;
	public $TrnVendorDetailEdit				= 2028;
	public $TrnVendorGenerationRights			= 2038;

	//Vendor PO
	public $TrnVendorPOCreate 				= 2005;
	public $TrnVendorPOList					= 2006;
	public $TrnVendorPOApprove				= 2007;
	public $TrnVendorApprove				= 2008;
	public $TrnVendorPOEdit					= 2010;
	public $TrnVendorPOVerify				= 2012;
	public $TrnVendorPOCheck				= 2014;
	public $TrnVendorPOClose				= 2013;
	public $TrnVendorPOCapaexApprove 			= 2019;
	public $TrnVendorPOSpeApproveRight			= 2032;
	public $TrnVendorPOLabourRight				= 2034;

	public $TrnVendorPOSubmitACKForm		= 2063;
	public $TrnVendorPOApproveACKForm		= 2064;

	//Invoice
	public $TrnInvoiceGenerated 				= 2009;
	public $TrnInvoiceEdit 					= 2015;
	public $TrnInvoiceApprove				= 2016;
	public $TrnInvoiceVerify				= 2017;
	public $TrnInvoiceCheck					= 2018;
	public $TrnInvoiceAccounting				= 2025;
	public $TrnVendorGRN					= 2026;
	public $TrnAccountingList				= 2027;
	public $TrnInvoiceRejectFromAccount			= 2036;
	// Item
	public $TrnItemCreate 					= 6001;
	public $TrnItemList					= 6002;
	public $TrnItemApprove					= 6003;
	public $TrnItemEdit					= 6004;

	// Requisition
	public $TrnRequisitionList				= 8001;
	public $TrnRequisitionCreate				= 8002;
	public $TrnRequisitionUpdate				= 8003;
	public $TrnRequisitionDelete				= 8004;
	public $TrnRequisitionApprove				= 8005;
	public $TrnRequisitionVerify				= 8006;
	public $TrnRequisitionCheck				= 8007;

	//Quotation
	public $TrnQuotationList				= 9001;
	public $TrnQuotationCreate				= 9002;
	public $TrnQuotationUpdate				= 9003;
	public $TrnQuotationDelete				= 9004;


	//Department
	public $TrnDepartmentList				= 1501;
	public $TrnDepartmentAdd				= 1502;
	public $TrnDepartmentEdit				= 1503;

	//Pettycash
	public $TrnPettycashList				= 2045;
	public $TrnApprovePettycash				= 2046;
	public $TrnUpdateAccountBalance	= 2047;
	public $TrnAccountPettycash				= 2048;
	public $TrnEnablePettycash				= 2049;
	//User
	public $TrnHOApprovalRights				= 3003;
	//Role
	public $TrnAdminRights			= 1704;

	//Report
	public $TrnLRBAMSLedgerReport 	= 2041;
	//BI Dashboard Chart
	public $TrnBIDashboardChart 	= 1901;

	/*
	Use 	: Get TransectionGroup by TransactionGroupId.
	Author 	: Hasmukhi
	Date 	: 24 Aug,2018
	*/
	public function transactionGroup()
	{
		return $this->belongsTo(CompanyTransactionGroups::class, 'trngroupid', 'trngroupid');
	}

	public function childrenAccounts()
	{
		return $this->hasMany('admin_transaction', 'act_parent', 'act_id');
	}

	public function allChildrenAccounts()
	{
		return $this->childrenAccounts()->with('allChildrenAccounts');
	}

	/**
	USe 	: Get user by transactionid
	Author 	: Hasmukhi
	Date 	: 14 Oct 2021
	 */
	public function current_user_rights()
	{
		return $this->hasMany(CompanyUserRights::class, 'trnid');
	}
	/**
	Use 	: getTrnidFromPageurl
	Author 	: Hasmukhi
	Date 	: 14 Oct 2021
	 */
	public static function getTrnidFromPageurl($pageurl)
	{
		$page_data = self::select('trnid')->where('pageurl', $pageurl)->where('showtrnflg', 'Y')->first();
		if (!empty($page_data)) {
			return $page_data->trnid;
		}
		return false;
	}
	/**
	Use 	: getAdminTrnByGroup
	Author 	: Hasmukhi
	Date 	: 14 Oct 2021
	 */
	public static function getAdminTrnByGroup($groupIds)
	{
		return self::whereIn('trngroupid', array($groupIds));
	}
}

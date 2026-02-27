<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PushNotificationAction extends Model
{
	protected $table	= "notification_action";
	protected $guarded 	= ['notification_action_id'];

	public $actionVendorApprove					= 12;
	public $actionItemApprove					= 1;
	public $actionPOApprove						= 5;
	public $actionInvoiceApprove				= 9;
	public $actionRequisitionCreated			= 2;
	public $actionRequisitionApprove			= 3;
	public $actionRequisitionApproveToVendor	= 3;
	public $actionPOApproveToVendor				= 8;
	public $actionInvoiceApproveToVendor		= 9;
	public $actionQuotationCreate				= 13;
	public $actionPOCreate						= 14;
	public $actionPOQueryResolved				= 15;
	public $actionPOQueryGenerate				= 16;
	public $actionPOQueryVendor					= 17;
	public $actionPOCapaxApprove				= 18;
	public $actionVendorCreated					= 19;
	public $actionInvoiceQueryGenerate			= 20;
	public $actionInvoicePayment				= 21;
	public $actionPettycashCreate				= 22;
	public $actionPettycashApprove				= 23;
	public $actionPettycashReject				= 24;
	public $actionPettycashAccountingApprove	= 25;
	public $actionPettycashBalanceUpdate    	= 26;
	public $actionPettycashCheck				= 27;
	public $actionPettycashVerify				= 28;
	public $actionBranchCreate					= 29;
	public $actionBranchUpdate					= 30;
}
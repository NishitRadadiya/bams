<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SendSMSAction extends Model
{
	protected $table 	= "send_sms_action";
	protected $guarded	= ['id'];

	public $actionSMSGenerateReferenceNo	= 1;
	public $actionSendOTP					= 2;
	public $approverequisition				= 3;
	public $submissionOfQuotation			= 4;
	public $vendorApprove					= 5;
	public $poAcceptByPartner				= 6;
	public $invoiceBook						= 7;
	public $invoiceRejected					= 8;
	public $invoicePayment					= 9;
}
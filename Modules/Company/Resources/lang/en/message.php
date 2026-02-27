<?php

return [

	/*
	|--------------------------------------------------------------------------
	| Language Lines
	|--------------------------------------------------------------------------
	|
	| The following language lines are the default lines which match reasons
	| that are given by the password broker for a password update attempt
	| has failed, such as for an invalid token or invalid new password.
	|
	*/

	'PARAMETER_CREATED'				=> "New Parameter created.",
	'PARAMETER_UPDATE'				=> "Parameter updated.",
	
	//Vendor Po Invoice
	'VENDOR_PO_INVOICE_APPROVE'		=> "Vendor PO approved.",
	'VENDOR_PO_INVOICE_REJECTED'	=> "Vendor PO rejected.",
	'VENDOR_INVOICE_VERIFY'			=> "Vendor Invoice verified.",
	'VENDOR_INVOICE_NOTVERIFY'		=> "Vendor Invoice rejected.",
	'VENDOR_INVOICE_CHECKED'		=> "Vendor Invoice checked.",
	'VENDOR_INVOICE_NOT_CHECKED'	=> "Vendor Invoice rejected.",
	'VENDOR_INVOICE_APPROVED'		=> "Vendor Invoice approved.",
	'VENDOR_INVOICE_REJECTED'		=> "Vendor Invoice rejected.",

	"RECORD_APPROVED" 					=> "Selected record approved successfully.",
	"RECORD_NOT_APPROVED" 				=> "Approval pending for selected record.",
	"RECORD_REJECTED" 					=> "Selected record rejected.",
	"USER_RIGHTS_FETCH_SUCCESSFULLY"	=> "User rights updated successfully.",
	"RECORD_UPDATED" 					=> ":name is updated.",
	"GENERATED" 						=> ":name is generated.",
	"RECORD_REJECTED" 					=> ":name is already marked as rejected.",
	"ALREADY_APPROVED" 					=> ":name is already marked as approved.",
	"ALREADY_REJECTED" 					=> ":name is generated.",
	"APPROVED" 							=> ":name approved successfully.",
	"REJECTED" 							=> ":name rejected.",
	"CREATED" 							=> ":name is created.",
	"UPDATED" 							=> ":name is updated.",
	"RECORD_FOUND" 						=> ":name fetched.",
	"RECORD_NOT_FOUND" 					=> ":name not found.",
	"BASIC_DETAIL_STORED" 				=> "Vendor basic detail updated.",
	"GST_DATA_STORED" 					=> "Vendor GST details updated.",
	"PANCIN_DATA_STORED" 				=> "Vendor PAN and CIN details updated.",
	"BANK_DETAIL_STORED" 				=> "Vendor Bank detail updated.",
	"MSME_DETAIL_STORED" 				=> "Vendor MSME detail updated.",
	"CONTACT_DETAIL_STORED" 			=> "Vendor Contact detail updated.",
	"OTP_SENT" 							=> "OTP sent successfully",
	"INCORRECT_OTP" 					=> "Please enter valid OTP sent on your registred mobile.",
	"OTP_EXPIRED" 						=> "Invalid OTP. Please re-send OTP.",
	"ACCOUNT_NOT_ACTIVATED" 			=> "Account not activated",
	"USER_LOGIN_SUCCESS" 				=> "Vendor logged.",
	"USER_LOGIN_SUCCESSFULL" 			=> "Vendor logged in successfully.",
	"VENDOR_REGISTRATION_SUCCESSFULLY" 	=> "Your registration has been completed successfully.You will be notified once it is approved.",
	"BASIC_DETAIL_MODIFIED" 			=> "Vendor basic detail updated.",
	"GST_DATA_MODIFIED" 				=> "Vendor GST details updated.",
	"PANCIN_DATA_MODIFIED" 				=> "Vendor PAN and CIN details updated.",
	"BANK_DETAIL_MODIFIED" 				=> "Vendor Bank detail updated.",
	"MSME_DETAIL_MODIFIED" 				=> "Vendor MSME detail updated.",
	"CONTACT_DETAIL_MODIFIED" 			=> "Vendor Contact detail updated.",
	"VENDOR_UPDATED_SUCCESSFULLY" 		=> "Vendor information updated.",
	"REFERENCE_NO_FOUND" 				=> "Please enter valid Reference number shared on your mobile.",
	"SEND_LINK_SUCCESSFULLY" 			=> "SMS sent successfully.",
	"SEND_LINK_IN_BOTH_SUCCESSFULLY" 	=> "SMS & Email Sent Successfully.",
	"SEND_LINK_EMAIL_SUCCESSFULLY" 		=> "Email Sent Successfully.",
	"SEND_LINK_FAILURE" 				=> "Unable to send SMS on registred mobile.",
	"SEND_REFERENCE_NUMBER" 			=> "Dear NPS (Nepra Partner Service) Customer, Your verification code is : :OTP_CODE.",
	"SMS_OTP_SENT" 						=> "Dear NPS (Nepra Partner Service) Customer, Your verification code is : :OTP_CODE.",
	'NOT_ACTIVE_APPROVAL' 				=> ":name is not approved or active.",
	'VERIFIED' 							=> ":name is verified.",
	'NOT_VERIFIED' 						=> ":name is not verified.",
	'CHECKED'							=> ":name is checked.",
	'NOT_CHECKED'						=> ":name is not checked yet.",

	'REQUISITION_CREATED' 				=> "Requisition details submitted.",
	'REQUISITION_UPDATED' 				=> "Requisition details updated.",

	//Notification
	'APPROVE_INVOICE_TITLE' 			=> "Approve Invoice",
	'APPROVE_INVOICE_MESSAGE' 			=> "Invoice approved.",
	'REJECT_INVOICE_TITLE' 				=> "Reject Invoice",
	'REJECT_INVOICE_MESSAGE' 			=> "Invoice rejected.",

	//PO
	'APPROVE_PO_TITLE'					=> "Approve PO",
	'APPROVE_PO_MESSAGE'				=> ":NO PO approved.",
	'REJECT_PO_TITLE'					=> "Reject PO",
	'REJECT_PO_MESSAGE'					=> ":NO PO rejected.",
	'APPROVE_CHECK_PO_TITLE'			=> "Check PO",
	'APPROVE_CHECK_PO_MESSAGE'			=> ":NO PO checked.",
	'APPROVE_VERIFY_PO_TITLE'			=> "Verified PO",
	'APPROVE_VERIFY_PO_MESSAGE'			=> ":NO PO verified.",


	//NOTIFICATION
	'NEW_INVOICE_TITLE'					=> "New Invoice",
	'NEW_INVOICE_MESSAGE'				=> "New Invoice generated.",
	'NEW_PO_TITLE'						=> "New PO",
	'NEW_PO_MESSAGE'					=> "New PO generated.",
	'NEW_REQUISITION_TITLE'				=> "New Requisition",
	'NEW_REQUISITION_MESSAGE'			=> "New Requisition generated.",
	'APPROVE_REQUISITION_TITLE'			=> "Approve Requisition",
	'VENDOR_APPROVE_REQUISITION_MESSAGE'=> "New Requisition added.",
	'APPROVE_REQUISITION_TITLE'			=> "Approve Requisition",
	'APPROVE_REQUISITION_MESSAGE'		=> ":NO Requisition approved.",
	'REJECT_REQUISITION_TITLE'			=> "Reject Requisition",
	'REJECT_REQUISITION_MESSAGE'		=> ":NO Requisition rejected.",
	'APPROVE_VERIFY_REQUISITION_TITLE'	=> "Verify Requisition",
	'APPROVE_VERIFY_REQUISITION_MESSAGE'=> ":NO Requisition verified.",
	'REJECT_VERIFY_REQUISITION_TITLE'	=> "Reject Requisition",
	'REJECT_VERIFY_REQUISITION_MESSAGE'	=> ":NO Requisition rejected.",
	'APPROVE_CHECK_REQUISITION_TITLE'	=> "Check Requisition",
	'APPROVE_CHECK_REQUISITION_MESSAGE'	=> ":NO Requisition checked.",
	'REJECT_CHECK_REQUISITION_TITLE'	=> "Reject Requisition",
	'REJECT_CHECK_REQUISITION_MESSAGE'	=> ":NO Requisition rejected.",

	'APPROVE_ITEM_TITLE'				=> "Approve Item",
	'APPROVE_ITEM_MESSAGE'				=> "Item approved.",
	'REJECT_ITEM_TITLE'					=> "Reject Item",
	'REJECT_ITEM_MESSAGE'				=> "Item rejected.",
	'CREATE_QUOTATION_TITLE' 			=> ":NO Quotation created.",
	'CREATE_QUOTATION_MESSAGE' 			=> ":NO Quotation created.",

	'CLOSE_PO_MSG_WITH_ITEM' 			=> "Are you sure want to close PO? You have pending some items.",
	'CLOSE_PO_MSG' 						=> "Are you sure want to close PO?",

	'EXPENSE_CREATE' 					=> "Expense Submitted successfully!!!",
	'EXPENSE_LIST' 						=> "Expense List",
	'NEW_EXPENSE_TITLE'					=> "New Expense",
	'NEW_EXPENSE_MESSAGE'				=> "New Expense Generated",
	
];
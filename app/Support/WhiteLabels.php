<?php
/* Website Table Constants */

define("VENDOR_PO_DOCUMENT","vendor_po");
define("IMAGE","image");
define("COMPANY_USER_IMAGE","company_user");
define("PROFILE","profile");



/*
Use 	: Store comman name for throw out project
Author 	: Axay Shah
Date 	: 11 March 2022 
*/
define("PO","PO");
define("ITEM","Item");
define("VENDOR","Vendor");
define("REQUISITION","Requisition");
define("QUOTATION","Quotation");
define("INVOICE","Invoice");
define("NOTIFICATION","Notification");

/*
Level Of User
*/
define('CREATER',1);
define('CHECKER',2);
define('VERIFIER',3);
define('APPROVER',4);

########## Notification Array Redirect ###########
define('REQUISITION_REDIRECT_NOTIFICATION',array('2','3'));
define('QUOTATION_REDIRECT_NOTIFICATION',array('13'));
define('PO_REDIRECT_NOTIFICATION',array('5','8','14','15','16','17','18'));
define('INVOICE_REDIRECT_NOTIFICATION',array('4','9','21'));
define('VENDOR_REDIRECT_NOTIFICATION',array('12','19'));
define('ITEM_REDIRECT_NOTIFICATION',array('1'));
########## Notification Array Redirect ###########

########## NRMPL STAMP & SIGN ##############
define('NRMPL_STAMP_SIGN', '');

########## NRMPL STAMP & SIGN ##############
define("DOWNLOAD_APP_URL","https://tinyurl.com/2s3f7j7h");
define("REQUISITION_PATH","requisition");
define("QUOTATION_PATH","quotation");
define("PO_MATERIAL_PATH","po/material");
define("PAYMENT_SHEET_PATH","payment");
define("ANTI_BRIBERY_POLICY_TITLE",'Anti Bribery Policy');
define("ANTI_MONEY_LAUNDERING_POLICY_TITLE",'Anti Money Laundering Policy');

define("ANTI_BRIBERY_POLICY",'storage/pdf/AntiBriberyPolicy.pdf');
define("ANTI_MONEY_LAUNDERING_POLICY",'storage/pdf/AntiMoneyLaunderingPolicy.pdf');


#################### NET SUIT #####################


define("NETSUITE_URL",'https://7024172.restlets.api.netsuite.com/app/site/hosting/restlet.nl');
define("NETSUITE_ACCOUNT",'7024172');
######### NEW credential Shivanand ############
define("NETSUITE_CONSUMER_KEY",'3646b083278380d32942f01a2dc509f8469b13af729dd155871847004317bc02');
define("NETSUITE_CONSUMER_SECRET",'7b22f0dec5cba9d142d8993ff359c456461e16a9d39eec50a926d57977ce1d00');
define("NETSUITE_TOKEN_ID",'b9687065dc72b9697e4056f8ac43ccfe3a3bbe5c10ed49038dcf226a14366425');
define("NETSUITE_TOKEN_SECRET",'9aa53dc5f1916c3771a2b7a65869855444e361e8e48fa22ec894536258adacf2');
######### NEW credential Shivanand ############

define("VENDOR_API_SCRIPT",'6');
define("ITEM_API_SCRIPT",'129');
define("CUSTOMER_API_SCRIPT",'128');
define("DRIVER_API_SCRIPT",'130');
define("STOCK_API_SCRIPT",'127');
define("DEPLOY",'1');
/* NOTE IN PURCHASE ITEM WE ARE SENDING EXPENCE ACCOUNT ID 58 IN ASSETACCOUNT PARAMETER 
IN SALES SEND INCOME ACCOUNT ID 514 SEND IN ASSET ACCOUNT PARAMETER */
define("SALES_ASSET_ACCOUNT",'514');
define("SALES_COGS_ACCOUNT",'113');
define("PURCHASE_ASSET_ACCOUNT",'58');
define("PURCHASE_COGS_ACCOUNT",'113');

define('PATH_SERVICE_INVOICE','invoice');
define("NEPRA_LOGO",'assets/images/logo/nepra.png');
#################### NET SUIT #####################
define("LR_PO_STATUS_UPDATE_URL",'https://v2-api.letsrecycle.co.in/web/v1/transporter/UpdatePOStatusFromBAMS');
define("LR_PO_LOGIN_URL",'https://v2-api.letsrecycle.co.in/mobile/v1/user/bams/login');
define("LR_PO_GET_DISPATCH_URL","https://v2-api.letsrecycle.co.in/web/v1/sales/get-dispatch-by-po");
define("YOUTUBE_LINK",'https://youtu.be/JXP4wBbHQPQ');
define("VENDOR_TRAINING_DOC_NAME",'VendorTrainingModule-BAMS.pdf');
define("VENDOR_TRINING_QUOTATION_DOC",'SubmitQuotation(ThroughBAMSWebsite)-BAMS.pdf');
define("VENDOR_TRINING_PO_ACKNOWLADGEMENT_DOC",'POAcknowledge-BAMS.pdf');
define("VENDOR_TRINING_INVOICE_UPLOAD_DOC",'InvoiceUpload-BAMS.pdf');
define("VIDEO_LINK",'BAMS_LIVE.mp4');
define("TRANSPORTER_PO_TO_INVOICE",'Transporter_PO_to_Invoice.pdf');

########## ONS RELETED CONSTANT ############

define("TRADE_PAYBLE","132000- trade payable");
define("EPR_WASTE_MANAGEMENT_SERVICES","330");
define("EPR_PROCUREMENT_SERVICES","331");
define("EPR_PRODUCT_UOM",8003);
 define("MAIN_LOGO", 'assets/images/logo/logo.png');



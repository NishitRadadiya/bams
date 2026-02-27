<?php
/*
	author  : KANAIYALAL CHENVA
	date    : 18-01-2022
*/
define("BRAND_NAME_SHORT_NAME","NRMPL");
define('MASTER_REF_NO','1234567899');
define('APP_MASTER_PASSWORD','351ULhwZOUVkCtug');
define('MASTER_OTP','336803');
define("ADMIN_PANEL_URL_PREFIX", 'admin');
define('COMPANY_PANEL_URL_PREFIX','company');
define('VENDOR_PANEL_URL_PREFIX','vendor');
define('LIST_DATE_FORMAT','Y-m-d H:i A');
define('LIST_DATE_FORMAT_API','Y-m-d H:i:s');

# NEW SMS GETWAY #
define('SMS_GATWAY_URL_ICLOUD','http://msg.icloudsms.com/rest/services/sendSMS/sendGroupSms?AUTH_KEY=[SMS_AUTH_KEY]&message=[MESSAGE]&senderId=[SMS_SENDER_ID]&routeId=[SMS_ROUTE_ID]&mobileNos=[MOBILE]&smsContentType=[SMS_CONTENT_TYPE]&entityid=[SMS_ENTITY_ID]&tmid=[SMS_TMID]&templateid=[SMS_TEMPLATE_ID]');
define('SMS_AUTH_KEY','4af71dbaa9434abed61f5d20d3c62cc0');
define('SMS_ENTITY_ID','1201159219789961620');
define('SMS_TMID','1102431460000014839');
define('SMS_SENDER_ID','NEPRAA');
define('SMS_ROUTE_ID','1');
define('SMS_CONTENT_TYPE','english');
define('SMS_TEMPLATE_VERIFICATION_OTP','1207160404230361309');
define('SMS_ALLOW_ACTION_FLAG',true);
define('SMS_ON',true);

# SMS for OTP #

define('SMS_GATWAY_URL_ICLOUD_V2','http://msg.icloudsms.com/rest/services/sendSMS/sendGroupSms?AUTH_KEY=[SMS_AUTH_KEY_V2]&message=[MESSAGE]&senderId=[SMS_SENDER_ID_V2]&routeId=[SMS_ROUTE_ID]&mobileNos=[MOBILE]&smsContentType=[SMS_CONTENT_TYPE]&entityid=[SMS_ENTITY_ID_V2]&tmid=[SMS_TMID_V2]&templateid=[SMS_TEMPLATE_ID]');

define('SMS_AUTH_KEY_V2','4af71dbaa9434abed61f5d20d3c62cc0');
define('SMS_ENTITY_ID_V2','1201159219789961620');
define('SMS_TMID_V2','1102431460000014839');
define('SMS_SENDER_ID_V2','RECYCL');
define('SMS_TEMPLATE_VERIFICATION_OTP_V2','1207165942698000789');

# NEW SMS GETWAY #

/* Request Code */
define('CODE_SUCCESS',200);
define('CODE_UNAUTHORISED',401);
define('NOT_FOUND',401);
define('UNAUTHENTICATED',401);
define('CODE_UNAUTHORISED_2',403);
define('CODE_TOKEN_NOT_CREATED',500);
define('INTERNAL_SERVER_ERROR',500);
define('SUCCESS',200);
define('BETWEEN_7TO15DAY_OTP_ERROR',402);
define('ERROR_STATUS',201);
define('VALIDATION_ERROR',422);
define('PERMISSION_ACCESS_CODE', 200);
define('USER_NOT_FOUND_ERROR', 203);
define('PERMISSION_UNAUTHORIZED_CODE', 403);
/* Data Table */
define('PAGE_NUMBER_ATTR',10);
define('PAGE_NUMBER',10);
define('LIMIT_PAGE',15);

define('NOIMG','assets\images\icons\file-icons\doc.png');


/* DATATABLE NAME  */
define('RD_BAMS_LOGIN_DETAILS','bams_login_details');

/* GUARD DEFINE */
define('ADMIN_GUARD_WEB','admin-web');
define('ADMIN_GUARD_API','admin');
define('COMPANY_GUARD_WEB','company-web');
define('COMPANY_GUARD_API','company-api');
define('VENDOR_GUARD_API','vendor-api');
define('VENDOR_GUARD_WEB','vendor-web');

########## MASTER CODES ############

define('MASTER_CODES_COMPANY','COMPANY');
define('MASTER_CODES_VENDOR','VENDOR');
define('MASTER_CODES_PO','PO');
define('MASTER_CODES_INVOICE','INVOICE');
define('MASTER_CODES_REQUISITION','REQUISITION');
define('MASTER_CODES_QUOTATION','QUOTATION');
define('MASTER_CODES_TEMP_PO','TEMP_PO');
define('MASTER_CODES_GRN','GRN');
define('MASTER_CODES_ONS','VENDOR_ONS');
define('MASTER_CODES_EXP','EXPENSE');
########## MASTER CODES ############

/* MESSAGE CODE */
define("UNAUTHORIZED_ACCESS_MESSAGE","You are not authorized to access this page.");

########## PARAMETER ############
define('ACCOUNT_TYPE_PARAMETER',2);
define('MSME_TYPE_PARAMETER',3);
define('COST_TYPE_PARAMETER',4);
define('PAYMENT_TERMS_PARAMETER',5);
define('ADVANCE_TYPE_PARAMETER',6);
define('CONTACT_TYPE_PARAMETER',7);
define('UOM_PARAMETER',8);
define('QUOTATION_EXPIRY_DAYS_PARAMETER',9);
define('ONS_CATEGORY',10);
define('EXPENSE_TYPE_CATEGORY',11);
define('VENDOR_REJECTION_REASON',12);
define('BUSINESS_SEGMENT',13);
define('CURRENCY_PARAMETER',14);
define('PAYMENT_METHOD',15);
define('DEFAULT_CURRENCY',14001);
define('CAPEX_PARAMETER',4001);
define('OPEX_PARAMETER',4002);
define('ALL_PARAMETER',4003);
define('PERCENTAGE_PARAMETER',6001);
define('AMOUNT_PARAMETER',6002);
define('KG_PARAMETER',8001);
define('PIECE_PARAMETER',8002);
########## PARAMETER ############
########## MOBILE APPLICATION VERSION ############
########## ANDROID ############
// define('ANDROID_APP_VERSION',array('1.0','1.1'));
define('ANDROID_APP_VERSION',array('1.3'));
####### iOS APP ########
// define('IOS_APP_VERSION',array('1.0','1.1'));
define('IOS_APP_VERSION',array('1.2','1.3'));
####### iOS APP ########
########## MOBILE APPLICATION VERSION ############
########## MOBILE DEVICE TYPE ##############
define("ANDROID_DEVICE_TYPE",0);
define("IOS_DEVICE_TYPE",1);
define("ANDROID_TYPE",'ANDROID');
define("iOS_TYPE",'IOS');
########## MOBILE DEVICE TYPE ##############
########## USER TYPE ##############
define('COMPANY_USER',0);
define('VENDOR_USER',1);
########## USER TYPE ##############
define('Inactive',0);
define('Active',1);
define('IS_APPROVE',1);
define('IS_NOT_APPROVE',0);
define('ADD_MINUTES',10);
define("VENDOR_TYPE",2);
define("COMPANY_USER_TYPE",1);
define('IS_INVOICE_MAKE',1);
define('DECIMAL_LIMIT_VALUE',"999999999.99");
define("SECRET_ENC_KEY","9XTMgu0h0R14lm8vO2cQYG8SFMe4A50j");
define("PO_IMAGE_FORMAT",array('jpeg', 'png', 'jpg', 'pdf', 'xlsx', 'xls', 'doc', 'docx', 'pptx', 'ppt'));

########## VENDOR DASHBOARD FLAG ##############
define('VENDOR_PO_LIST',true);
define('VENDOR_INVOICE_LIST',true);
define('VENDOR_PAYMENT_LIST',false);
define('VENDOR_ITEM_LIST',false);
define('VENDOR_REQUISITION_LIST',true);
define('VENDOR_QUOTATION_LIST',true);
define('VENDOR_BRANCH_LIST',true);
define('VENDOR_INVOICE_ADD',true);
define('LEDGER_REPORT_LIST',true);
define('VENDOR_BANK_LIST',true);
########## ITEM Edit FLAG ##############
define('ITEM_EDIT_FLAG',false);
########## ITEM Edit FLAG ##############

########## VENDOR DASHBOARD FLAG ##############

########## IOS NOTIFICATION DATA ##############
define("IOS_NOTIFICATION_AUTH_KEY_ID","7HUGLF3754");
define("IOS_NOTIFICATION_TEAM_ID","XJ9AZ4XASM");
define('IOS_NOTIFICATION_BAMS_BUNDLE_ID',"com.nrmpl.bams");
########## IOS NOTIFICATION DATA ##############

########## GST DATA ##############
define('CGST',14);
define('SGST',14);
define('IGST',28);
define('VAT',100);
define('GST_MAX_PERCENT',28);
define('GST_HALF_PERCENT',14);
########## GST DATA ##############

########## APPROVAL STATUS ARRAY ##############
define("APPROVAL_STATUS_ARRAY",array(""=>"SELECT","0"=>"Pending","1"=>"Approved","2"=>"Rejected"));
define("COMMON_STATUS_ARRAY",array(""=>"SELECT","0"=>"Pending","4"=>"Checked","5"=>"Verified","1"=>"Approved","2"=>"Rejected"));
define("PO_STATUS_ARRAY",array(""=>"SELECT","0"=>"Pending","4"=>"Checked","5"=>"Verified","1"=>"Approved","2"=>"Rejected", "3"=>"Closed", "6"=>"Expired","7"=>"Extended","8"=>"Completed"));


define("PO_STATUS_ARRAY_MODIFIED",array(
		array('para_id' => 1, 'para_value' => "Action For Me","req_para_name"=>"action_by_me"),
		array('para_id' => "-1",'para_value' => "ALL","req_para_name"=>"is_approval"),
		array('para_id' => 0, 'para_value' => "Pending","req_para_name"=>"is_approval"),
		array('para_id' => 4, 'para_value' => "Checked","req_para_name"=>"is_approval"),
		array('para_id' => 5, 'para_value' => "Verified","req_para_name"=>"is_approval"),
		array('para_id' => 1, 'para_value' => "Approved","req_para_name"=>"is_approval"),
		array('para_id' => 2, 'para_value' => "Rejected","req_para_name"=>"is_approval"),
		array('para_id' => 3, 'para_value' => "Closed","req_para_name"=>"is_approval"),
		array('para_id' => 6, 'para_value' => "Expired","req_para_name"=>"is_approval"),
		array('para_id' => 7, 'para_value' => "Extended","req_para_name"=>"is_approval"),
		array('para_id' => 8, 'para_value' => "Completed","req_para_name"=>"is_approval")
	)
);

define("INVOICE_STATUS_ARRAY_MODIFIED",array(
		array('para_id' => 1, 'para_value' => "Action For Me","req_para_name"=>"action_by_me"),
		array('para_id' => "-1",'para_value' => "ALL","req_para_name"=>"is_approval"),
		array('para_id' => 0, 'para_value' => "Pending","req_para_name"=>"is_approval"),
		array('para_id' => 4, 'para_value' => "Checked","req_para_name"=>"is_approval"),
		array('para_id' => 5, 'para_value' => "Verified","req_para_name"=>"is_approval"),
		array('para_id' => 1, 'para_value' => "Approved","req_para_name"=>"is_approval"),
		array('para_id' => 2, 'para_value' => "Rejected","req_para_name"=>"is_approval"))
	
);


define("RECORD_STATUS_ARRAY",array(""=>"SELECT","0"=>"In-Active","1"=>"Active"));
define("DATE_FILTER_ARRAY",array(""=>"SELECT","1"=>"Generated On","2"=>"Checked On","3"=>"Verified On","4"=>"Approved On"));
define("ACTIVE_STATUS_ARRAY",array(""=>"SELECT","1"=>"Active","2"=>"In-Active"));
define("HEAD_OFFICE_STATUS_ARRAY",array(""=>"SELECT","1"=>"Yes","0"=>"No"));
define("YES_NO_STATUS_ARRAY",array(""=>"SELECT","1"=>"Yes","0"=>"No"));
define("REFERENCE_STATUS_ARRAY",array(""=>"SELECT","1"=>"Used","0"=>"Not Used"));
########## APPROVAL STATUS ARRAY ##############

define('GLOBAL_SEARCH_START_TIME',' 00:00:00');
define('GLOBAL_SEARCH_END_TIME',' 23:59:59');

########## CLOSED PO FLAG ##############
define('CREATE_CLOSE_FLAG',true);
########## CLOSED PO FLAG ##############

########## NOTIFICATION FLAG FOR PROJECT ##############
define('NCA_PROJECT_TYPE',1);
define('BAMS_PROJECT_TYPE',2);
########## NOTIFICATION FLAG FOR PROJECT ##############

define('HSN_CODE_LIMIT',20);

########### Vendor branch verification #################
define('VENDOR_BRANCH_VERIFY_FLAG',false);
define('VENDOR_BRANCH_IS_HEAD_QTR',1);
define('VENDOR_BRANCH_IS_VERIFIED',1);
########### Vendor branch verification #################

########## Application Url ##############

define('IOS_URL','https://apps.apple.com/in/app/nepra-bams/id1619499044');
// define('ANDROID_URL','https://play.google.com/store/apps/details?id=com.bams.nepra');
define('ANDROID_URL','https://play.google.com/store/apps/details?id=com.bams.nrmpl');

########## Application Url ##############

############### Exeption Mails ##################
define("EXCEPTION_EMAILS",['raj.brahmbhatt@nrmpl.com', 'jaimin.parikh@nrmpl.com']);

########## Organisation Type ##############
define('PRIVATE_LIMITED_ORG_TYPE',2);
define('LIMITED_ORG_TYPE',3);
define('NGO_TRUST_ORG_TYPE',10);
define('CIN_DISPLAY_ORG_TYPE',[PRIVATE_LIMITED_ORG_TYPE,LIMITED_ORG_TYPE]);
########## Organisation Type ##############

########## SMS TEMPLATE ##############
define('VENDOR_REGISTER','1207165466492693599');
define('VENDOR_REGISTER_FAIL','1207165466497291689');
define('REGISTRATION_AND_APPROVAL','1207165466471506811');
define('RAISING_PO','1207165466497291689');
define('SUBMISSION_OF_QUOTATION','1207165466476615339');
define('ACCEPTANCE_PO_BY_PARTNER','1207165466487993627');
define('APPROVAL_OF_REQUISITION','1207165466481750747');
define('BOOKING_INVOICE','1207165337661551657');
define('REJECT_INVOICE','1207166183901693490');
define('PAYMENT_OF_INVOICE','1207165337671475656');
########## SMS TEMPLATE ##############
// define('CAPEX_USER_ID','873');
define('CAPEX_USER_ID','1017');
define("PO_REJECTED_STATUS",2);
define("PO_CLOSED_STATUS",3);

########## DIRECT APPROVAL FLAG ############
define("DIRECT_APPROVAL",1);
define("DIRECT_INVOICE",1);

define("VERIFY_VENDOR_STATUS",3);
define("APPROVE_VENDOR_STATUS",1);
define("REJECT_VENDOR_STATUS",2);

define("TWO_LEVEL_VENDOR_CAN_APPROVED_BY_CODE",array('NRMPL0001'));

define("TWO_LEVEL_VENDOR_CAN_APPROVED_BY_ID",array(848));
define("DISCOUNT_FLAG",0);
########## INVOICE ACCOUNTING  ############
define("INVOICE_ACCOUNTING_ID",2025);
define("OPEX_GRN",0);
define("TRANSPORTER_ITEM_UNIT",8007);
define("TRANSPORTER_ITEM","Transporter cost");
define("TRANSPORTER_HSNCODE",996791);
define("TRANSPORTER_RCM_HSNCODE",996791);
define("TRANSPORTER_HSN_CODE_NEW_REGIME",996794);
define("TRANSPORTER_HSN_CODE_NEW_REGIME_APPLICABLE_FROM","2025-09-25");
define("PAYMENT_DAY",'Thursday');
define("VENDOR_APPROVERS_EMAIL",array('rakshit.chopra@nrmpl.com'));
define("MSME_ALLOW_PAYMENT",array(5009,5008,5001,5003,5002,5010,5012));
define("SPECIAL_APPROVAL_PO_COLOR_CODE","#f0ecff");
define("SPECIAL_APPROVAL_PO_COLOR_DISPLAY_FOR_STATUS",array(0,4,5));
######## PAYMENT STATUS ###########
define("PAYMENT_PAID",1);
define("PAYMENT_FAILED",2);
define("PAYMENT_PARTIAL_PAID",3);
define("PAYMENT_PENDING",0);
####### INVOICE STATUS RELETED CONSTANT ############
define("INVOICE_REJECT_STATUS",2);
define("USER_ACTIVITY_MATRIX_PO",1);
define("USER_ACTIVITY_MATRIX_INVOICE",2);
define("USER_ACTION_BY_ME_YES",1);
define("USER_ACTION_BY_ME_NO",2);
define("PO_EXTENDED_DAYS",60);
define("HO_EMPTY_NAME","HO Verification");
define("ACCOUNTING_EMPTY_NAME","Accounting");
define("FINANCIAL_YEAR_START_DATE",date("Y")."-04-01");
define("FINANCIAL_YEAR_END_DATE",date('Y', strtotime('+1 year'))."-03-31");
define("DEACTIVATE_LAST_FINANCIAL_YEAR_INVOICE",false);
define("USER_SINGLE_LOGIN",false);
define("USER_7DAYS_LOGIN",false);
define("VENDOR_TDS_DEDUCTION",true);
define("TAT_FILTER_ARRAY",array(""=>"SELECT","1"=>"Approved Date","2"=>"Accounting Date","3"=>"Payment Date","4"=>"Invoice Date"));
define("PO_HO_VERIFICATION",true);
define("IS_DUPLICATE_INVOICE_ALLOW",false);
define("PER_TONNE_ACTUAL_CAPACITY",105501);
define("PER_TONNE_AT_VHICLE_CAPACITY",105502);
define("FIX_TRANSPORTATION_COST_PER_TRIP",105503);
define("TRANSPORTER_INVOICE_QTY_EDITABLE",false);
define("MSME_INVOICE_DATE_ALLOW","10 days");
define("MSME_REJECTION_ALLOW","12 days");
define("MSME_ACCOUNTING_REJECTION_ALLOW","5 days");
define("MSME_ACCOUNTING_REJECTION_ALLOW_ADMIN","30 days");
define("OTP_TIMER",'1:01');
define("DISPATCH_MIN_DATE",date('Y-m-d H:i:s',strtotime('2023-05-12')));
define("DIRECT_INVOICE_VALIDATION_DATE",date('Y-m-d',strtotime('2024-10-10')));

############ Constant file Backup ##################
define("BASEURL","https://bams.nepra.co.in/");
define("ADMIN_PREFIX","masteradmin/");
define("ADMINURL",BASEURL.ADMIN_PREFIX);
define('LIST_DATETIME_FORMAT', 'd-m-Y H:i');
define('DATE_FORMAT_WITH_MONTH', 'M d');
define('TIME_FORMAT_WITH_DAY', 'D h:i A');
define('DATE_FORMAT_DAY', 'd');
define('DATE_FORMAT_MONTH', 'M');
define('LIST_TIME_FORMAT', 'H:i');
define('PER_PER_RECORD', 10);
define("DEFAULT_LAT","23.8684368");
define("DEFAULT_LNG","72.512969");
define("DOCUMENT_CLOSE_ID",3001);
define("PARA_DEPARTMENT_TYPE_ID",2);
define("PARA_DESIGNATION_TYPE_ID",3);
define('RDADMIN_TBL_USER',"adminuser");
define('RDADMIN_TBL_USERRIGHTS',"adminuserrights");
define('RDADMIN_TBL_TRNSACTION',"admintransaction");
define('RDADMIN_TBL_TRNGROUPS',"admintrngroups");
define('RDADMIN_TBL_ACTION',"adminaction");
define('RDADMIN_TBL_ADMINLOG',"adminlog");
define('RDADMIN_TBL_IP',"adminip");
define('RDADMIN_TBL_USERTYPES',"groupmaster");
define('RDADMIN_ADMIN_USERID',"adminuserid");
define('RDADMIN_USERRIGHTS_USERID',"adminuserid");
define('RDADMIN_LOG_USERID',"adminuserid");
define('RDADMIN_TBL_PARAMETER',"parameter");
define('RDADMIN_TBL_LOGACTION',"log_action");
define('RDADMIN_TBL_LOGS',"log");
define('RDADMIN_TBL_MEDIA',"media");
define('RDADMIN_TBL_DOCUMENTS',"documents");
define('RDADMIN_TBL_DOCUMENT_HISTORY',"document_history");
define('RDADMIN_TBL_REDEEM_PRODUCTS',"redeem_products");
define("GMAP_KEY","AIzaSyAYFZdIjKr1xcg3WoZAibmU_93JeJr7Bvg");
define("NO_RECORDS_FOUND","NO RECORDS FOUND !!!");

define("MSME_ICON",'assets/images/icons/msme.png');
define("TOTAL_FILE_SIZE_EXPENSE",50000000);

/*================Regional Segment=================*/
define("DOMESTIC",1);
define("INTERNATIONAL",2);

define("COMPANY_MAINTANENCE_ARRAY",
	array("vendorRegister"=>0,"GeneratePO"=>0,"AddItem"=>0,"POApproval"=>0,"Invoice"=>0,"Payment"=>0,"VendorApproval"=>0,"ItemApproval"=>0,"Requisition"=>0,"RequisitionList"=>0,"RequisitionApprove"=>0,"QuotationList"=>0,"GenerateReferenceNo"=>0,"PettycashList"=>0,"PettycashCreate"=>0,"LRBAMSLedgerReport"=>0
	)
);
define("VENDOR_MAINTANENCE_ARRAY",
	array("poDisplay"=>0,"invoiceList"=>0,"itemList"=>0,"requisitionList"=>0,"quotationList"=>0,"branchList"=>0,"invoiceAdd"=>0,"GenerateInvoice" => 0,"ledgerList" => 0,"paymentList" => 0,"bankList" => 0
	)
);
define("COMPANY_PAN_ARRAY_NET_SUIT",array("C","F","T"));
/*================BANK STATUS=================*/
define("BANK_ACTIVE",1);
define("BANK_DEACTIVE",0);
/*================BRANCH STATUS=================*/
define("REJECT_BRANCH_STATUS",2);
define('VENDOR_BRANCH_ACTIVE_INACTIVE',false);

define("AMOUNT_FILTER_ARRAY",array(""=>"SELECT",">"=>"Greater Than","<"=>"Less Than","="=>"Equal To",">=" => "Greater Than Equal","<=" => "Less Than Equal"));
define('EPR_EXCUTION',13008);

/*================GST Verification=================*/
define("SETU_GST_VERIFY",false);
/*=================================================*/

/**==================PARA STATUS MASTER ID================*/
define("PARA_PROJECT_CATEGORY_PARA_ID",16);
define("PARA_STATUS_PARA_ID",17);
define("PARA_STATUS_ACTIVE_ID",1701);
define("PARA_STATUS_INACTIVE_ID",1702);
/**==================PARA STATUS MASTER ID================*/
define("DIRECT_INVOICE_RESTRICTED_VENDOR",array(2759,3636,2078,3633,3293,3552,3553,2112,2807,1918,3621,3341,2079,2073,3111,2864,2823,2104,1952,2629,3647,2107,2097,3563,3553,2112,2249,3495,2731,2999,2690,48,2113,2986,3341,2607,2928,1862,2209,3400,3274));
define("INVOICE_GENERATE_DAYS_LIMIT",30); // Added By Raj

/**
 * Added key constant for company settings for dynamic panel
 */
define("PRIMARY_COLOR",'primary-color');

/** USED FOR DUAL ACTION ISSUE */
define("EXCLUDE_INVICE_IDS",array(23127,23043));
/** USED FOR DUAL ACTION ISSUE */
<?php
use Modules\Company\Entities\CompanyUserBranchMap;
use Modules\Admin\Entities\CompanyBranch;

function LeadingZero($value, $size = 5,$position=STR_PAD_LEFT)
{
	return str_pad($value, $size, '0', $position);
}

function sendResponse($data, $message,$url=null, $code = CODE_SUCCESS)
{
	$response = [	'status' 	=> true,
					'type'  	=> 'success',
					'code' 		=> $code,
					'msg' 		=> $message,
					'data'    	=> $data];
	if(!empty($url)) {
		$response = ['status' 	=> true,
					'type'  	=> 'success',
					'code' 		=> $code,
					'msg' 		=> $message,
					'data'    	=> $data,
					'url'		=> $url];
	}
	return response()->json($response, $code);
}

function sendError($error, $errorMessages = [], $code = CODE_UNAUTHORISED)
{
	$response = ['status' => false,'type'=>'error','code'=>$code,'msg'=>$error,'data'=>''];
	if (!empty($errorMessages)) {
		$response['errors'] = $errorMessages;
	}
	return response()->json($response, $code);
}

function getUserIp()
{
	$ipaddress = '';
	if (isset($_SERVER['HTTP_CLIENT_IP'])) {
		$ipaddress = $_SERVER['HTTP_CLIENT_IP'];
	} else if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
		$ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
	} else if (isset($_SERVER['HTTP_X_FORWARDED'])) {
		$ipaddress = $_SERVER['HTTP_X_FORWARDED'];
	} else if (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
		$ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
	} else if (isset($_SERVER['HTTP_FORWARDED'])) {
		$ipaddress = $_SERVER['HTTP_FORWARDED'];
	} else if (isset($_SERVER['REMOTE_ADDR'])) {
		$ipaddress = $_SERVER['REMOTE_ADDR'];
	} else {
		$ipaddress = 'UNKNOWN';
	}
	return $ipaddress;
}

function prd($data)
{
	// echo "<pre>";
	// print_r($data);
	// exit;
}

function encode($id, $key="")
{
	$len            = 10;
	$md5_key        = (!empty($key)?md5($key):md5(SECRET_ENC_KEY));
	$len_jobid      = 16;
	$sub_md5key1    = substr($md5_key, 0, $len);
	$sub_md5key2    = substr($md5_key, $len);
	return $sub_md5key1.$id.$sub_md5key2;
}

function decode($encodeid,$vauletype='integer')
{
	$strRet = "";
	$len = 10;
	$sub_md5key1 = substr($encodeid, 0, $len);
	$sub_md5key2 = substr($encodeid, -1*(32-$len));
	$strRet = str_replace(array($sub_md5key1, $sub_md5key2), '', $encodeid);
	if($vauletype=='integer')
		$strRet = (int) $strRet;
	else
		$strRet = $strRet;

	return $strRet;
}

// to generate random string
function getRandomString($len = 30) {
	$chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";

	//$chars = "0123456789";
	$r_str = "";
	for ($i = 0; $i < $len; $i++)
		$r_str .= substr($chars, rand(0, strlen($chars)), 1);

	if (strlen($r_str) != $len) {
		$r_str .= getRandomString($len - strlen($r_str));
	}

	return $r_str;
}

function getIndianCurrency(float $number,$currency='Rupees')
{
	$decimal = round($number - ($no = floor($number)), 2) * 100;
	$hundred = null;
	$digits_length = strlen($no);
	$i = 0;
	$str = array();
	$words = array(0 => '', 1 => 'one', 2 => 'two',
		3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six',
		7 => 'seven', 8 => 'eight', 9 => 'nine',
		10 => 'ten', 11 => 'eleven', 12 => 'twelve',
		13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
		16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen',
		19 => 'nineteen', 20 => 'twenty', 30 => 'thirty',
		40 => 'forty', 50 => 'fifty', 60 => 'sixty',
		70 => 'seventy', 80 => 'eighty', 90 => 'ninety');
	$digits = array('', 'hundred','thousand','lakh', 'crore');
	while( $i < $digits_length ) {
		$divider = ($i == 2) ? 10 : 100;
		$number = floor($no % $divider);
		$no = floor($no / $divider);
		$i += $divider == 10 ? 1 : 2;
		if ($number) {
			$plural = (($counter = count($str)) && $number > 9) ? '' : null;
			$hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
			$str [] = ($number < 21) ? $words[$number].' '. $digits[$counter]. $plural.' '.$hundred:$words[floor($number / 10) * 10].' '.$words[$number % 10]. ' '.$digits[$counter].$plural.' '.$hundred;
		} else $str[] = null;
	}
	$Rupees = implode('', array_reverse($str));
	$andVar = (!empty($Rupees)) ? " And " : " ";
	$paise = '';
	if($currency == "INR"){
		$paise 	= ($decimal > 0) ? $andVar. ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
		$currency = 'Rupees';
	}
	$final 	= ($Rupees ? $Rupees . ''.$currency : '') . $paise;
	return ucwords(strtolower($final))." Only";
}

function dateFormat($date, $format = '', $withTime = false)
{
	if ($date == "-0001-11-30 00:00:00" || $date == "0000-00-00 00:00:00" || $date == "0000-00-00" || $date == "0000-00-00 00:00:00000000" || $date == "" || is_null($date)) {
		return '-';
	}
	$temp = '';
	if ($withTime) {
		$temp = ' H:i a';
	}
	if ($format == '') {
		return date(env('APP_DATE_FORMAT', 'Y-m-d') . $temp, strtotime($date));
	} else {
		return date($format, strtotime($date));
	}
}

function GetApprovalStatusDropDown($Selected="")
{
	foreach (APPROVAL_STATUS_ARRAY as $optvalue => $opttext) {
		$selected = ($Selected == $optvalue)?" selected":"";
		echo "<option value=\"".$optvalue."\" $selected>".$opttext."</option>";
	}
}

function GetPOApprovalStatusDropDown($Selected="")
{
	foreach (PO_STATUS_ARRAY as $optvalue => $opttext) {
		$selected = ($Selected == $optvalue)?" selected":"";
		echo "<option value=\"".$optvalue."\" $selected>".$opttext."</option>";
	}
}
function GetInvoiceApprovalStatusDropDown($Selected="")
{
	foreach (COMMON_STATUS_ARRAY as $optvalue => $opttext) {
		$selected = ($Selected == $optvalue)?" selected":"";
		echo "<option value=\"".$optvalue."\" $selected>".$opttext."</option>";
	}
}

function GetRecordStatusDropDown($Selected="")
{
	foreach (RECORD_STATUS_ARRAY as $optvalue => $opttext) {
		$selected = ($Selected == $optvalue)?" selected":"";
		echo "<option value=\"".$optvalue."\" $selected>".$opttext."</option>";
	}
}

function GetDateStatusDropDown($Selected="")
{
	foreach (DATE_FILTER_ARRAY as $optvalue => $opttext) {
		$selected = ($Selected == $optvalue)?" selected":"";
		echo "<option value=\"".$optvalue."\" $selected>".$opttext."</option>";
	}
}

function GetActiveStatusDropDown($Selected="")
{
	foreach (ACTIVE_STATUS_ARRAY as $optvalue => $opttext) {
		$selected = ($Selected == $optvalue)?" selected":"";
		echo "<option value=\"".$optvalue."\" $selected>".$opttext."</option>";
	}
}

function GetHeadOfficeStatusDropDown($Selected="")
{
	foreach (HEAD_OFFICE_STATUS_ARRAY as $optvalue => $opttext) {
		$selected = ($Selected == $optvalue)?" selected":"";
		echo "<option value=\"".$optvalue."\" $selected>".$opttext."</option>";
	}
}

function GetYesNoDropdown($Selected="")
{
	foreach (YES_NO_STATUS_ARRAY as $optvalue => $opttext) {
		$selected = ($Selected == $optvalue)?" selected":"";
		echo "<option value=\"".$optvalue."\" $selected>".$opttext."</option>";
	}
}

function getAllowedLocations($user_id)
{
	$userBranches 		= CompanyUserBranchMap::select(DB::raw("group_concat(branch_id) as allowed_branches"))->where('company_user_id',$user_id)->first();
	$allowed_branches 	= (isset($userBranches->allowed_branches) && !empty($userBranches->allowed_branches) ? explode(',', $userBranches->allowed_branches) : array());
	if(empty($allowed_branches) && count($allowed_branches) == 0){
		$userBranches 		= CompanyBranch::select(DB::raw("group_concat(id) as allowed_branches"))->first();
		$allowed_branches 	= (isset($userBranches->allowed_branches) && !empty($userBranches->allowed_branches) ? explode(',', $userBranches->allowed_branches) : array());
	}
	return $allowed_branches;
}

function getLocationsWithName($locations)
{
	$userBranches = CompanyBranch::select('id','ho_name')->whereIn('id',array_unique($locations))->get()->toArray();
	return $userBranches;
}

function checkIfImage($url)
{
	$supported_image 	= array('gif','jpg','jpeg','png');
	$src_file_name 		= basename($url);
	$ext 				= strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
	if (in_array($ext, $supported_image)) {
		return true;
	} else {
		return false;
	}
}
function getCurrentFinancialYear()
{
	$array 		= array();
	$YEAR = $START_YEAR = $END_YEAR	= date("Y");
	$MONTH 		= date("m");
	if($MONTH >= 4){
		$END_YEAR 		+= 1; 
	}else{
		$START_YEAR 	-= 1;
	}
	$START_DATE = $START_YEAR."-04-01";
	// $END_DATE 	= $END_YEAR."-03-31";
	$END_DATE 	= "2025-05-31";
	$array['start_date'] = $START_DATE;
	$array['end_date'] 	 = $END_DATE;
	return $array;  
}
function GetTatDateStatusDropDown($Selected="")
{
	foreach (TAT_FILTER_ARRAY as $optvalue => $opttext) {
		$selected = ($Selected == $optvalue)?" selected":"";
		echo "<option value=\"".$optvalue."\" $selected>".$opttext."</option>";
	}
}
function GetAmountFilterDropDown($Selected="")
{
	foreach (AMOUNT_FILTER_ARRAY as $optvalue => $opttext) {
		$selected = ($Selected == $optvalue)?" selected":"";
		echo "<option value=\"".$optvalue."\" $selected>".$opttext."</option>";
	}
}
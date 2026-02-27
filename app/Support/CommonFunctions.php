<?php
/************************************************************
* File Name : CommonFunctions.php                           *
* purpose   : common function file                          *
* @package  : admin                                         *
* @author   : Kalpak Prajapati                              *
* @since    : 06-03-2007                                    *
************************************************************/

use Illuminate\Support\Facades\Session;

use App\User;
use App\Models\AdminActionLog;
use App\Models\Logs;
use Modules\Admin\Entities\AdminLog;
use  Modules\Company\Entities\CompanyUserRights;
use  Modules\Admin\Entities\CompanyUser;
use  Modules\Company\Entities\VendorMaster;
use  Modules\Company\Entities\CompanyLog;

function GetLoginCompanyUserID() {
	return CompanyUser::GetLoginCompanyUserID();
}

function GetLoginCompanyUserName() {
	return CompanyUser::GetLoginCompanyUserName();
}

function GetLoginVendorUserID() {
	return VendorMaster::GetLoginVendorUserID();
}

function GetLoginVendorUserName() {
	return VendorMaster::GetLoginVendorUserName();
}

// function SaveAdminActionLog($LogID,$ActionID=0,$Remarks="") {
// 	$Remarks    = !empty($Remarks)?$Remarks." by ".GetLoginUserName():"-";
// 	$LogUserID  = GetLoginUserID();
// 	AdminActionLog::writeadminlog($LogUserID,$LogID,$ActionID,$Remarks);
// }

function SaveCompanyActionLog($LogID,$ActionID=0,$Remarks="",$Tbl_Name="",$User_Id=0,$User_Name="",$requestFrom="0",$requested_by="1") {
	$device = Request::header('x-device-type');
	if (in_array($device, ['ANDROID', 'IOS'])) {
		$requestFrom 	= 0;
	} else {
		$requestFrom 	= 1;
	}
	$Remarks    = !empty($Remarks)?$Remarks." by ".$User_Name:"-";
	CompanyLog::writelog($User_Id,$LogID,$ActionID,$requestFrom,$Remarks,$Tbl_Name,$requested_by);
}
function SaveAdminActionLog($LogID,$ActionID=0,$Remarks="",$Tbl_Name="",$User_Id=0,$User_Name="",$requestFrom="0") {
	$Remarks    = !empty($Remarks)?$Remarks." by ".$User_Name:"-";
	AdminLog::writelog($User_Id,$LogID,$ActionID,$requestFrom,$Remarks,$Tbl_Name);
}

function UserIdByUserType($user_type){
	$UserID = 0;
	if($user_type == COMPANY_USER_TYPE){
		$UserID = GetLoginCompanyUserID();
	} elseif($user_type == VENDOR_TYPE){
		$UserID = GetLoginVendorUserID();
	}
	return $UserID;
}

function UserNameByUserType($user_type){
	$UserID 	= 0;
	$UserName 	= "";
	if($user_type == COMPANY_USER_TYPE){
		$UserName = GetLoginCompanyUserName();
	} elseif($user_type == VENDOR_TYPE){
		$UserName = GetLoginVendorUserName();
	}
	return $UserName;
}

function CheckTransactionAccess($Transaction_ID)
{
	$AdminUserRight = Session::get("adminuserrights");
	if (isset($AdminUserRight[$Transaction_ID])) {
		return true;
	} else {
		session()->flash('warning',UNAUTHORIZED_ACCESS_MESSAGE);
		return redirect("/admin/dashboard");
	}
}

function ValidateTransactionAccess($Transaction_ID)
{
	$AdminUserRight = Session::get("adminuserrights");
	if (isset($AdminUserRight[$Transaction_ID])) {
		return PERMISSION_ACCESS_CODE;
	} else {
		return PERMISSION_UNAUTHORIZED_CODE;
	}
}

function ValidateCompanyTransactionAccess($Transaction_ID,$requestApi=false,$companyuserid=0,$group_id=0)
{
	if($requestApi){
		$CompanyUserRight = CompanyUserRights::getTrnPermission($companyuserid,$group_id);
	} else {
		$CompanyUserRight = Session::get("companyuserrights");
	}

	if (isset($CompanyUserRight) && in_array($Transaction_ID, $CompanyUserRight)) {
		return PERMISSION_ACCESS_CODE;
	} else {
		return PERMISSION_UNAUTHORIZED_CODE;
	}
}

function DBVarConv($var)
{
	if(is_array($var) || $var=='')
		return $var;
	else
		return addslashes(html_entity_decode(ReplaceSpecialChars($var)));
}

function HTMLVarConv($var)
{
	return stripslashes(htmlspecialchars(html_entity_decode($var)));
}
function pr($var)
{
	if (is_array($var)) {
		echo "<pre>";
		print_r($var);
		echo "</pre>";
	} else {
		print $var;
	}
}

function isValidEmail($email)
{
	/**
	 * Catching Common Errors When Entering in Email Addresses
	 * */
	$valid = preg_match("/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/i", $email);
	if ($valid)
	{
		$test1=strpos($email, "@");                                 //value must be >1
		$test2=strpos(substr($email,strpos($email,"@")), ".");      //value must be >1
		$test3=strlen($email);                                      //value must be >6
		$test4=substr_count ($email,"@");                           //value must be 1
		if ($test1<2 or $test2<2 or $test3<7 or $test4!=1)
		{
			$valid = false;
		}
		// check whether email is correct (advance checking)
		// extracts whatever is after "@" to variable $email_server
		$email_server=substr($email,strpos($email, "@")+1);
		// Check DNS records (0 => the server exists; 1=> the server does not exist)
		/** windows system is not supporting this function */
		if(defined("CONFIG_SERVER") && CONFIG_SERVER != "LOCAL")
		{
			if (checkdnsrr($email_server)!=1)
			{
				$valid = false;
			}
		}
	}
	return $valid;
}

function convertdate($formatteddt)
{
	$dtarr = explode("-",$formatteddt);
	$date = $dtarr[0];
	$monthtxt = $dtarr[1];
	$yrarr = explode(" ",$dtarr[2]);
	$year=$yrarr[0];
	$ampm = $yrarr[3];
	$timearr = explode(":",$yrarr[2]);
	$hour=$timearr[0];
	$min=$timearr[1];
	$second="00";
	if($monthtxt=='Jan') $month=1;
	if($monthtxt=='Feb') $month=2;
	if($monthtxt=='Mar') $month=3;
	if($monthtxt=='Apr') $month=4;
	if($monthtxt=='May') $month=5;
	if($monthtxt=='Jun') $month=6;
	if($monthtxt=='Jul') $month=7;
	if($monthtxt=='Aug') $month=8;
	if($monthtxt=='Sep') $month=9;
	if($monthtxt=='Oct') $month=10;
	if($monthtxt=='Nov') $month=11;
	if($monthtxt=='Dec') $month=12;

	if($ampm=="PM")
	{
		if($hour!="12") $hour = $hour+12;
		else $hour="00";
	}
	$findate = mktime($hour,$min,$second,$month,$date,$year);
	$findate=date("Y-m-d H:i:s",$findate);
	return $findate;
}

function URLget()
{
	$url="";
	foreach($_GET as $get => $getvalue) $url .= "&".$get."=".urlencode($getvalue);
	return $url;
}

function safeHTML($text)
{
	$text = stripslashes($text);
	$text = strip_tags($text, '<b><i><u><a>');
	$text = ereg_replace ("<a[^>]+href *= *([^ ]+)[^>]*>", "<a href=\\1>", $text);
	$text = ereg_replace ("<([b|i|u|input|textarea|img|table|tr|td|html|body])[^>]*>", "<\\1>", $text);
	return $text;
}

function escapeBadHTML($str)
{
	$allowed = "br|b|i|p|u|a";
	$str = preg_replace("/<              # match the open bracket
						  (             # begin gathering
						   (?!          # followed by anything except...
							 \/?        # maybe a slash...
							 ($allowed) # and one of the allowed chunks...
							 \b         # and a word boundary.
						   )            #
						   [^>]*        # and any of not-">"'s
						  )             # end gathering
						 >              # followed by the >
						/xis", "&lt;\\1&gt;", $str);
	return $str;
}

function br2nl($string)
{
	return str_replace("<br>", "\n", $string);
}

if (!function_exists("date_diff"))
{
	function date_diff($date1, $date2)
	{
		$s = strtotime($date2)-strtotime($date1);
		$d = intval($s/86400);
		return $d;
	}
}

function recursive_ls(&$listing, $directory, $count)
{
	$dummy = $count;
	if ($handle = opendir($directory))
	{
		while (false !== ($file = readdir($handle)))
		{
			if ($file=='.' || $file=='..') continue;
			else if ($h = @opendir($directory.$file."/"))
			{
				closedir($h);
				$count = -1;
				$listing["$file"] = array();
				recursive_ls($listing["$file"], $directory.$file."/", $count + 1);
			}
			else
			{
				if (substr($file, strlen($file)-3, 3)=="txt")
				{
					$listing[$dummy] = $file;
					$dummy = $dummy + 1;
				}
			}
		}
	}
	closedir($handle);
	return ($listing);
}


function mkshortstr($str,$lngth)
{
	$retstr=trim($str);
	if (strlen($retstr)>$lngth) $retstr=substr($retstr,0,$lngth)."...";
	return $retstr;
}

function empty_directory($dirname,$deldir=false)
{
	$FolderOrFile=array();
	if(is_dir($dirname)){
		$handle = opendir($dirname);
		while (false!==($FolderOrFile = readdir($handle)))
		{
			if($FolderOrFile != "." && $FolderOrFile != "..")
			{
				if(is_dir("$dirname/$FolderOrFile")){
					rmdir("$dirname/$FolderOrFile");
				} else{
					unlink("$dirname/$FolderOrFile");
				}
			}
		}
		closedir($handle);
		if($deldir) rmdir($dirname);
	}
}

/**
 * Wrapper Function for rand
 *
 * Revision required
 *
 * @todo If not required remove this function.
 * @param int $minval
 * @param int $maxval
 * @return int
 */
function GenerateRandormNumber($minval,$maxval)
{
	return rand($minval,$maxval);
}

function remove_chr_at_sten($str,$chr)
{
	while(true)
	{
		if (substr($str,0,1)!=$chr)
		break;
		$str=substr($str,1,strlen($str)-1);
	}
	while(true)
	{
		if (substr($str,strlen($str)-1,1)!=$chr)
		break;
		$str=substr($str,0,strlen($str)-1);
	}
	return $str;
}

function convert_links($text,$wrap=0)
{
	//First match things beginning with http:// (or other protocols)
	$not_anchor = '(?<!"|href=|href\s=\s|href=\s|href\s=)';
	$protocol = '(http|ftp|https):\/\/';
	$domain = '[\w]+(.[\w]+)';
	$subdir = '([\w\-\.;,@?^=%&:\/~\+#]*[\w\-\@?^=%&\/~\+#])?';
	$expr = '/' . $not_anchor . $protocol . $domain . $subdir . '/i';
	if ($wrap == 1)
	{
		$result = preg_replace_callback( $expr, "callback_url",$text);
	}
	elseif($wrap == 0)
	{
		$result = preg_replace( $expr, "<a href='$0' title='$0' target='_blank'>$0</a>",$text);
	}
	//Now match things beginning with www.
	$not_anchor = '(?<!"|href=|href\s=\s|href=\s|href\s=)';
	$not_http = '(?<!:\/\/)';
	/*$domain = 'www(.[\w]+)';*/
	$domain = 'www\.([\w]+)';
	$subdir = '([\w\-\.;,@?^=%&:\/~\+#]*[\w\-\@?^=%&\/~\+#])?';
	$expr = '/' . $not_anchor . $not_http . $domain . $subdir . '/i';
	$result=preg_replace($expr,"<a href='http://$0' title='http://$0'>[link]</a>", $result );
	return $result;
}

function convertemailtolink($string){
	$string=ereg_replace('[_a-zA-Z0-9\-]+(\.[_a-zA-Z0-9\-]+)*\@[_a-zA-Z0-9\-]+(\.[a-zA-Z]{1,3})*(\.[a-zA-Z]{1,3})','<a href="mailto:\\0">\\0</a>',$string);
	return $string;
}
function callback_url($strarr)
{
	$final_display = "<a href='".$strarr[0]."' title='".$strarr[0]."' target='_blank'>".wordwrap($strarr[0],140,"<br>",1)."</a>";
	return $final_display;
}

function getipaddress()
{
	$ipaddress = "";

	if (isset($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] != "") $ipaddress  = $_SERVER['REMOTE_ADDR'];
	else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']) && $_SERVER['HTTP_X_FORWARDED_FOR'] != "") $ipaddress  = $_SERVER['HTTP_X_FORWARDED_FOR'];
	else if (getenv('HTTP_X_FORWARDED_FOR') && trim(getenv('HTTP_X_FORWARDED_FOR')) != "") $ipaddress  = getenv('HTTP_X_FORWARD_FOR');

	return $ipaddress;
}

function getipnumber($ipaddress)
{
	$ipnumber=0;
	$arrip = explode(".",$ipaddress);
	if (count($arrip)==4)
	{
		foreach($arrip as $val)
		{
			if (!is_numeric($val))
			return 0;
			if (!($val>0 and $val<256))
			return 0;
		}
		$ipnumber = 16777216*$arrip[0]+65536*$arrip[1]+256*$arrip[2]+$arrip[3];
	}
	return $ipnumber;
}


function JAVAVarConv($var)
{
	return addslashes($var);
}

function passencrypt($str,$lngth=16)
{
	$str=substr($str,0,$lngth);
	$str = str_pad($str,$lngth," ");
	$retstr="";
	for($i=0;$i<$lngth;$i++)
	{
		$sch=substr($str,$i,1);
		$iasc=ord($sch) + 2*$i + 30;
		if($iasc>255) $iasc=$iasc-255;
		$sch=chr($iasc);
		$retstr=$retstr.$sch;
	}
	$retstr=implode("*",unpack('C*',$retstr));

	return DBVarConv($retstr);

}

function passdecrypt($pass)
{
	$retstr="";
	$string = '';
	$data = explode('*',$pass);

	for ($i=0;$i<count($data);$i++)
	{
		if ($data[$i] != '')
		$string = $string.pack('C*',$data[$i]);
	}
	$str = $string;
	$lngth=strlen($str);
	for($i=0;$i<$lngth;$i++)
	{
		$sch=substr($str,$i,1);
		$iasc=ord($sch) - 2*$i - 30;
		if($iasc<=0) $iasc=255+$iasc;
		$sch=chr($iasc);
		$retstr=$retstr.$sch;
	}
	return trim($retstr);
}

function validdate($date)
{
	$date = strtotime($date);
	return chkdate(date('m',$date),date('d',$date),date('Y',$date));
}

function chkdate($month,$date,$year)
{
	if(substr($month,0,1)=="0") $month = substr($month,1,1);
	if(substr($date,0,1)=="0") $date = substr($date,1,1);
	return checkdate($month,$date,$year);
}

function formaturl($loginurl,$returl)
{
	if (ereg("\?",$loginurl)) return $loginurl."&loginurl=".urlencode($loginurl)."&returl=".urlencode($returl);
	else return $loginurl."?loginurl=".urlencode($loginurl)."&returl=".urlencode($returl);
}

function pathhost()
{
	return "http"."://".$_SERVER['SERVER_NAME'];
}

function urladdhttp($url)
{
	if(substr($url,0,7)=="http://")
	   return $url;
	else
	   if($url!="") return "http://".$url;
}

function urladdvar($url,$var,$value)
{
	$returl=$url;
	if(ereg("\?",$url))
	   $returl.="&";
	else
	   $returl.="?";
	$returl.="$var=".urlencode($value);
	return $returl;
}

function initnullvar($var,$initvalue)
{
	$retval=$initvalue;
	if(!is_null($var))
	$retval=$var;
	return $retval;
}

function URLself()
{
	$url=substr(strrchr($_SERVER["PHP_SELF"],"/"), 1)."?a=a";
	if (count($_GET) > 0) {
		foreach($_GET as $get => $getvalue)
		$url.="&".$get."=".urlencode($getvalue);
	}
	return $url;
}


function HTMLwriteerror($error)
{
	if(is_array($error) and count($error)>0)
	{
		echo "<div class=\"alert alert-error\"><button data-dismiss=\"alert\" class=\"close\" type=\"button\">x</button>";
		echo "<ul><li>".join("</li><li>",$error)."</li></ul>";
		echo "</div>";
		/*
		echo "<div id=\"ErrorBlock\" align=\"center\">";
			echo "<div>";
			echo "<h6>Error(s):</h6>";
			echo "<ul>";
			echo "<li>".join("</li><li>",$error)."</li>";
			echo "</ul></div>";
		echo "</div>";
		*/
	}
}


function HTMLwriteerrorAjax($error)
{
	$Error = "";
	if(is_array($error) and count($error)>0)
	{
		$Error = "<div id=\"ErrorBlock\" align=\"center\">";
		$Error .= "<div>";
		$Error .= "<h6>Error(s):</h6>";
		$Error .= "<ul>";
		$Error .= "<li>".join("</li><li>",$error)."</li>";
		$Error .= "</ul></div>";
		$Error .= "</div>";
	}
	return $Error;
}


//change the session time
function sessiontime($second)
{
	ini_set('session.gc_maxlifetime',$second);
}

function getphoneformat($phoneno)
{
	$ph1="";
	$ph2="";
	$ph3="";
	if(strlen($phoneno) >= 9)
	{
		$ph1 = substr($phoneno,0,3);
		$ph2 = substr($phoneno,3,3);
		$ph3 = substr($phoneno,6,4);
		$phoneno = $ph1."-".$ph2."-".$ph3;
	}
	return $phoneno;
}
function append_if_not($strtochk,$chr=",")
{
	if($strtochk=="") return $strtochk;
	return (substr($strtochk,-1,1)!=$chr) ? $strtochk .= $chr : $strtochk;
}

function DBDateToUSDate($dbDate, $showtime=true)
{
	if(strstr($dbDate,'0000')) return '';
	if(!$showtime) {
		return date('m/d/Y',strtotime($dbDate));
	} else {
		if(!strstr($dbDate,':')) return $dbDate;
		return date('m/d/Y h:i A',strtotime($dbDate));
	}
}

function queryByPeriod($date, $period, $startmonth, $startday, $startyear, $endmonth, $endday, $endyear)
{
	$query = "";
	if ($period==3 || $period==5 || $period==6 || $period==7 || $period==8 || $period==9 || $period==10)
	{
		if ($startday!=0 and $startmonth!=0 and $startyear!=0 and $endday!=0 and $endmonth!=0 and $endyear!=0)
		{
			$query .= " AND ".$date." BETWEEN '".$startyear."-".$startmonth."-".$startday." 00:00:00'
						AND '".$endyear."-".$endmonth."-".$endday." 23:59:59'";
		}
		if ($startday!=0 and $startmonth!=0 and $startyear!=0 and ($endday==0 and $endmonth==0 and $endyear==0)) {
			$query .= " AND DATE_FORMAT(".$date.",'%Y-%m-%d') > '".$startyear."-".$startmonth."-".$startday."'" ;
		}
		if (($startday==0 and $startmonth==0 and $startyear==0) and ($endday!=0 and $endmonth!=0 and $endyear!=0)) {
			$query .= " AND DATE_FORMAT(".$date.",'%Y-%m-%d') < '".$endyear."-".$endmonth."-".$endday."'" ;
		}
	} elseif ($period==1) {
		$query .= " AND DATE_FORMAT(".$date.",'%Y-%m-%d') = '".date('Y-m-d')."'" ;
	} elseif ($period==2 || $period==4) {
		$query .= " AND DATE_FORMAT(".$date.",'%Y-%m-%d') = '".$startyear."-".$startmonth."-".$startday."'" ;
	}

	return $query;
}
/**
* Returns REMOTE_ADDR if no parameter is passed
* If 'X' is passed as parameter it will return HTTP_X_FORWARDED_FOR ip if it is
* available. otherwise it will return NULL string.
*/
function getIP($x='')
{
	if($x=='')
		return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR']:'';
	elseif($x == 'X')
	{
		if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
		{
			$x = $_SERVER['HTTP_X_FORWARDED_FOR'];
			$x = str_replace('127.0.0.1','',$x);
			$x = str_replace(',','',$x);
			$x = trim($x);
		}
		return $x!='X' ? $x : '';
	}
}


function rdPeriodCombo($fieldname, $value, $advanced=false, $future=true)
{
	$out  = "<select name='$fieldname' onChange='javascript:resetcustomdates();'>";
	$out .= "<option value='0'>Select Period</option>";
	$out .= '<option value="1" '.(($value == '1')?'selected':'').'>Today</option>';
	$out .= '<option value="2" '.(($value == '2')?'selected':'').'>Yesterday</option>';
	if($advanced==true)
	{
		if ($future) $out .= '<option value="4" '.(($value == '4')?'selected':'').'>Tomorrow</option>';
		$out .= '<option value="5" '.(($value == '5')?'selected':'').'>Current Week</option>';
		$out .= '<option value="6" '.(($value == '6')?'selected':'').'>Previous Week</option>';
		if ($future) $out .= '<option value="7" '.(($value == '7')?'selected':'').'>Next Week</option>';
		$out .= '<option value="8" '.(($value == '8')?'selected':'').'>Current Month</option>';
		$out .= '<option value="9" '.(($value == '9')?'selected':'').'>Previous Month</option>';
		if ($future) $out .= '<option value="10" '.(($value == '10')?'selected':'').'>Next Month</option>';
	}
	$out .= '<option value="3" '.(($value == '3')?'selected':'').'>Custom</option>';
	$out .= '</select>';
	return $out;
}

function rdMonthCombo($fieldname, $value, $class='', $show_shorname=false)
{
	$strClass = ($class!='') ? " class='$class'" : '';
	$arrMonthShortName = array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');
	$out  = "<select name='$fieldname' $strClass>";
	$out .= "<option value='0'>Month</option>";
	for ($i = 1; $i <= 12; $i++)
	{
		if(!$show_shorname) $out .= sprintf("<option value=%02d %s>%02d</option>",$i,($value == $i ? "selected":""),$i);
		else $out .= sprintf("<option value=%02d %s>%s</option>",$i,($value == $i ? "selected":""),$arrMonthShortName[$i-1]);
	}
	$out .= "</select>";
	return $out;
}

function rdDayCombo($fieldname, $value, $class='')
{
	$strClass = ($class!='') ? " class='$class'" : '';
	$out  = "<select name='$fieldname' $strClass>";
	$out .= "<option value='0'>Day</option>";
	for ($i = 1; $i <= 31; $i++) $out .= sprintf("<option value=%02d %s>%02d</option>",$i,($value == $i ? "selected":""),$i);
	$out .= "</select>";
	return $out;
}

function rdYearCombo($fieldname, $value, $startyear='', $endyear='', $order='ASC', $class='',$other='')
{
	if($startyear=='' || $endyear=='')
	{
		$startyear = date("Y")-3;
		$endyear = date("Y")+10;
	}

	$select = "";
	$strClass = ($class!='') ? " class='$class'" : '';
	$out  = "<select name='$fieldname' $strClass $other>";
	if(is_array($value) && count($value)>0)
	{
		$out .= "<option value='0' ".(in_array('0',$value) ? 'selected' : '').">Year</option>";
	}
	else
	{
		$out .= "<option value='0'>Year</option>";
	}
	if($order == 'ASC')
	{
		for ($i=$startyear;$i<=$endyear;$i++)
		{
			$select = "";
			if(is_array($value) && count($value)>0)
			{
				if(in_array($i,$value)) $select = " selected=\"selected\"";
			}
			else
			{
				if ($i == $value) $select = " selected=\"selected\"";
			}
			$out.= "<option value=\"".$i."\"".$select.">".$i."</option>";
		}
		/*for ($i = $startyear; $i <= $endyear; $i++) $out .= sprintf("<option value=%d %s>%d</option>",$i,($value == $i ? "selected":""),$i);*/
	}
	elseif($order=='DESC')
	{
		for ($i=$endyear;$i<=$startyear;$i--)
		{
			$select="";
			if ($i == $value) $select = " selected=\"selected\"";
			$out.= "<option value=\"".$i."\"".$select.">".$i."</option>";
		}
		/*for ($i = $endyear; $i >= $startyear; $i--) $out .= sprintf("<option value=%d %s>%d</option>",$i,($value == $i ? "selected":""),$i);*/
	}
	$out .= '</select>';
	return $out;
}

function ErrorHandlerAdmin($errno, $errstr, $errfile, $errline, $vars)
{
	/** changed on 01-Nov-2006 */
	$dt = date("Y-m-d H:i:s (T)");

	$frommail = "From: ".constant(strtoupper(PREFIX).'ERROREMAIL')."<Error on ".strtoupper(PREFIX).">\r\n";
	$subject = TITLE.": Critical User Error";

	if(strstr(URL_HTTP,TEST_DOMAIN))
	{
		$frommail = "From: ".constant(strtoupper(PREFIX).'ERROREMAIL')."<Error on TEST ".TITLE.">\r\n";
		$subject = constant(strtoupper(PREFIX).'ERROREMAILSUBJECT_TEST');
	}
	else if(strstr(URL_HTTP,LIVE_DOMAIN))
	{
		$frommail = "From: ".constant(strtoupper(PREFIX).'ERROREMAIL')."<Error on LIVE ".TITLE.">\r\n";
		$subject = constant(strtoupper(PREFIX).'ERROREMAILSUBJECT_LIVE');
	}
	else
	{
		$frommail = "From: ".constant(strtoupper(PREFIX).'ERROREMAIL')."<Error on LOCAL ".TITLE.">\r\n";
		$subject = constant(strtoupper(PREFIX).'ERROREMAILSUBJECT_LOCAL');
	}

	$errortype = array (1   =>  "Error",
	2   =>  "Warning",
	4   =>  "Parsing Error",
	8   =>  "Notice",
	16  =>  "Core Error",
	32  =>  "Core Warning",
	64  =>  "Compile Error",
	128 =>  "Compile Warning",
	256 =>  "User Error",
	512 =>  "User Warning",
	1024=>  "User Notice");
	$user_errors = array(E_USER_ERROR);
	$err  = "\r\n[$dt]\t[$errno]\t[".$errortype[$errno]."]\t[".$_SERVER['PHP_SELF']."]";
	$err .= "\t[$errstr]\t[$errfile]\t[$errline]";
	$err .= "\r\n";
	$err .= $_SESSION['lastquery'];
	system("chmod -Rf 777 ".constant("PATH_ERRORLOG_DIR").constant(strtoupper(PREFIX)."ERRORLOGFILE"));
	error_log($err,3,constant("PATH_ERRORLOG_DIR").constant(strtoupper(PREFIX)."ERRORLOGFILE"));
	$result = mail(constant(strtoupper(PREFIX)."ERRORETOMAIL"), $subject , $err, $frommail);
	header("Location: ".constant("URL_HTTP")."admin/".PREFIX."error.php");
	die();
}

function ErrorHandlerFront($errno, $errstr, $errfile, $errline, $vars)
{
	/** changed on 01-Nov-2006 */
	$dt = date("Y-m-d H:i:s (T)");

	$frommail = "From: ".constant(strtoupper(PREFIX).'ERROREMAIL')."<Error on ".strtoupper(PREFIX).">\r\n";
	$subject = TITLE.": Critical User Error";

	if(strstr(URL_HTTP,TEST_DOMAIN))
	{
		$frommail = "From: ".constant(strtoupper(PREFIX).'ERROREMAIL')."<Error on TEST ".TITLE.">\r\n";
		$subject = constant(strtoupper(PREFIX).'ERROREMAILSUBJECT_TEST');
	}
	else if(strstr(URL_HTTP,LIVE_DOMAIN))
	{
		$frommail = "From: ".constant(strtoupper(PREFIX).'ERROREMAIL')."<Error on LIVE ".TITLE.">\r\n";
		$subject = constant(strtoupper(PREFIX).'ERROREMAILSUBJECT_LIVE');
	}
	else
	{
		$frommail = "From: ".constant(strtoupper(PREFIX).'ERROREMAIL')."<Error on LOCAL ".TITLE.">\r\n";
		$subject = constant(strtoupper(PREFIX).'ERROREMAILSUBJECT_LOCAL');
	}

	$errortype = array (1   =>  "Error",
	2   =>  "Warning",
	4   =>  "Parsing Error",
	8   =>  "Notice",
	16  =>  "Core Error",
	32  =>  "Core Warning",
	64  =>  "Compile Error",
	128 =>  "Compile Warning",
	256 =>  "User Error",
	512 =>  "User Warning",
	1024=>  "User Notice");
	$user_errors = array(E_USER_ERROR);
	$err  = "\r\n[$dt]\t[$errno]\t[".$errortype[$errno]."]\t[".$_SERVER['PHP_SELF']."]";
	$err .= "\t[$errstr]\t[$errfile]\t[$errline]";
	$err .= "\r\n";
	$err .= $_SESSION['lastquery'];
	system("chmod -Rf 777 ".constant("PATH_ERRORLOG_DIR").constant(strtoupper(PREFIX)."ERRORLOGFILE"));
	error_log($err, 3, constant("PATH_ERRORLOG_DIR").constant(strtoupper(PREFIX)."ERRORLOGFILE"));
	$result = mail(constant(strtoupper(PREFIX)."ERRORETOMAIL"), $subject , $err, $frommail);
	header("Location: ".constant("URL_HTTP").PREFIX."error.php");
	die();
}

function makeSearchIdString($id)
{
	if(!strstr($id,',')) return $strIDs ="'".$id."'";
	$arrIDs  = explode(',', $id);
	$arrIDs  = array_unique(array_trim($arrIDs, true));
	$strIDs  = "'".join("', '", $arrIDs)."'";
	return $strIDs;
}

function array_trim($arr, $removenull=false, $mask='')
{
	//echo "<pre>";
	//print_r($arr);
	$arrTmp = array();
	foreach ($arr as $key=>$val)
	{
		if(is_array($val))
		{
			$arrTmp[$key] = array_trim($val);
		}
		else
		{
			if($mask=='')
			$val = trim($val);
			else
			$val = trim($val, $mask);

			if($removenull==true && ($val == '' || $val == 0))  continue;

			$arrTmp[$key] = $val;
		}
	}
	return $arrTmp;
}

function writejsclosewindow($refreshparent='',$ui_inverted=false, $linktext='Close Window')
{
	$parentaction = $refreshparent=='REOPEN'?'window.opener.location.href = window.opener.location.href;':
	($refreshparent=='REFRESH'?'window.opener.location.reload(true);':'');
	return '<span id="'.($ui_inverted?'adminclosewindowinverted':'adminclosewindow').'"><a href="#" onClick="javascript: '.$parentaction.' self.close(); return false;" onMouseOver="javascript: window.status = \'Click to close this window.\'; return true;" onMouseOut="javascript: window.status=\'\'; return true;">'.$linktext.'</a></span>';
}

function splitDBdate($dbDate)
{
	$arrDate = array(0,0,0);
	if(strstr($dbDate,'0000')) return $arrDate;
	$date = date('m/d/Y',strtotime($dbDate));
	$arrDate=split('/',$date);
	return $arrDate;
}



function rdHourCombo($fieldname,$value)
{
	$value = ($value > 12)?($value-12):$value;
	$out='<select name="'.$fieldname.'">';
	for ($i=1;$i<=12;$i++)
	{
		$out .= sprintf("<option value=%02d %s>%02d</option>",$i,($value == $i ? "selected":""),$i);
	}
	$out .= "</select>";
	return $out;
}

function rdMinuteCombo($fieldname,$value)
{
	$out='<select name="'.$fieldname.'">';
	for ($i=0;$i<59;$i+=5)
	{
		$out .= sprintf("<option value=%02d %s>%02d</option>",$i,($value == $i ? "selected":""),$i);
	}
	$out .= "</select>";
	return $out;
}

function rdAMPMCombo($fieldname,$value)
{
	$out='<select name="'.$fieldname.'">';
	$out .='<option value="AM" '.(($value=="AM")?'selected':'').'>AM</option>';
	$out .='<option value="PM" '.(($value=="PM")?'selected':'').'>PM</option>';
	$out .= "</select>";
	return $out;
}
function microtime_float()
{
	list($usec, $sec) = explode(" ", microtime());
	return ((float)$usec + (float)$sec);
}


function ValidateURL($url)
{
	if (!preg_match('|^http(s)?://[a-z0-9-]+(\.[a-z0-9-]+)*(:[0-9]+)?(/.*)?$|i',$url))
		return false;
	else
		return true;
}

function ValidateInputString($String){
	if($String != ''){
		if (preg_match("/^[A-Z0-9._-]/i",$String)) {
			return true;
		} else {
			return false;
		}
	} else {
		return true;
	}
}

function rdNumberCombo($fieldname,$min_val=1,$max_val,$sel_val=1,$function_call="",$leading_zero=true,$others='',$step_val=1)
{
	$out='<select name="'.$fieldname.'" '.$function_call.' '.$others.'>';
	if($sel_val=="" || $sel_val==0) $out .= '<option value="" selected>N/A</option>';
	else $out .= '<option value="">N/A</option>';
	for ($i=$min_val;$i<=$max_val;$i=$i+$step_val)
	{
		$out .= sprintf("<option value=".($leading_zero ? "%02d" : "%d")." %s>".($leading_zero ? "%02d" : "%d")."</option>",$i,($sel_val == $i ? "selected":""),$i);
	}
	$out .= "</select>";
	return $out;
}

function ValidateEmail($EmailAdd)
{
	if (!preg_match("/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/i", $EmailAdd)){
		return false;
	}else{
		return true;
	}
}
function getParamCombo($field, $value, $arrOut, $default, $disabled=false,$multiple='', $onchange='',$displayfield='para_value',$other=false,$tabindx=0,$class='selectcombo')
{
	if($onchange==1)
	{
		$onchangeFun="onchange='onchangeFocus(this);'";
	}
	else
	{
		$onchangeFun = '';
	}
	if($multiple!="")
	{
		$size = "size=5";
	}
	else
	{
		$size = "";
	}
	if(strstr($field,"[]")) $id_field = str_replace("[]","",$field);
	else $id_field= $field;

	$select = '<select  tabindex='.$tabindx.' name="'.$field.'" '.$size.' class="'.$class.'" id="'.$id_field.'" '.($disabled==true ? 'disabled' : '').$multiple.$onchangeFun.'>';
	if($default!='')
	{
		if(is_array($value) && count($value)>0)
		{
			$select .= '<option value="" '.(in_array('',$value) ? 'selected' : '').'>'.$default.'</option>';
		}
		else
		{
			$select .= '<option value="" '.($value=='' ? 'selected' : '').'>'.$default.'</option>';
		}
	}
	foreach ($arrOut as $row)
	{
		$selected = '';
		if(is_array($value) && count($value)>0)
		{
			if(in_array($row['para_id'],$value))
			$selected = 'selected';
		}
		else if($value==$row['para_id'])
			$selected = 'selected';

		$select .= '<option value="'.$row['para_id'].'" '.$selected.'>'.$row["$displayfield"].'</option>';
	}
	if ($other)
	{
		$selected = '';
		if(is_array($value) && count($value)>0)
		{
			if(in_array('0',$value)) $selected = 'selected';
		}
		else if($value=="0")
		{
			$selected = 'selected';
		}
		$select .= '<option value="0" '.$selected.'>---OTHER---</option>';
	}
	$select .= '</select>';
	return $select;
}
/** function to get drop downlist
* @param $field
* @param $value
* @param $arrOut
* @param $default
* @param $defaultval
* @param $disabled
* @param $multiple
* @param $onchange
* @param $displayfield
* @return string
* @author Kalpak Prajapati
*/
function getDropDownList($field, $value, $arrOut, $default = 'Select',$defaultval="All",$disabled=false,$multiple='',$onchange='',$displayfield='')
{
	if($onchange==1)
	{
		$onchangeFun="onchange='onchangeFocus(this);'";
	}
	else
	{
		$onchangeFun = '';
	}
	$select = '<select name="'.$field.'" id="'.$field.'" '.($disabled==true ? 'disabled' : '').$multiple.$onchangeFun.'>';
	$select .= '<option value="'.$defaultval.'" '.($value=='' ? 'selected' : '').'>'.$default.'</option>';
	foreach ($arrOut as $key=>$row)
	{
		$selected = '';
		if(is_array($value) && count($value)>0)
		{
			if(in_array($key,$value))
			$selected = 'selected';
		}
		else if($value==$key)
			$selected = 'selected';

		$select .= '<option value="'.$key.'" '.$selected.'>'.$row["$displayfield"].'</option>';
	}
	$select .= '</select>';
	return $select;
}

/** function to get Year Drop Down
* @param $selectName
* @param $selected
* @param $size
* @param $multiple
* @param $class
* @return string
* @author Kalpak Prajapati
*/
function getYearList($selectName,$selected,$size=5,$multiple=false,$class="")
{
	$yearList="";
	$classname="";
	$multiplesize="";
	$select="";
	if ($class != "")
		$classname = "class=\"".$class."\"";

	$StartYear = date("Y")-3;
	$EndYear = date("Y")+10;
	if($multiple)
	{
		$multiplesize = " size=\"".$size."\"".$multiple;
	}
	$yearList.= "<select name=\"".$selectName."\" id=\"".$selectName."\" ".$classname."".$multiplesize.">";
	$yearList.= "<option value=\"-1\">Year</option>";
	for ($i=$StartYear;$i<=$EndYear;$i++)
	{
		$select = "";
		if ($i == $selected) $select = " selected=\"selected\"";
		$yearList.= "<option value=\"".$i."\"".$select.">".$i."</option>";
	}
	$yearList.= "</select>";
	return $yearList;
}

function check_url($Url)
{
	$user_agent = "";
	$ch = curl_init();
	curl_setopt($ch,CURLOPT_URL,$Url);
	curl_setopt($ch,CURLOPT_USERAGENT, $user_agent);
	curl_setopt($ch,CURLOPT_RETURNTRANSFER,1);
	curl_setopt($ch,CURLOPT_TIMEOUT ,60);
	if (stristr($Url,"https"))
	{
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 1);
	}
	$result = curl_exec($ch);
	$info   = curl_getinfo($ch);
	$response = $info['http_code'];
	return $response;
}

/** function to replace special characters
* @param $text string
* @param $replace_char string
* @return $return_text string
* @author Kalpak Prajapati
*/
function ReplaceSpecialChars($text)
{
	$return_text=$text;
	$str_find = array("â€™", "â€“", "â€?;", "â€œ", "ï¿½ ï¿½ï¿½A", "â€¢", "â€¦", "’", "‘", "“", "”", "Â©", "Â®",  "Ã©", "Ã®","ï‚§","ï¿½");
	$str_repl = array("'", "-", "\"", "\"", "*", "*", "...", "'", "'", "\"", "\"", "&copy;", "&reg;", "&copy;", "&reg;","*",".");
	$return_text = str_replace($str_find, $str_repl, $return_text);
	$return_text = preg_replace('@([‘’])+@',"'", $return_text);
	$return_text = preg_replace('@([“”])+@'," ", $return_text);
	$return_text = preg_replace('@([èé])+@',"e", $return_text);
	$return_text = preg_replace('@([ÉÈ])+@',"E", $return_text);
	$return_text = preg_replace('@([åäáà])+@',"a", $return_text);
	$return_text = preg_replace('@([ÅÄÁÀÂ])+@',"A", $return_text);
	$return_text = preg_replace('@([ÒÓÖ])+@',"O", $return_text);
	$return_text = preg_replace('@([öòó])+@',"o", $return_text);
	$return_text = preg_replace('@([ÙÚ])+@',"U", $return_text);
	$return_text = preg_replace('@([Ý])+@',"Y", $return_text);
	$return_text = preg_replace('@([ý])+@',"y", $return_text);
	$return_text = preg_replace('@([ìí])+@',"i", $return_text);
	$return_text = preg_replace('@([ÌÍ])+@',"I", $return_text);
	$return_text = preg_replace('@([ç])+@',"c", $return_text);
	$return_text = preg_replace('@([â])+@'," ", $return_text);
	$return_text = preg_replace('@([€])+@'," ", $return_text);
	$return_text = preg_replace('@([œ])+@'," ", $return_text);
	$return_text = preg_replace('@([•])+@',"*", $return_text);
	$return_text = preg_replace('@([—])+@'," ", $return_text);
	$return_text = preg_replace('@([¢])+@'," ", $return_text);
	$return_text = preg_replace('@([–])+@'," ", $return_text);
	$return_text = preg_replace('@([â€])+@'," ", $return_text);
	$return_text = preg_replace('@([â€œ])+@'," ", $return_text);
	$return_text = preg_replace('@([ß])+@',"b", $return_text);
	$return_text = preg_replace('/^(\$\'_*%&#\/,.a-zA-Z0-9 !\@\?åÅäÄöüÖÁÀÉÈÒÓÙÚÜáàèéòóùúÝìíýÌÍÎÊÛÔËûïÌëËß\n\r\f-;\:\"\[\])$/',"",$return_text);
	return $return_text;
}

function format_string($text,$int,$break="<br />")
{
	return wordwrap($text,$int,$break,1);
}


function HTMLfrontwriteerror($error)
{
	if(is_array($error) and count($error)>0)
	{
		echo "<div align=\"left\">";
			echo "<div><font color=\"red\" size=\"2\">";
			echo "Error(s):";
			echo "</font><ul>";
			echo "<li class=\"mandatory\">".join("</li><li class=\"mandatory\">",$error)."</li>";
			echo "</ul></div>";
		echo "</div>";
	}
}

/** function to convert date to specified hours and min
* @param date $Date
* @param string $Format
* @param string $Seperator
* @param boolean $time
* @return date $gmdate
* @author Kalpak Prajapati
*/
function ConverTimeZone($Date,$Format="YYYY-MM-DD",$Seperator="-",$time=true,$add_minus="+")
{
	/* SELECT TIME ZONE */
	$sign       = $add_minus;                   /* Whichever direction from GMT to your timezone.*/
	$h          = constant("DST_TIME_HOUR");    /* Hour for time zone goes here e.g. +8 or -4, just remove the + or - */
	$min        = constant("DST_TIME_MIN");;    /* MIN for time zone goes here */
	$dst        = constant("DAY_LITE_SAVING");  /* Just insert "true" if your location uses daylight savings time or "false" if it does not */
	$dst_diff   = constant("DAY_LITE_DIFF");    /* Just insert "true" if your location uses daylight savings time or "false" if it does not */

	/** ADDED AS PER DISCUSSION WITH VM ON 15/06/2007 */
	if ($dst)
	{
		$daylight_saving = date('I');
		if ($daylight_saving)
		{
			if ($sign == "-") $h=$h-$dst_diff;
			else $h=$h+$dst_diff;
		}
	}
	/** ADDED AS PER DISCUSSION WITH VM ON 15/06/2007 */

	$gmdate = "";
	$add = 0;
	$strtime = strtotime($Date);
	/*if(strstr(URL_HTTP,'jobgathering.sellingcrossing.com'))
	{
		$add = ($h * 3600) + ($min * 60);
	}
	else if(strstr(URL_HTTP,'linux20604.dn.net'))
	{
		$add = ($h * 3600) + ($min * 60);
	}*/
	$add = ($h * 3600) + ($min * 60);
	if ($sign == "-")
	{
		$final = $strtime - $add;
	}
	else
	{
		$final = $strtime + $add;
	}

	if ($dst)
	{
		$daylight_saving = date('I');
		if ($daylight_saving)
		{
			if ($sign == "-") $h=$h-1;
			else $h=$h+1;
		}
	}

	if ($time) $gmdate = date("Y-m-d H:i:s", $final);
	else $gmdate = date("Y-m-d", $final);

	return $gmdate;

	$FormatArr = split($Seperator,$Format);
	if (!$time)
	{
		$DateArr = split($Seperator,$Date);
		$TimeArr = array();
	}
	else
	{
		$splitDate  = split(" ",$Date);
		$DateArr    = split($Seperator,$splitDate[0]);
		$TimeArr    = split(":",$splitDate[1]);
	}

	if ((count($FormatArr) > 1 && count($FormatArr)==3) && (count($DateArr) > 1 && count($DateArr)==3))
	{
		$MMKey = array_search('MM',$FormatArr);
		$DDKey = array_search('DD',$FormatArr);
		$YYYYKey = array_search('YYYY',$FormatArr);
		$Month=(int) $DateArr[$MMKey];
		$Day=(int) $DateArr[$DDKey];
		$Year = (int) $DateArr[$YYYYKey];
		if (count($TimeArr) > 1)
		{
			$timestamp = mktime($TimeArr[0],$TimeArr[1],$TimeArr[2],$Month,$Day,$Year);
		}
		else
		{
			$timestamp = mktime(0,0,0,$Month,$Day,$Year);
		}

		/* DETECT AND ADJUST FOR DAYLIGHT SAVINGS TIME */
		if ($dst)
		{
			$daylight_saving = date('I');
			if ($daylight_saving)
			{
				if ($sign == "-") $h=$h-1;
				else $h=$h+1;
			}
		}

		/* FIND DIFFERENCE FROM GMT */
		$hm = $h * 60;

		/*echo $hm;  echo "<br />";*/

		if ($min > 0) $hm += $min;

		/*echo $hm;  echo "<br />";*/

		$ms = $hm * 60;

		/*echo $ms;  echo "<br />";*/

		/* SET CURRENT TIME */

		/*$date = date("Y-m-d g:i:s");*/

		if ($sign == "-")
		{
			/*$timestamp = time()-($ms);*/
			$convertedDate = $timestamp-($ms);
		}
		else
		{
			/*$timestamp = time()+($ms);*/
			$convertedDate = $timestamp+($ms);
		}

		/*echo $timestamp; echo "<br />";*/

		/* SAMPLE OUTPUT */
		/*$gmdate = gmdate("Y-m-d H:i:s", $convertedDate);*/
		$gmdate = date("Y-m-d H:i:s", $convertedDate);
	}

	return $gmdate;
}
/**
 * Function is used to make query with start hour, minute & end hour, minute as per IST
 * @param string $date
 * @param int $period
 * @param int $startmonth
 * @param int $startday
 * @param int $startyear
 * @param int $endmonth
 * @param int $endday
 * @param int $endyear
 * @param int $starthour
 * @param int $startminute
 * @param int $endhour
 * @param int $endminute
 * @return string $query
 * @author Kalpak Prajapati
 * @since 14-06-2007
 */
function queryByPeriodwithHMIST($date, $period, $startmonth, $startday, $startyear, $endmonth, $endday, $endyear, $starthour="00", $startminute = "00", $endhour="00", $endminute = "00")
{
	$query = "";
	$starttime="";
	$endtime="";
	$startdate = $startyear."-".$startmonth."-".$startday;

	if ($starthour > 0) $starttime .= " ".$starthour.":";
	else $starttime .= " 00:";
	if ($startminute > 0) $starttime .= $startminute.":00";
	else $starttime .= "00:00";

	$enddate = $endyear."-".$endmonth."-".$endday;

	if ($endhour > 0) $endtime .= " ".$endhour.":";
	else $endtime .= " 00:";
	if ($endminute > 0) $endtime .= $endminute.":00";
	else $endtime .= "00:00";

	$convertedStartdate = "";
	$convertedEnddate = "";
	$convertedStartdateWithDate="";
	$convertedEnddateWithDate="";
	/*echo $startdate;echo "<br />";echo $enddate;*/
	if ($startday > 0 and $startmonth > 0 and $startyear > 0)
	{
		$convertedStartdate         = ConverTimeZone($startdate.$starttime,"YYYY-MM-DD","-",true,"-");
		$convertedStartdateWithDate = ConverTimeZone($startdate,"YYYY-MM-DD","-",true,"-");
	}
	if ($endday > 0 and $endmonth > 0 and $endyear > 0)
	{
		$convertedEnddate           = ConverTimeZone($enddate.$endtime,"YYYY-MM-DD","-",true,"-");
		$convertedEnddateWithDate   = ConverTimeZone($enddate,"YYYY-MM-DD","-",false,"-");
	}
	if ($period==3 || $period==5 || $period==6 || $period==7 || $period==8 || $period==9 || $period==10)
	{
		if ($startday > 0 and $startmonth > 0 and $startyear > 0 and $endday > 0 and $endmonth > 0 and $endyear > 0)
			$query .= " AND DATE_FORMAT(".$date.",'%Y-%m-%d %H:%i') BETWEEN '".$convertedStartdate."' AND '".$convertedEnddate."'";

		if ($startday > 0 and $startmonth > 0 and $startyear > 0 and ($endday < 0 || $endmonth < 0 || $endyear < 0))
			$query .= " AND DATE_FORMAT(".$date.",'%Y-%m-%d %H:%i') > '".$convertedStartdate."'" ;

		if (($startday < 0 || $startmonth < 0 || $startyear < 0) and ($endday > 0 and $endmonth > 0 and $endyear > 0))
			$query .= " AND DATE_FORMAT(".$date.",'%Y-%m-%d %H:%i') < '".$convertedEnddate."'" ;
	}
	elseif ($period==1)
	{
		$query .= " AND DATE_FORMAT(".$date.",'%Y-%m-%d %H:%i:%s') >= '".$convertedStartdateWithDate."'";
	}
	elseif ($period==2 || $period==4)
	{
		$query .= " AND DATE_FORMAT(".$date.",'%Y-%m-%d %H:%i:%s') >= '".$convertedStartdateWithDate."'";
		$query .= " AND DATE_FORMAT(".$date.",'%Y-%m-%d %H:%i:%s') <= '".date("Y-m-d H:i:s",strtotime("+1 day",strtotime($convertedStartdateWithDate)))."'";
	}
	return $query;
}

/**Get admin user display name from admin user id*/
/**
 * @author
 * @since 03-Aug-07
 * @param int adminuserid
 * @return string displayname
 * */
function getAdminUserDisplayName($adminuserId,$diplaynameFlag=1)
{
	if($diplaynameFlag==1)
		$query="select displayname as name from ".TBL_ADMINUSER." where adminuserid='".$adminuserId."'";
	else
		$query="select username as name from ".TBL_ADMINUSER." where adminuserid='".$adminuserId."'";
	$dbqry = new dbquery($query);
	$row = $dbqry->getrowarray(MYSQL_ASSOC);
	return $row['name'];
}

/**
 * @name RemoveArrayElement
 * @author Kalpak Prajapati
 * @since 2008-02-15
 * @param array $inputArray
 * @return array $outputArray
 * */
function RemoveArrayElement($inputArray,$excludeValue="",$checkKey=true,$checkValue=false)
{
	$outputArray = array();
	if (count($inputArray) > 0)
	{
		foreach ($inputArray as $key=>$value)
		{
			if ($checkKey)
			{
				if ($excludeValue == $key) continue;
			}
			else if ($checkValue)
			{
				if ($excludeValue == $value) continue;
			}
			$outputArray[$key] = $value;
		}
		return $outputArray;
	}
	else
	{
		return $inputArray;
	}
}

/**
 * It calulates date depending on passed weekday,month,day,year
 * @author
 * @since 10-July-2007
 * @param string(3CHAR) $weekday
 * @param integer $month
 * @param integer $day
 * @param integer $year
 * @return date(Y-m-d)
 */
function getDateByDayMonth($weekday="Mon",$month="01",$day=1,$year="")
{
	if(empty($year))    $year = date("Y");
	$datetime = strtotime("$year-$month-01");
	$i=1;
	while(date("m",$datetime)==$month) {
		$wkday = date("D", $datetime);
		if($wkday==$weekday) {
			if($i==$day) {
				return date("Y-m-d",$datetime);
			}
			$i++;
			$lastweekday = $datetime;
		}
		$datetime = $datetime + (24*3600);
	}
	return date("Y-m-d",$lastweekday);
}

/**
 * @name getRandomNumber
 * @uses getting random number key
 * @param int $limit
 * @return $randnum
 * @author Kalpak Prajapati
 * @since 2008-08-20
 */
function getRandomNumber($limit=10)
{
	$randnum = strtolower(substr(md5(uniqid(mt_rand())),0,$limit));
	return $randnum;
}

function ValidateFloatNumber($String){
	if($String != ''){
		if (preg_match("/^[0-9.]/",$String)){
			return true;
		}else{
			return false;
		}
	}else{
		return true;
	}
}

function getImageAspectRatio($height_orig,$width_orig,$desired="width",$ratio=0)
{
	switch ($desired)
	{
		case "width":
		{
			return (int) (($ratio / $height_orig) * $width_orig);
			break;
		}
		case "height":
		{
			return (int) (($ratio / $width_orig) * $height_orig);
			break;
		}
	}
}

function ValidatePhoneFaxMobile($String){
	if($String != ''){
		if (preg_match("/^[0-9-()+ ]/",$String)){
			return true;
		} else {
			return false;
		}
	} else {
		return true;
	}
}

function RoundAmount($Amount=0){
	$newAmount = (double) (str_replace(",","",$Amount));
	if(!empty($newAmount) && $newAmount > 0) {
		$AmountArray    = explode(".",(str_replace(",","",$newAmount)));
		$decimal        = isset($AmountArray[1])?$AmountArray[1]*10:0;
		if ($decimal >= 75) {
			$newAmount = number_format((str_replace(",","",$AmountArray[0]) + 1),2);
		} else if ($decimal > 0 && $decimal < 75) {
			$newAmount = number_format($AmountArray[0],2);
		} else {
			$newAmount = number_format($AmountArray[0],2);
		}
	} else {
		$newAmount = "0.00";
	}
	return $newAmount;
}

function _FormatNumber($Amount=0){
	$newAmount = $Amount;
	if(!empty($Amount) && $Amount > 0) {
		$newAmount = str_replace(",","",$Amount);
	}
	return $newAmount;
}

function _FormatNumberV2($Amount=0){
	$newAmount = $Amount;
	if(!empty($Amount) && $Amount > 0) {
		$newAmount = number_format($Amount,2,'.','');
	} else {
		$newAmount = "0.00";
	}
	return $newAmount;
}

function GetGSTCalculation($QTY=0,$RATE=0,$SGST=0,$CGST=0,$IGST=0,$SAME_STATE=true){
	$GST_ARR 			= array();
	$SUM_GST_PERCENT 	= 0;
	$CGST_AMT 			= 0;
	$SGST_AMT 			= 0;
	$IGST_AMT 			= 0;
	$TOTAL_GST_AMT 		= 0;

	if($SAME_STATE) {
		$CGST_AMT  = ($CGST > 0) ? (($QTY * $RATE) / 100) * $CGST:0;
		$SGST_AMT  = ($SGST > 0) ? (($QTY * $RATE) / 100) * $SGST:0;
	}else{
		$IGST_AMT  = ($IGST > 0) ? (($QTY * $RATE) / 100) * $IGST:0;
	}

	$TOTAL_GST_AMT 				= ($SAME_STATE) ? $CGST_AMT + $SGST_AMT : $IGST_AMT;
	$SUM_GST_PERCENT  			= ($SAME_STATE) ? $CGST + $SGST : $IGST;
	$TOTAL_GR_AMT   			= ($RATE > 0) ?  ($RATE * $QTY) : 0;
	$TOTAL_NET_AMT  			= ($RATE > 0) ?  ($RATE * $QTY) + $TOTAL_GST_AMT : 0;
	$GST_ARR['CGST_RATE'] 		= $CGST;
	$GST_ARR['SGST_RATE']		= $SGST;
	$GST_ARR['IGST_RATE'] 		= $IGST;
	$GST_ARR['TOTAL_GR_AMT'] 	= $TOTAL_GR_AMT;
	$GST_ARR['TOTAL_NET_AMT']	= $TOTAL_NET_AMT;
	$GST_ARR['CGST_AMT'] 		= $CGST_AMT;
	$GST_ARR['SGST_AMT']		= $SGST_AMT;
	$GST_ARR['IGST_AMT']		= $IGST_AMT;
	$GST_ARR['TOTAL_GST_AMT']	= $TOTAL_GST_AMT;
	$GST_ARR['SUM_GST_PERCENT']	= $SUM_GST_PERCENT;
	return $GST_ARR;
}

function roundAmountV2($amount=0,$decimal=2){
	return round($amount,$decimal);
}

function _FormatedDate($Date="",$ShowTime=true){
	if(!empty($Date)) {
		if ($ShowTime) {
			$Date = date("M j, Y, g:i a",strtotime($Date));
		} else {
			$Date = date("M j, Y",strtotime($Date));
		}
	}
	return $Date;
}

function getImageMimeType($FileName)
{
	$extension  = substr(strrchr($FileName,"."),1);
	switch(strtolower($extension))
	{
		case "jpg":
		case "jpeg":
		{
			return "image/jpeg";
			break;
		}
		case "png":
		{
			return "image/png";
			break;
		}
		case "gif":
		{
			return "image/gif";
			break;
		}
		case "bmp":
		{
			return "image/bmp";
			break;
		}
	}
}

function GenerateVideoThumb($FileName, $ScreenShortSecond = 10,$Thumbnail_FileName)
{
	$FFMPEG_Command = sprintf("ffmpeg -i \"%s\" -y -ss \"00:00:%02d\" -f image2 \"%s\" > /dev/null 2>&1",$FileName, 0 + $ScreenShortSecond, $Thumbnail_FileName);
	system($FFMPEG_Command);
	if (!file_exists($Thumbnail_FileName)) return "";
	return $Thumbnail_FileName;
}

function GetTimeSpan($date)
{
	if(empty($date)) return "";
	$periods    = array("second", "minute", "hour", "day", "week", "month", "year", "decade");
	$lengths    = array("60","60","24","7","4.35","12","10");
	$now        = time();
	$unix_date  = strtotime($date);

	// check validity of date
	if(empty($unix_date)) return "";

	// is it future date or past date
	if($now > $unix_date) {
		$difference     = $now - $unix_date;
		$tense         = "ago";
	} else {
		$difference     = $unix_date - $now;
		$tense         = "from now";
	}
	for($j = 0; $difference >= $lengths[$j] && $j < count($lengths)-1; $j++) {
		$difference /= $lengths[$j];
	}
	$difference = round($difference);
	if($difference != 1) $periods[$j].= "s";
	return $difference." ".$periods[$j]." ".$tense;
}

function _d($arr) {
	echo "<pre>";
	print_r($arr);
	echo "</pre>";
}

if (!function_exists("getMinMaxGeoCoordinateByDistance"))
{
	function getMinMaxGeoCoordinateByDistance($lat,$lng,$distance)
	{
		$R          = 6371; //constant earth radius. You can add precision here if you wish
		$maxLat = $lat + rad2deg($distance/$R);
		$minLat = $lat - rad2deg($distance/$R);
		$maxLon = $lng + rad2deg(asin($distance/$R) / cos(deg2rad($lat)));
		$minLon = $lng - rad2deg(asin($distance/$R) / cos(deg2rad($lat)));
		return array("minLat"=>$minLat,"maxLat"=>$maxLat,"minLon"=>$minLon,"maxLon"=>$maxLon);
	}
}

function CURRENTDATETIME()
{
	return date("Y-m-d H:i:s");
}

function CURRENTDATE()
{
	return date("Y-m-d");
}
function INDIAN_DATE_TIME($date){
	return (!empty($date)) ? date("Y-m-d h:i:a",strtotime($date)) : "";
}

//convert base64
function b64($raw, $json=false){
	if($json) $raw = json_encode($raw);
	return str_replace('=', '', strtr(base64_encode($raw), '+/', '-_')); 
}
// function DIFF_IN_DAYS($START_DATE,$END_DATE){
// 	if(!empty($START_DATE) && !empty($END_DATE)){
// 		$ACTION_START_DATE 	= strtotime($START_DATE); // or your date as well
// 		$ACTION_END_DATE 	= strtotime($END_DATE);
// 		$DATE_DIFF 			=  $ACTION_END_DATE - $ACTION_START_DATE;
// 		$days 				=  round($DATE_DIFF / (60 * 60 * 24));
// 		$total_days 		= ($days > 1) ?  $days." days" : $days." day";
// 		return ($days > 0) ? $total_days : "Same Day"; 
// 	}
// 	return "";
// }
function DIFF_IN_DAYS($START_DATE,$END_DATE){
	if(!empty($START_DATE) && !empty($END_DATE)){
		$START_DATE 		= date('Y-m-d',strtotime($START_DATE));
		$END_DATE 			= date('Y-m-d',strtotime($END_DATE));
		$ACTION_START_DATE 	= strtotime($START_DATE); // or your date as well
		$ACTION_END_DATE 	= strtotime($END_DATE);
		$DATE_DIFF 			= abs($ACTION_END_DATE - $ACTION_START_DATE);
		$days 				= round($DATE_DIFF / (60 * 60 * 24));
		$total_days 		= ($days > 1) ?  $days." days" : $days." day";
		return ($days > 0) ? $total_days : "Same Day"; 
	}
	return "";
}
function timeAgo($time_elapsed=0){
	$diff = time() - $time_elapsed;
	$sec     = $diff;
	$minutes = round($sec / 60 );
	$hours = round($sec / 3600);
	$days = round($sec / 86400 );
	$weeks = round($sec / 604800);
	$months = round($sec / 2600640 );
	$years = round($sec / 31207680 );
// Seconds
	if($sec <= 60){
		return "$sec seconds ago";
	}
//Minutes
	else if($minutes <=60){
		if($minutes==1){
			return "1 min ago";
		}
		else{
			return "$minutes min ago";
		}
	}
//Hours
	else if($hours <=24){
		if($hours==1){
			return "1 Hr ago";
		}else{
			return "$hours Hrs ago";
		}
	}
//Days
	else if($days <= 7){
		if($days==1){
			return "yesterday";
		}else{
			return "$days days ago";
		}
	}
//Weeks
	else if($weeks <= 4.3){
		if($weeks==1){
			return "a week ago";
		}else{
			return "$weeks weeks ago";
		}
	}
//Months
	else if($months <=12){
		if($months==1){
			return "a month ago";
		}else{
			return "$months months ago";
		}
	}
//Years
	else{
		if($years==1){
			return "one year ago";
		}else{
			return "$years years ago";
		}
	}
}

function GetCurrecyFormatter($num,$Format="en_IN")
{
	if (function_exists("money_format")) {
		setlocale(LC_MONETARY,$Format);
		$num = money_format('%!i', $num);
		return $num;
	} else {
		return $num;
	}
}

function GetCurrecyFormatterV2($num)
{
	$fmt = new \NumberFormatter($locale = 'en_IN', NumberFormatter::CURRENCY);
	return str_replace("₹ ","",$fmt->format($num));
}
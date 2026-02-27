<?php
/**
 * Website General Functions
 *
 */

function getCurrentLocations()
{
	$locations = [];

	if(\Auth::guard('admins')->check())
	{
		$user_type_id = Auth::guard('admins')->user()->user_type_id;
		$location_id = Auth::guard('admins')->user()->location_id;

		if($user_type_id == \Config::get("app.admin_role_id"))
		{
			$locations = ['' => ''] + \App\Models\Location::getArrayList([]);
		}
		else
		{
			$locations = ['' => ''] + \App\Models\Location::getArrayList(['location_id' => $location_id]);
		}
	}

	return $locations;
}

function generateJCNumber($jobcardTypeObj)
{
	$id = $jobcardTypeObj->id;
	$lastID = \Config::get("app.start_jb_no");

	$lastRecord = \DB::table("jobcards")->orderBy("id", "DESC")->first();

	if ($lastRecord)
	{

		$lastID = $lastRecord->jc_no_val + 1;
	}



	$no = sprintf("%04d", $lastID);
	$text = $no;

	if($id == $jobcardTypeObj->barrel_job_card_with_bio || $id == $jobcardTypeObj->barrel_job_card_with_nitriding)
	{
		$text = "BL-".$no;
	}
	else if($id == $jobcardTypeObj->barrel_job_card_labor)
	{
		$text = "L-".$no;
	}
	else if($id == $jobcardTypeObj->barrel_job_card_with_material)
	{
		$text = "S-".$no;
	}

	return ['number' => $no,'text' => $text];
}

function generateSRNumber()
{
	$lastSrID = \Config::get("app.start_sr_no");
	$lastRecord = \DB::table("jobcards")->orderBy("id", "DESC")->first();

	if($lastRecord)
	{
		$lastSrID = $lastRecord->sr_no_val + 1;
	}

	return sprintf("%04d", $lastSrID);
}

function getInwardStatus()
{
	return [0 => 'Pending', 1 => 'Approved', 2 => 'Rejected'];
}


function getFilename($fullpath, $uploaded_filename)
{
	$count = 1;
	$new_filename = $uploaded_filename;
	$firstinfo = pathinfo($fullpath);

	while (file_exists($fullpath))
	{
	  $info = pathinfo($fullpath);
	  $count++;
	  $new_filename = $firstinfo['filename']. '(' . $count . ')'. '.' . $info['extension'];
	  $fullpath = $info['dirname'] . '/' . $new_filename;
	}

	return $new_filename;
}


function humanTiming ($time)
{

	$time = time() - $time; // to get the time since that moment
	$time = ($time<1)? 1 : $time;

	$tokens = array (
		31536000 => 'year',
		2592000 => 'month',
		604800 => 'week',
		86400 => 'day',
		3600 => 'hour',
		60 => 'minute',
		1 => 'second'
	);

	foreach ($tokens as $unit => $text)
	{
		if ($time < $unit) continue;
		$numberOfUnits = floor($time / $unit);
		return $numberOfUnits.' '.$text.(($numberOfUnits>1)?'s':'');
	}
}


function removeDir($dir) {
	foreach (glob($dir . "/*.*") as $filename) {
		if (is_file($filename)) {
			unlink($filename);
		}
	}

	if (is_dir($dir . "feature")) {

		foreach (glob($dir . "feature/*.*") as $filename) {
			if (is_file($filename)) {
				unlink($filename);
			}
		}

		rmdir($dir . "feature");
	}

	rmdir($dir);
}

function sendHtmlMail($params)
{
	return false;
	$files = isset($params['files']) ? $params['files']:array();
	\Mail::send('emails.index', $params, function($message) use ($params, $files)
	{
		$message->from(env("FROM_EMAIL"),env("FROM_NAME"));
		$message->to($params['to'], '')->subject($params['subject']);
		if(count($files) > 0)
		{
			foreach($files as $file)
			{
				$message->attach($file['path']);
			}
		}
	});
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

// to generate random string number
function getRandomStringNumber($len = 30)
{
	// $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
	$chars = "0123456789";
	$r_str = "";
	for ($i = 0; $i < $len; $i++)
		$r_str .= substr($chars, rand(0, strlen($chars)), 1);

	if (strlen($r_str) != $len) {
		$r_str .= getRandomStringNumber($len - strlen($r_str));
	}

	return $r_str;
}

// for table heading sorting link
function getSortingLink($link, $heading, $field, $curSortBy = '', $curSortOrder = 'asc', $search_field = '', $search_val = '', $extra_params = '') {

	$qs = '?';
	if (strpos($link, '?') != false) {
		$qs = '&';
	}



	if ($field != $curSortBy) {
		$link .= $qs . 'sortBy=' . $field . '&sortOrd=asc';
	} elseif ($field == $curSortBy) {
		if ($curSortOrder == "asc") {
			$link .= $qs . 'sortBy=' . $field . '&sortOrd=desc';
		} elseif ($curSortOrder == "desc") {
			$link .= $qs . 'sortBy=' . $field . '&sortOrd=asc';
		} else {
			$link .= $qs . 'sortBy=' . $field . '&sortOrd=asc';
		}
	}

	if ($search_field != "" && $search_val != "") {
		$link .= '&search_field=' . $search_field . "&search_text=" . $search_val;
	}

	if ($extra_params != "") {
		$link .= "&" . $extra_params;
	}


	return '<a href="' . $link . '">' . $heading . '</a>';
}

function dateFormat($date, $format = '', $withTime = false) {

	if ($date == "-0001-11-30 00:00:00" || $date == "0000-00-00 00:00:00" || $date == "0000-00-00" || $date == "0000-00-00 00:00:00000000" || $date == "" || is_null($date))
	{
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

function downloadFile($filename, $filepath)
{
	$fsize = filesize($filepath);
	header('Pragma: public');
	header('Cache-Control: public, no-cache');
	header('Content-Type: ' . mime_content_type($filepath));
	header('Content-Length: ' . $fsize);
	header('Content-Disposition: attachment; filename="' . $filename . '"');
	header('Content-Transfer-Encoding: binary');
	readfile($filepath);
	exit;
}

function isDigits($quantity)
{
	return preg_match("/[^0-9]/", $quantity);
}

function displayPrice($price, $with_symbol = 1)
{
	if ($with_symbol == 1)
		return "$" . number_format($price, 2);
	else
		return number_format($price, 2);
}

function makeDir($path)
{
	if (!is_dir($path)) {
		mkdir($path);
		chmod($path, 0777);
	}
}

function get_month_name($month)
{
	$months = array(
		1 => 'January',
		2 => 'February',
		3 => 'March',
		4 => 'April',
		5 => 'May',
		6 => 'June',
		7 => 'July',
		8 => 'August',
		9 => 'September',
		10 => 'October',
		11 => 'November',
		12 => 'December'
	);

	return $months[$month];
}

function NVPToArray($NVPString)
{
	$proArray = array();

	while (strlen($NVPString))
	{
		// name
		$keypos = strpos($NVPString, '=');
		$keyval = substr($NVPString, 0, $keypos);
		// value
		$valuepos = strpos($NVPString, '&') ? strpos($NVPString, '&') : strlen($NVPString);
		$valval = substr($NVPString, $keypos + 1, $valuepos - $keypos - 1);
		// decoding the respose
		$proArray[$keyval] = urldecode($valval);
		$NVPString = substr($NVPString, $valuepos + 1, strlen($NVPString));
	}

	return $proArray;
}

/**
 * Website General Model Functions
 *
 */

function getRecordsFromSQL($sql, $returnType = "array")
{
	$result = \DB::select($sql);

	if($returnType == "array")
	{
		$result = json_decode(json_encode($result), true);
	}
	else
	{
		return $result;
	}
}

function getRecords($table, $whereArr, $returnType = "array")
{
	$result = \DB::table($table)->from($table);

	if(is_array($whereArr) && count($whereArr) > 0)
	{
		foreach($whereArr as $field => $value)
		{
			$result->where($field, $value);
		}
	}

	$result = $result->get();


	if($returnType == "array")
	{
		$result = json_decode(json_encode($result), true);
	}
	else
	{
		return $result;
	}
}

function prd($data)
{
	echo "<pre>";
	print_r($data);
	exit;
}

function setLocation($request, $locationId = '')
{
	if(!empty($locationId)) {
		$request->session()->put('location_id', $locationId);
	}
}

function getLocation()
{
	$value = Session::get('location_id');
	return $value;
}


function flattenDown($data, $index=0) {
	$elements = [];
	foreach($data as $element) {
		$elements[$element['id']] = str_repeat('-', $index).' '.$element['category'];
		if(!empty($element['children'])){
			$elements = $elements + flattenDown($element['children'], $index+1);
		}
	}
	return $elements;
}


function getoptionarray(){
	$tree = [];
	$nodeList = [];
	$menuItem = \DB::table('product_categories')->where(["product_categories.status"=>"1"])->get();
	foreach($menuItem as $row){
		$nodeList[$row->id] = array_merge((array) $row, array('children' => array()));
	}

	foreach ($nodeList as $nodeId => &$node) {
		if (!$node['parent_id'] || !array_key_exists($node['parent_id'], $nodeList)) {
			$tree[] = &$node;
		} else {
			$nodeList[$node['parent_id']]['children'][] = &$node;
		}
	}
	return $tree;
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

function getCurrentUrl() {
	$url = "";

	if (isset($_SERVER["SERVER_NAME"])) {
		$url = @($_SERVER["HTTPS"] != 'on') ? 'http://' . $_SERVER["SERVER_NAME"] : 'https://' . $_SERVER["SERVER_NAME"];
		$url .= ($_SERVER["SERVER_PORT"] !== 80) ? ":" . $_SERVER["SERVER_PORT"] : "";
		$url .= $_SERVER["REQUEST_URI"];
	}

	return $url;
}

function getUserIp() {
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

function saveApiRequest() {
	$url                        = getCurrentUrl();
	$ip                         = getUserIp();
	$input_params               = array();
	$input_params['inputs']     = \Request::all();
	$input_params['header']     = \Request::header();
	$data = [
		'api_url' => $url,
		'ip' => $ip,
		'input_params' => json_encode($input_params),
		'created_at' => \DB::raw('NOW()'),
		'updated_at' => \DB::raw('NOW()'),
		'token' => \Request::header('token'),
	];
	return $logId = \DB::table("api_visit_logs")->insertGetId($data);
}

/**
 * Update API Log function
 *
 * @return void
 * @author
 * */
function updateApiLog($logId, $formData) {

	\DB::table("api_visit_logs")->where('id', $logId)->update($formData);
}

function convertDateTimeToYmd($dateTime, $format = LIST_DATETIME_FORMAT) {
	$newDateTime = date_format(date_create_from_format(LIST_DATETIME_FORMAT, $dateTime), 'Y-m-d H:i:s');
	return $newDateTime;
}

function convertDateToYmd($date, $format = LIST_DATE_FORMAT) {
	$newDate = "";
	if(!empty($date)) {
		$newDate = date_format(date_create_from_format(LIST_DATE_FORMAT, $date), 'Y-m-d');
	}
	return $newDate;
}

function addhttp($url) {
	if ($url == "") {
		return 'javascript:void(0)';
	}
	if (!preg_match("~^(?:f|ht)tps?://~i", $url)) {
		$url = "http://" . $url;
	}
	return $url;
}

function calculateAge($date = "0000-00-00") {

	return \Carbon\Carbon::createFromFormat('Y-m-d', $date)->age;
}

function isJson($string) {
	json_decode($string);
	return (json_last_error() == JSON_ERROR_NONE);
}

function GetLocationByLatLong($lat, $lng)
{
	$url    = 'http://maps.googleapis.com/maps/api/geocode/json?latlng='.trim($lat).','.trim($lng).'&sensor=false';
	$json   = @file_get_contents($url);
	$data   = json_decode($json);
	$status = $data->status;
	$result = array();

	if($status == "OK") {
		$result = (isset($data->results[0]->address_components)?$data->results[0]->address_components:'');
		$result['address'] = '';

		if(!empty($result)) {
			for($i=0;$i<count($result); $i++) {

				if(isset($result[$i]->types[0]) && ($result[$i]->types[0] == 'street_number' || $result[$i]->types[0] == 'route' || $result[$i]->types[0] == 'sublocality' || $result[$i]->types[0] == 'sublocality_level_2')) {
					$result['address'] .= $result[$i]->long_name.",";
				}
				if(isset($result[$i]->types[0]) && $result[$i]->types[0] == 'postal_code') {
					$result['postal_code'] = (isset($result[$i]->long_name))?$result[$i]->long_name:'';
				}
				if(isset($result[$i]->types[0]) && $result[$i]->types[0] == 'locality') {
					$result['city'] = (isset($result[$i]->long_name))?$result[$i]->long_name:'';
				}
				if(isset($result[$i]->types[0]) && $result[$i]->types[0] == 'administrative_area_level_1') {
					$result['state'] = (isset($result[$i]->long_name))?$result[$i]->long_name:'';
					$result['state_short_name'] = (isset($result[$i]->short_name))?$result[$i]->short_name:'';
				}
				if(isset($result[$i]->types[0]) && $result[$i]->types[0] == 'country') {
					$result['country'] = $result[$i]->long_name;
				}
			}
			$result['address'] = (isset($result['address'])?rtrim($result['address'],","):'');
		}
		$result['landmark'] = (isset($data->results[0]->formatted_address)? trim($data->results[0]->formatted_address):'');
	}
	return $result;
}

/**
 * Generate image thumb function
 *
 * @return void
 * @author
 **/
function generateImageThumb($data = array())
{
	$sourceDir          = !empty($data['source_dir']) ? $data['source_dir'] : "";
	$destinationDir     = !empty($data['target_dir']) ? $data['target_dir'] : "";
	$filename           = !empty($data['filename']) ? $data['filename'] : "";
	$quality            = !empty($data['quality']) ? $data['quality'] : 100;
	$ratio_w            = !empty($data['ratio_w']) ? $data['ratio_w'] : "200";
	$ratio_h            = !empty($data['ratio_h']) ? $data['ratio_h'] : "200";

	$ratio = $ratio_w."x".$ratio_h;

	if($sourceDir == "" || $destinationDir == "" || $filename == "" || $quality == "" || $ratio == ""){
		return ["success" => 0, "msg" => "Invalid or missing request parameters"];
	}

	// create destination directory if not exists
	if (!file_exists($destinationDir)) {
		mkdir($destinationDir, 0777, true);
	}

	$sourcePath      = $sourceDir.$filename;
	$destinationPath = $destinationDir.$filename;

	if (!file_exists($sourcePath)) {
		return ["success" => 0, "msg" => "File not exists on the source path"];
	}

	// resize command
	$command = "convert $sourcePath -auto-orient -resize $ratio -quality $quality $destinationPath 2>&1";
	exec($command, $out);

	return ["success" => 1, "msg" => "Resized image successfully"];
}

function ShortText($text, $length, $stopanywhere=false) {
	//truncates a string to a certain char length, stopping on a word if not specified otherwise.
	if (strlen($text) > $length) {
		//limit hit!
		$text = substr($text,0,($length -3));
		if ($stopanywhere) {
			//stop anywhere
			$text .= '...';
		} else{
			//stop on a word.
			$text = substr($text,0,strrpos($text,' ')).'...';
		}
	}
	return $text;
}


function toSql($query)
{
	$sql = $query->toSql();
	foreach($query->getBindings() as $binding)
	{
	  $value = is_numeric($binding) ? $binding : "'".$binding."'";
	  $sql = preg_replace('/\?/', $value, $sql, 1);
	}
	return $sql;
}

function deviceType($request) {

	//Detect special conditions devices
	$iPod    = stripos($_SERVER['HTTP_USER_AGENT'],"iPod");
	$iPhone  = stripos($_SERVER['HTTP_USER_AGENT'],"iPhone");
	$iPad    = stripos($_SERVER['HTTP_USER_AGENT'],"iPad");
	$Android = stripos($_SERVER['HTTP_USER_AGENT'],"Android");
	$webOS   = stripos($_SERVER['HTTP_USER_AGENT'],"webOS");

	//do something with this information
	if( $iPod || $iPhone ){
		return "ios";
	}else if($iPad){
		return "ios";
	}else if($Android){
		return "android";
	}else if($webOS){
		return "web";
	}
}

function GetLatLongByLocation($location)
{
	$url    = 'https://maps.googleapis.com/maps/api/geocode/json?address='.trim($location).'&sensor=false';
	$json   = @file_get_contents($url);
	$data   = @json_decode($json);
	$status = isset($data->status)?$data->status:"FAIL";
	$result = array();
	if($status == "OK") {
		$result['lat']  = (isset($data->results[0]->geometry->location->lat)?$data->results[0]->geometry->location->lat:'');
		$result['lng']  = (isset($data->results[0]->geometry->location->lng)?$data->results[0]->geometry->location->lng:'');
	}
	return $result;
}

if (!function_exists('mime_content_type')) {

	function mime_content_type($filename) {

		$mime_types = array(
			'txt' => 'text/plain',
			'htm' => 'text/html',
			'html' => 'text/html',
			'php' => 'text/html',
			'css' => 'text/css',
			'js' => 'application/javascript',
			'json' => 'application/json',
			'xml' => 'application/xml',
			'swf' => 'application/x-shockwave-flash',
			'flv' => 'video/x-flv',
			// images
			'png' => 'image/png',
			'jpe' => 'image/jpeg',
			'jpeg' => 'image/jpeg',
			'jpg' => 'image/jpeg',
			'gif' => 'image/gif',
			'bmp' => 'image/bmp',
			'ico' => 'image/vnd.microsoft.icon',
			'tiff' => 'image/tiff',
			'tif' => 'image/tiff',
			'svg' => 'image/svg+xml',
			'svgz' => 'image/svg+xml',
			// archives
			'zip' => 'application/zip',
			'rar' => 'application/x-rar-compressed',
			'exe' => 'application/x-msdownload',
			'msi' => 'application/x-msdownload',
			'cab' => 'application/vnd.ms-cab-compressed',
			// audio/video
			'mp3' => 'audio/mpeg',
			'qt' => 'video/quicktime',
			'mov' => 'video/quicktime',
			// adobe
			'pdf' => 'application/pdf',
			'psd' => 'image/vnd.adobe.photoshop',
			'ai' => 'application/postscript',
			'eps' => 'application/postscript',
			'ps' => 'application/postscript',
			// ms office
			'doc' => 'application/msword',
			'rtf' => 'application/rtf',
			'xls' => 'application/vnd.ms-excel',
			'ppt' => 'application/vnd.ms-powerpoint',
			// open office
			'odt' => 'application/vnd.oasis.opendocument.text',
			'ods' => 'application/vnd.oasis.opendocument.spreadsheet',
		);

		$ext = strtolower(array_pop(explode('.', $filename)));
		if (array_key_exists($ext, $mime_types)) {
			return $mime_types[$ext];
		} elseif (function_exists('finfo_open')) {
			$finfo = finfo_open(FILEINFO_MIME);
			$mimetype = finfo_file($finfo, $filename);
			finfo_close($finfo);
			return $mimetype;
		} else {
			return 'application/octet-stream';
		}
	}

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
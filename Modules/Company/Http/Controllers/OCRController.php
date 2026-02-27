<?php

namespace Modules\Company\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Documents;
use App\Classes\AWS;
use DB;

class OCRController extends Controller
{
	public function textractDoc(Request $request)
	{
		$docType = (isset($request->docType) && !empty($request->docType)) ? $request->docType : '';
		if($docType == 'pan') {
			$pattern = "/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/";
		} elseif ($docType == 'cin') {
			$pattern = "/[0-9A-Za-z]/";
		} elseif ($docType == 'gst') {
			$pattern = "/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/";
		} elseif ($docType == 'aadhaar') {
			$pattern = "/^[2-9]{1}[0-9]{3}\\s[0-9]{4}\\s[0-9]{4}$/";
		} elseif ($docType == 'bank') {
			$pattern = "/^([A-Z]{4}[0][A-Z0-9]{6})$/";
		}
		$result = array();
		if(!empty($request->file('doc'))) {
			$fileContent = file_get_contents($_FILES['doc']['tmp_name']);
			$data = AWS::detectDocumentText($fileContent);
			if(!empty($data)) {
				foreach ($data as $key => $word) {
					$word = preg_replace('/[^A-Za-z0-9\s]/', '', $word);
					if(!preg_match($pattern, $word)) {
						continue;
					} else {
						$result['no'] = $word;
						break;
					}
				}
			}
		}
		return json_encode($result);
	}
}
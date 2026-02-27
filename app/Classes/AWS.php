<?php

namespace App\Classes;
use Aws\Textract\TextractClient;

class AWS {
 	
	/*
	Use  	: Authenticate Textract Client
	Date 	: 22 Aug 2023
	Author 	: Arun Baghel
	*/
	public static function TextractClient() {
		$textractClient = new TextractClient([
		    'version' => 'latest',
		    'region' => 'us-west-2', // pass your region
		    'credentials' => [
		        'key'    => env('AWS_TEXTRACT_ACCESS_KEY_ID'),
		        'secret' => env('AWS_TEXTRACT_SECRET_ACCESS_KEY')
		    ]
		]);
		return $textractClient;
	}

	public static function detectDocumentText($doc='') {
		$texts = [];
		if (!empty($doc)) {
			$textractClient = self::TextractClient();
			$result = $textractClient->detectDocumentText([
		        'Document' => [
		            'Bytes' => $doc,
		        ]
		    ]);
		    foreach ($result->get('Blocks') as $block) {
		        if ($block['BlockType'] === 'LINE') {
			        $texts[] = $block['Text'];
			    }
		    }
	    	foreach ($result->get('Blocks') as $block) {
		        if ($block['BlockType'] === 'WORD') {
			        $texts[] = $block['Text'];
			    }
		    }
		}
	    return $texts;
	}
}
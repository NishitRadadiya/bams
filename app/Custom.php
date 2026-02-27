<?php

namespace App;

/**
 * Custom Class.
 *
 * @subpackage custom class
 * @author     
 */

class Custom {

    public static function getCurrentLocations($user) {
        $locations = [];

        if ($user) {
            $user_type_id = $user->user_type_id;
            $location_id = $user->location_id;

            if ($user_type_id == \Config::get("app.admin_role_id")) {
                $locations = ['' => ''] + \App\Models\Location::getArrayList([]);
            } else {
                $locations = \App\Models\Location::getArrayList(['location_id' => $location_id]);
            }
        }

        return $locations;
    }

    public static function createThumnails($uploadPath, $filename) {
        $sizes = "150X150,200X200,250X250";
        $sizes = explode(',', $sizes);
        $orgFile = $uploadPath . $filename;

        foreach ($sizes as $size) {
            $temp = explode('X', $size);
            $thumbFile = $uploadPath . "thumb_" . $size . "_" . $filename;

            $w = isset($temp[0]) ? $temp[0] : 100;
            $h = isset($temp[1]) ? $temp[1] : 100;

            \Image::make($orgFile)
                    ->resize($w, $h)
                    ->save($thumbFile);
        }
    }

    public static function camelCase($str, array $noStrip = []) {
        // non-alpha and non-numeric characters become spaces
        $str = preg_replace('/[^a-z0-9' . implode("", $noStrip) . ']+/i', ' ', $str);
        $str = trim($str);
        // uppercase the first character of each word
        $str = ucwords($str);
        $str = str_replace(" ", "", $str);
        $str = lcfirst($str);

        return $str;
    }

    public static function sendHtmlMail($array) {

        $from_address       = env("MAIL_FROM_ADDRESS");
        $from_address_name  = env("MAIL_FROM_NAME");
        $reply_to           = env("REPLY_TO_EMAIL");
        $bccEmails          = array();
        
        if(isset($array['reply_to'])) {
            $reply_to = $array['reply_to'];
        }
        $toEmails[] = $array['to'];
        if(isset($array['ccEmails'])) {
            foreach($array['ccEmails'] as $em) {
                $toEmails[] =  $em;
            }
        }
        $array['from_address']  = $from_address;
        $array['to_emails']     = $toEmails;
        $array['bccEmails']     = $bccEmails;
        $emailTemplate = "emails.index";
        \Mail::send('emails.index', $array, function($message) use ($array,$from_address_name)
        {
            $message->from($array['from_address'], $from_address_name); 
            $message->sender($array['from_address'], $from_address_name);
            $message->to($array['to'], '')->subject($array['subject']);
            if(isset($array['ccEmails'])) {
                foreach($array['ccEmails'] as $em) {
                    $message->cc($em, '');
                }
            }
            if(isset($array['bccEmails']) && !empty($array['bccEmails'])) {
                foreach($array['bccEmails'] as $em) {
                    $message->bcc($em, 'SDU');
                }
            }
        });
        $ccEmailsTemp = "";
        if(isset($array['ccEmails'])) {
            $ccEmailsTemp = implode(",", $array['ccEmails']);
        }
    }
}
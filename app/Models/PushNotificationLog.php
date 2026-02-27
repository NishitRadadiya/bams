<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use DB;

class PushNotificationLog extends Model
{
	protected $table    		= "push_notification_logs";
	protected $primaryKey 		= 'id';
}
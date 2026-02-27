<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
	protected $table = 'company_settings';

   /*
	Use 	: Company Theme Color Save
	Date 	: 24/03/2025
	Author 	: Nishit
	*/
	public static function themeColor($request)
	{
		try {
			if (empty($request['company_id'])) {
				return false; 
			}

			$companySetting = self::firstOrNew([
				'company_id' => $request['company_id'],
				'key' => PRIMARY_COLOR 
			]);

			$companySetting->value = $request['themeValue'];
			$companySetting->save();

			return $companySetting->id; 
		} catch (\Exception $e) {
			\Log::error('Error saving primary color: ' . $e->getMessage());
			return false; 
		}
	}
	
}

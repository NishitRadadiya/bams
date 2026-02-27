<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
 
class VendorContactPerson extends Model implements Auditable
{
	use AuditableTrait;
	protected $table = 'vendor_contact_person';
	protected $primarykey = 'id';
	protected $guarded = ['id'];
	
	protected $timestemp = true;

	/*
		Use 	: Create Vendor Conatct Person
		Author	: KANAIYALAL CHENVA
		Date 	: 11-02-2022
	*/
	public static function StoreVendorContact($request)
	{
		try {
			$contacts		= (isset($request->contact) && (!empty($request->contact)) ? $request->contact : "");
			if (!is_array($contacts)) {
				$contacts 	= json_decode($request->contact, true);
			}
			VendorContactPerson::where('vendor_id', $request->vendor_id)->delete();
			if (!empty($contacts)) {
				foreach ($contacts as $data) {
					if ((isset($data["name"]) && !empty($data["name"])) && (isset($data["mobile"]) && !empty($data["mobile"])) ) {
						$person = new self;
						$person->vendor_id 			= (isset($request->vendor_id)   &&     !empty($request->vendor_id))  ? $request->vendor_id   : "";
						$person->contact_name 		= (isset($data["name"])         &&     !empty($data["name"]))       ? $data["name"]         : "";
						$person->contact_mobile 	= (isset($data["mobile"])       &&     !empty($data["mobile"]))     ? $data["mobile"]       : "";
						$person->contact_email 		= (isset($data["email"])        &&     !empty($data["email"]))      ? $data["email"]        : "";
						$person->status 			= (isset($data["status"])       &&     !empty($data["status"]))     ? $data["status"]       : true;
						$person->contact_type_id 	= (isset($data["contact_type_id"])       &&     !empty($data["contact_type_id"]))     ? $data["contact_type_id"] : "";
						if (!$person->save()) {
							return "error";
						}
					}
				}
			}
			return false;
		} catch (\Exception $e) {
			return $e;
		}
	}

	/*
		Use 	: delete conatct data
		Author	: KANAIYALAL CHENVA
		Date 	: 11-02-2022
	*/
	public static function DeleteUsers($vendorId)
	{
		try {
			if (isset($vendorId) && !empty($vendorId)) {
				$person=self::where('vendor_id', $vendorId)->get();
				$person->delete();
			}
		} catch (\Throwable $th) {
			return $th;
		}
	}

	/*
	Use 	: Contact Data
	Date 	: 28 Jun2 2022
	Author 	: Hasmukhi
	*/
	public static function ContactDetail($vendor_id){
		$contactData 			= VendorContactPerson::select('vendor_contact_person.*','CP.para_value as contact_type_name')
													->leftJoin('company_parameter as CP','CP.para_id','vendor_contact_person.contact_type_id')
													->where('vendor_id',$vendor_id)->get();
		return $contactData;
	}
}

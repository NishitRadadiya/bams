<?php

namespace Modules\Company\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Facades\LiveServices;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class VendorServices extends Model implements Auditable
{
	use AuditableTrait;
	protected $table 		= 'vendor_service_master';
	protected $primarykey 	= 'id';
	protected $guarded 		= ['id'];

	public 	$timestamps 	= 	false;

	/*
	Use 	: Autocomplate vendor Services
	Date 	: 16 August 2022
	Author 	: Arun
	*/
	public static function autoComplateVendorService($request) {
		$result 	= [];
		$terms 		= (isset($request->terms) && (!empty($request->terms)) ) ?  $request->terms : "";
		$fromPO		= (isset($request->fromPO) && (!empty($request->fromPO)) ? $request->fromPO : 0);
		$vendor_id	= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
		if(!empty($fromPO)) {
			$data 		= self::select('vendor_service_master.*')
							->leftjoin('vendor_service_map as MAP','vendor_service_master.id','=','MAP.service_id')
							->where('vendor_id',$vendor_id);
		} else {
			$data 		= self::select('*');
		}
		if(!empty($terms)) {
			$data->where(function($query) use ($terms) {
				$query->where("service_name","like","%".trim($terms)."%");
			});
		}
		$result = $data->get()->toArray();
		return $result;
	}

	/*
	Use 	: Save Vendor Services
	Date 	: 16 August 2022
	Author 	: Arun
	*/
	public static function StoreVendorServicesV2($request){
		try {
			$services		= (isset($request->service) && (!empty($request->service)) ? $request->service : "");
			$vendor_id		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			if (!is_array($services)) {
				$services 	= json_decode($request->service, true);
			}
			VendorServicesMap::where('vendor_id', $vendor_id)->delete();
			if (!empty($services)) {
				foreach ($services as $data) {
					if(isset($data['id']) && $data['id'] > 0){
						$services = new VendorServicesMap;
						$services->service_id 	= $data['id'];
						$services->vendor_id 	= $vendor_id;
						$services->created_at 	= now();
						$services->save();
					} else {
						$newservice = new self;
						$newservice->service_name = $data['service_name'];
						$newservice->status = 1;
						$newservice->created_at = now();
						if ($newservice->save()) {
							$services 				= new VendorServicesMap;
							$services->service_id	= $newservice->id;
							$services->vendor_id 	= $vendor_id;
							$services->created_at 	= now();
							$services->save();
						}
					}
				}
			}
			return false;
		} catch (\Exception $e) {
			\Log::channel('vendor')->error('Vendor Service Store Error:' . print_r($e, true));
			return $e;
		}
	}
	/*
	Use 	: Save Vendor Services
	Date 	: 16 August 2022
	Author 	: Arun
	*/
	public static function StoreVendorServices($request){
		try {
			$services		= (isset($request->service) && (!empty($request->service)) ? $request->service : "");
			$fromPO			= (isset($request->fromPO) && (!empty($request->fromPO)) ? $request->fromPO : 0);
			$vendor_id		= (isset($request->vendor_id) && (!empty($request->vendor_id)) ? $request->vendor_id : 0);
			if (!is_array($services)) {
				$services 	= json_decode($request->service, true);
			}
			(empty($fromPO))?VendorServicesMap::where('vendor_id', $vendor_id)->delete():'';
			$ids 			= [];
			$service_id 	= '';
			if (!empty($services)) {
				foreach ($services as $data) {
					if(isset($data['id']) && $data['id'] > 0){
						$services 				= new VendorServicesMap;
						$services->service_id 	= $data['id'];
						$services->vendor_id 	= $vendor_id;
						$services->created_at 	= now();
						$services->save();
					} else {
						$md5_service_name 		= md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $data['service_name'])));
						$result 		= self::where('md5_service_name',$md5_service_name)->first('id');
						if(!empty($result)) {
							$service_id 			= $result->id;
							$services 				= new VendorServicesMap;
							$services->service_id	= $service_id;
							$services->vendor_id 	= $vendor_id;
							$services->created_at 	= now();
							$services->save();
						} else {
							$newservice 				  = new self;
							$newservice->service_name 	  = $data['service_name'];
							$newservice->md5_service_name = $md5_service_name;
							$newservice->status 		  = 1;
							$newservice->created_at 	  = now();
							if ($newservice->save()) {
								$service_id 			= $newservice->id;
								$services 				= new VendorServicesMap;
								$services->service_id	= $service_id;
								$services->vendor_id 	= $vendor_id;
								$services->created_at 	= now();
								$services->save();
							}
						}
					}
					$ids[] = $service_id;
				}
			}
			$return = (!empty($fromPO))?$ids:false;
			return $return;
		} catch (\Exception $e) {
			\Log::channel('vendor')->error('Vendor Service Store Error:' . print_r($e, true));
			return $e;
		}
	}
	/*
	Use 	: Service list of Vendor
	Date 	: 16 August 2022
	Author 	: Arun
	*/
	public static function ServiceList($vendor_id,$service_ids=null){
		$serviceData 	= VendorServicesMap::select('vendor_service_map.service_id as id','VSM.service_name')
						->leftJoin('vendor_service_master as VSM','VSM.id','vendor_service_map.service_id')
						->where('vendor_service_map.vendor_id',$vendor_id)
						->where('VSM.status',1);
		if(!empty($service_ids)) {
			$serviceData 	= $serviceData->whereIn('vendor_service_map.service_id',$service_ids);
		}
		$serviceData 	= $serviceData->get();
		return $serviceData;
	}
}
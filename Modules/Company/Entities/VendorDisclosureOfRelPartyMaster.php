<?php

namespace Modules\Company\Entities;


use Illuminate\Database\Eloquent\Model;

class VendorDisclosureOfRelPartyMaster extends Model
{
    //
    protected 	$table 		=	'vendor_disclosure_of_rel_party_master';
    protected 	$guarded 	=	['id'];
    protected 	$primaryKey =	'id'; // or null

    public function GetChildData(){
        $this->hasMany(VendorDisclosureOfRelPartyMaster::class,"parent_id","id");
    }
    // /*
    // Use     : List Vendor Disclosure Of Related part  
    // Authro  : Axay Shah 
    // Date    : 08 Auguest 2022
    // */
    // public static function GetDropDownOfDisclosure(){
    //     $data = self::with('GetChildData')->all();
    //     return $data;
    // }

    /*
    Use     : Get disclosure data with value
    Authro  : Axay Shah 
    Date    : 08 Auguest 2022
    */
    public static function GetDisclosureDataByVendorID($vendor_id=0){
        $data = self::select("id","parent_id","text_value","data_type_name")->where("parent_id",0)->get();
        if(!empty($data)){
            foreach($data as $key => $value){
                if(!empty($vendor_id) && $vendor_id > 0){
                    $data[$key]['disclosure_value'] = \DB::table("vendor_disclosure_of_rel_party_mapping")->where("vendor_id",$vendor_id)->where("disclosure_id",$value['id'])->value('disclosure_value');
                } else {
                    $data[$key]['disclosure_value'] = 0;
                } 
                $child_data = self::select("id","parent_id","text_value","data_type_name")->where("parent_id",$value['id'])->get()->toArray();
                if(!empty($child_data)){
                    foreach($child_data as $ch_key => $ch_val){
                        if(!empty($vendor_id) && $vendor_id > 0){
                            $child_data[$ch_key]['disclosure_value'] = \DB::table("vendor_disclosure_of_rel_party_mapping")->where("vendor_id",$vendor_id)->where("disclosure_id",$ch_val['id'])->value('disclosure_value'); 
                        } else {
                            $child_data[$ch_key]['disclosure_value'] = '';
                        } 
                    }
                }
                $data[$key]['child_data'] = $child_data;
            }
        }
        return $data;
    }

    /*
    Use     : Save Disclosure Data of Vendor
    Authro  : Axay Shah 
    Date    : 08 Auguest 2022
    */
    public static function StoreVendorDisclosureData($request,$vendor_id=0,$disclosure_id,$disclosure_value){
        $disclosure_value = (isset($disclosure_value) && !empty($disclosure_value)) ? $disclosure_value : 0;
        if(!empty($disclosure_value) || is_numeric($disclosure_value)){
            \DB::table("vendor_disclosure_of_rel_party_mapping")->insert(array(
                "vendor_id"         => $vendor_id,
                "disclosure_id"     => $disclosure_id,
                "disclosure_value"  => $disclosure_value,
            ));
        }
    }

    /*
    Use     : Delete Disclosure Data of Vendor
    Authro  : Axay Shah 
    Date    : 08 Auguest 2022
    */
    public static function DeleteVendorDisclosureData($vendor_id=0){
        \DB::table('vendor_disclosure_of_rel_party_mapping')->where("vendor_id",$vendor_id)->delete();
    }
}

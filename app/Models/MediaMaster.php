<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage as FacadesStorage;
use Storage;

class MediaMaster extends Model
{
	protected $table        = 'media_master';
	protected $guarded      = ['id'];
	protected $primaryKey   = 'id'; // or null
	public $timestamps      = true;

	public function category_normal_img()
	{
		return $this->hasOne(CompanyCategoryMaster::class,'normal_img');
	}
	public function category_select_img()
	{
		return $this->hasOne(CompanyCategoryMaster::class,'select_img');
	}
	public function setAttribute($key, $value)
    {
    	parent::setAttribute($key, $value);
    	if($key=='mime_type' || $key=='server_name') {
        	$this->attributes[$key] = strtolower($value);
    	}
    }

	/*
	Use     : Insert Media record in media master table
	Author  : Axay Shah
	Date    : 25 Oct,2018
	*/ 
	public static function add($request)
	{
		$cityId      				= (isset($request->city_id) && !empty($request->city_id)) ? $request->city_id : 0;
		$mediaMaster 				= new MediaMaster();
		$mediaMaster->company_id 	= (isset(Auth()->user()->company_id) && !empty(Auth()->user()->company_id)) ? Auth()->user()->company_id : 0;
		$mediaMaster->city_id 	    = $cityId;
		$mediaMaster->original_name = ($request->original_name) ? $request->original_name   : "";
		$mediaMaster->server_name   = ($request->server_name)   ? $request->server_name     : "";
		$mediaMaster->image_path    = ($request->image_path)    ? $request->image_path      : "";
		$mediaMaster->save();
		return $mediaMaster;
	}

	/*
	Use     :  store image which is not matched in aws
	Author  :  Axay Shah
	Date    :  17 April,2019
	*/
	public static function AwsFailedImageUpload($request)
	{
		if($request->hasFile('image')) {
			$path = "/".PATH_AWS_FAILED_IMAGES;
			$file = $request->file('image');
			if(!is_dir(public_path($path))) {
				mkdir(public_path($path),0777,true);
			}
			$orignalImg     = "AWS_FAILED_USER_ID_".Auth()->user()->adminuserid."_".time().'.'.strtolower($file->getClientOriginalExtension());
			$file->move(public_path($path), $orignalImg);
		}
	}

	/*
	Use     :  Add Media Master Code
	Author  :  Axay Shah
	Date    :  17 June,2019
	*/
	public static function AddMedia($orignal,$server,$path,$companyId,$cityId=0)
	{
		$mediaMaster = new MediaMaster();
		$mediaMaster->company_id    = $companyId;
		// $mediaMaster->city_id       = $cityId;
		$mediaMaster->original_name = $orignal;
		$mediaMaster->server_name   = $server;
		$mediaMaster->image_path    = $path;
		if($mediaMaster->save()){
			return $mediaMaster->id;
		}
		return 0;
	}
	/*
	Use     :  Upload while Direct dispatch finalize in two folder
	Author  :  Axay Shah
	Date    :  17 June,2019
	*/
	public static function ImageUpload($request,$filedName,$path,$oldPath = 0,$withMedia=0)
	{
		if(isset($filedName) && !empty($filedName)){
			$File           = $request[$filedName];
			$Extenstion     = strtolower($File->getClientOriginalExtension());
			$OrignalName    = $filedName."_".time().".".$Extenstion;
			$ResizeName     = RESIZE_PRIFIX.$OrignalName;
			$img            = Image::make($File->getRealPath());
				$img->resize(RESIZE_HIGHT, RESIZE_WIDTH, function ($constraint) {
					$constraint->aspectRatio();
				})->save(public_path(PATH_IMAGE.'/'.$path.'/'.$ResizeName));
			$File->move(public_path(PATH_IMAGE.'/'.$path.'/'.$OrignalName));
			$media = self::AddMedia($OrignalName,$ResizeName,$path,Auth()->user()->company_id);
			return $media;
		}
	}

	/*
	Use     :  Upload while Direct dispatch finalize in two folder
	Author  :  Axay Shah
	Date    :  17 June,2019
	*/
	public function uploadImage($data=array())
	{
		$image      = $data['filename'];
		$imageName  = "media-".sha1($image->getClientoriginalName().time()). '.' . strtolower($image->getClientOriginalExtension());
		$uploadPath = (isset($data['path']) && (!empty($data['path'])) ? $data['path'] : "");
		if(!is_dir(public_path($uploadPath))) {
			mkdir(public_path($uploadPath),0777,true);
		}
		$image->move($uploadPath, $imageName);
		$mime_type 	= $image->getClientOriginalExtension();
		if(isset($data['type']) && !empty($data['type'])) {
			$type = $data['type'];
		} else {
			$type = 0;
		}
		$mediaData = self::create(array(    'server_name'	=> $imageName,
											'image_path' 	=> $uploadPath,
											'original_name'	=> $image->getClientoriginalName(),
											'user_id'		=> (isset($data['user_id'])?$data['user_id']:0),
											'media_type'	=> $type,
											'mime_type'		=> $mime_type,
											'company_id' 	=> (isset($data['company_id'])?$data['company_id']:0)));
		return $mediaData;
	}

	/*
	Use     :  Upload to Storage
	Author  :  Axay Shah
	Date    :  17 June,2019
	*/

	public function uploadImageToStorage($data=array())
	{
		$image      = $data['filename'];
		$imageName  = "media-".sha1($image->getClientoriginalName().time()). '.' . strtolower($image->getClientOriginalExtension());
		$uploadPath = (isset($data['path']) && (!empty($data['path'])) ? $data['path'] : "");
		if(!is_dir(storage_path('app/public/'.$uploadPath))) {
			mkdir(storage_path('app/public/'.$uploadPath),0777,true);
		}
		$mime_type 	= $image->getClientOriginalExtension();
		$image->move(storage_path('app/public/'.$uploadPath),$imageName);
		if(isset($data['type']) && !empty($data['type'])) {
			$type = $data['type'];
		} else {
			$type = 0;
		}
		$mediaData = self::create(array(    'server_name'	=> $imageName,
											'image_path' 	=> $uploadPath,
											'original_name'	=> $image->getClientoriginalName(),
											'user_id'		=> (isset($data['user_id'])?$data['user_id']:0),
											'media_type'	=> $type,
											'mime_type' 	=> $mime_type,
											'company_id' 	=> $data['company_id']));
		return $mediaData;
	}

	/*
	Use    : Get Image 
	Author : Hasmukhi
	Date   : 24 Feb 2020
	*/
	public static function getMediaById($id)
	{
		$rows   	= self::where('id',$id)->first();
		$url    	= "";
		$mime_type  = "";
		if($rows) {
			$server_path 	= storage_path("app/public/".$rows->image_path."/".$rows->server_name);
			if (file_exists($server_path)) {
				$url 			= (isset($rows->server_name) && (!empty($rows->server_name)) ? URl('/').Storage::url($rows->image_path."/".$rows->server_name) : "");
				$mime_type 		= (isset($rows->mime_type) && (!empty($rows->mime_type)) ? $rows->mime_type : "");
			} else {
				$url 			= url('/')."/assets/images/portrait/small/user.png";
				$mime_type 		= "jpg";
			}
		}
		$data = array(array('url' => $url,'mime_type' => $mime_type));
		return $data;
	}

	/*
	Use    : Get Storage Image 
	Author : Hasmukhi
	Date   : 24 Feb 2020
	*/
	public static function getMediaFromStorageById($id,$user_id = 0)
	{
		$rows   	= self::where('id',$id)->first();	
		$url    	= "";
		$mime_type  = "";

		if($rows) {
			$server_path 	= storage_path("app/public/".$rows->image_path."/".$rows->server_name);
			// Log::info(json_encode([
			// 		"file_path"		=> $server_path, 
			// 		"file_exists"	=> FacadesStorage::disk('public')->exists($rows->image_path."/".$rows->server_name),
			// 		"id"			=> $id,
			// 	])); // debug
		if (file_exists($server_path)) {
				$url 			= (isset($rows->server_name) && (!empty($rows->server_name)) ? URl('/').Storage::url($rows->image_path."/".$rows->server_name) : "");
				$mime_type 		= (isset($rows->mime_type) && (!empty($rows->mime_type)) ? $rows->mime_type : "");
			} else {
				$url 			= url('/')."/assets/images/portrait/small/user.png";
				$mime_type 		= "jpg";
			}
		}
		$data = array(array('url' => $url,'mime_type' => $mime_type));
		return $data;
	}

	/*
	Use     :  Upload Images
	Author  :  Axay Shah
	Date    :  18 Aug,2022
	*/
	public static function UploadMedia($request,$filedName,$path,$user_id=0,$company_id=0)
	{
		if(isset($filedName) && !empty($filedName))
		{
			$image      = $request->file($filedName);
			$imageName  = "media-".sha1(time().rand()). '.' . strtolower($image->getClientOriginalExtension());
			$uploadPath = (isset($path) && (!empty($path)) ? $path : "");
			if(!is_dir(storage_path('app/public/'.$uploadPath))) {
				mkdir(storage_path('app/public/'.$uploadPath),0777,true);
			}
			$mime_type 	= $image->getClientOriginalExtension();
			$image->move(storage_path('app/public/'.$uploadPath),$imageName);
			$type 		= 0;
			$mediaData = self::create(array('server_name'	=> $imageName,
											'image_path' 	=> $uploadPath,
											'original_name'	=> $image->getClientoriginalName(),
											'user_id'		=> $user_id,
											'media_type'	=> $type,
											'mime_type' 	=> $mime_type,
											'company_id' 	=> $company_id));
			return $mediaData;
		}
	}

	/*
	Use    : Get Storage Images Data 
	Author : Hasmukhi
	Date   : 24 Feb 2020
	*/
	public static function getUploadMediaById($id)
	{
		$rows   	= self::where('id',$id)->first();
		$url    	= "";
		$mime_type  = "";
		if($rows) {
			$url 		= (isset($rows->server_name) && (!empty($rows->server_name)) ? URl('/').Storage::url($rows->image_path."/".$rows->server_name) : "");
			$mime_type 	= (isset($rows->mime_type) && (!empty($rows->mime_type)) ? $rows->mime_type : "");
		}
		$data = array('url' => $url , 'mime_type' => $mime_type);
		return $data;
	}

	/*
	Use    : store Images Data 
	Author : Arun
	Date   : 23 NOv 2022
	*/
	public static function addMediaData($imageName,$uploadPath,$companyuserid,$type,$mime_type,$company_id)
	{
		$id 						= 0;
		$mediaData 					= new self;
		$mediaData->server_name		= $imageName;
		$mediaData->image_path 		= $uploadPath;
		$mediaData->original_name	= $imageName;
		$mediaData->user_id			= $companyuserid;
		$mediaData->media_type		= $type;
		$mediaData->mime_type 		= $mime_type;
		$mediaData->company_id 		= $company_id;
		if($mediaData->save()) {
			$id = $mediaData->id;
		}
		return $id;
	}

	public static function ImageUploadNew($request,$filedName,$path,$oldPath = 0,$withMedia=0)
	{
		if(isset($filedName) && !empty($filedName)){
			$file           = $request->file($filedName);
			$Extenstion     = strtolower($file->getClientOriginalExtension());
			$OrignalName    = $filedName."_".time().".".$Extenstion;
			
			if(!FacadesStorage::disk('public')->exists($path)){
				FacadesStorage::disk('public')->makeDirectory($path);
			}
			$file->storeAs($path, $OrignalName, 'public');
			$media = self::AddMedia($OrignalName,$OrignalName,$path,Auth()->user()->company_id);
			return $media;
		}
	}
}
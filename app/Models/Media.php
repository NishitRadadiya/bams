<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Validator;

class Media extends Model
{
		protected $table = RDADMIN_TBL_MEDIA;
		protected $fillable = ['id','user_id','media_title', 'media_type','image_filename','is_image_full_url','filename','is_filename_full_url'
		,'width','height','youtube_id','vimeo_id'];


		/**
		 * get Media List
		 * @param $user object, $request object
		 * @return Response
		*/
		public static function getMediaList($id)
		{
				$status = 1;
				$msg 	  = "Media List";
				$data 	= array();
				$rows 	= self::where('id',$id)->orderBy("id")->get();
				$i 		 = 0;
				foreach($rows as $row){
						if((string)$row->getImage()!=''){
								$data[$i]['id'] = $row->id;
								$data[$i]['media_title'] = (string) $row->media_title;
								$data[$i]['image'] = (string)$row->getImage();
								$i++;
						}
				}
				return  response()->json(['success' => $status, 'msg' => $msg, 'media_images' => $data]);
		}

		/**
		 * Add Image
		 * @param $user object, $request object
		 * @return Response
		*/
		public function uploadImage($data=array()){
			$image      = $data['filename'];
			$imageName  = "media-".sha1($image->getClientoriginalName().time()). '.' . $image->getClientOriginalExtension();
			$uploadPath = $this->uploadpath();
			$image->move($uploadPath, $imageName);
			if(isset($data['type']) && !empty($data['type'])) {
				$type = $data['type'];
			} else {
				$type = 0;
			}
			$mediaData = self::create(array(	'image_filename'=> $imageName,
												'filename'=> $imageName,
												'media_title'=>$image->getClientoriginalName(),
												'user_id'=> $data['user_id'],
												'media_type'=>$type));
			return $mediaData;
		}

		/**
		 * Add Multiple images
		 * @param $user object, $request object
		 * @return Response
		*/
		public static function uploadmultipleimages($request) {
			$media_id = '';
			if(!empty($request['files']) || !empty($request['docs'])){
					$files = (isset($request['docs']))?$request['docs']:$request['files'];
					foreach($files as $key=>$value){
						$image 			= $value;
						$imageName 		= "media-".sha1($image->getClientoriginalName().time()). '.' . $image->getClientOriginalExtension();
						$mediaObj 		= new Media();
						$uploadPath 	= $mediaObj->uploadpath();
						$image->move($uploadPath, $imageName);
						$media_type 	= (isset($request['docs']))?5:0;
						$insertMedia 	= array('image_filename'=> $imageName,'media_title'=>$image->getClientoriginalName(),'media_type'=>$media_type);
						$mediaData 		= self::create($insertMedia);
						$media_id 		= $mediaData->id;
					}
					return $media_id;
			}
	}

	 /**
		 * Remove Multiple images
		 * @param $user object, $request object
		 * @return Response
		*/
		public static function removemultipleimages($request){
				$status   = 0;
				$msg      = "Error, Media not added";
				$errors   = '';
				$validator= Validator::make($request->all(), array('media_id'=>'required'));
				if ($validator->fails()) {
								$errors = $validator->messages();

								$status = 0;
								$msg = "";

								foreach ($errors->all() as $message)
								{
										$msg .= $message . "\n\r";
								}
				} else {
					$mediaData = self::find($request['media_id']);
					if(empty($mediaData)) return ['success' => 0, 'msg' => 'Media Id does not exist'];
					$image_filename = $mediaData->image_filename;
					$created_at     = $mediaData->created_at;
					$isDeleted      = $mediaData->delete();
					if($isDeleted) {
							$date       = date('Y-m-d',strtotime($created_at));
							$dateArr    = explode('-', $date);
								$filePath = public_path().'/uploads' . DIRECTORY_SEPARATOR.'media'.DIRECTORY_SEPARATOR.$dateArr[0].DIRECTORY_SEPARATOR.$dateArr[1].DIRECTORY_SEPARATOR.$dateArr[2].DIRECTORY_SEPARATOR.$image_filename;
								if(is_file($filePath)) {
									 unlink($filePath);
								}
							$status ='1';
							$msg = 'Media deleted successfully';
					}
				}
			 return  response()->json(['success' => $status,'msg' => $msg,'errors' => $errors]);
	}

		/**
		 * Get Media
		 * @param $media object
		 * @return Response
		 */
		public function getMediaType()
		{
				$mediaType = 'image/png';
				if(!empty($this->image_filename))
				{
					$date 	= date('Y-m-d',strtotime($this->created_at));
			$dateArr = explode('-', $date);
			$filePath = public_path().'/uploads' . DIRECTORY_SEPARATOR.'media'.DIRECTORY_SEPARATOR.$dateArr[0].DIRECTORY_SEPARATOR.$dateArr[1].DIRECTORY_SEPARATOR.$dateArr[2].DIRECTORY_SEPARATOR.$this->image_filename;
			if(is_file($filePath)) {
				$mediaType = mime_content_type($filePath);
			}
				}
				return $mediaType;
		}

		/**
		 * Get Media
		 * @param $media object
		 * @return Response
		 */
		public function getImage()
		{
				$image = asset("images/no_image.jpg");
				if(!empty($this->image_filename))
				{
						$date 		= date('Y-m-d',strtotime($this->created_at));
						$dateArr 	= explode('-', $date);
						$filePath 	= public_path().'/uploads' . DIRECTORY_SEPARATOR.'media'.DIRECTORY_SEPARATOR.$dateArr[0].DIRECTORY_SEPARATOR.$dateArr[1].DIRECTORY_SEPARATOR.$dateArr[2].DIRECTORY_SEPARATOR.$this->image_filename;
						if(is_file($filePath))
						{
								$image = asset("uploads/media/".$dateArr[0]."/".$dateArr[1]."/".$dateArr[2]."/".$this->image_filename);
						}
				}
				return $image;
		}

		/**
		 * Get Default Media
		 * @param $media object
		 * @return Response
		 */
		public function getDefaultImage()
		{
				$image = asset("images/no_image.jpg");
				return $image;
		}

		public function getImagePath()
		{
				$image = asset("images/no_image.jpg");
				if(!empty($this->image_filename))
				{
						$date 		= date('Y-m-d',strtotime($this->created_at));
						$dateArr 	= explode('-', $date);
						$filePath 	= public_path().'/uploads' . DIRECTORY_SEPARATOR.'media'.DIRECTORY_SEPARATOR.$dateArr[0].DIRECTORY_SEPARATOR.$dateArr[1].DIRECTORY_SEPARATOR.$dateArr[2].DIRECTORY_SEPARATOR.$this->image_filename;
						if(is_file($filePath)) {
								$image = "uploads/media/".$dateArr[0]."/".$dateArr[1]."/".$dateArr[2]."/".$this->image_filename;
						}
				}
				return $image;
		}

		function uploadpath() {
			return 'uploads' . DIRECTORY_SEPARATOR.'media'.DIRECTORY_SEPARATOR.date('Y').DIRECTORY_SEPARATOR.date('m').DIRECTORY_SEPARATOR.date('d');
		}
}
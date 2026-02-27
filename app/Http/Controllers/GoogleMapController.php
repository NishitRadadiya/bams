<?php
/**
 * @author Jaimin Parikh jaimin.parikh@nrmpl.com
 * @purpose to get address from lat long via google map api
 * @created on 13-02-2025
 */
namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class GoogleMapController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lat'   => 'required',
            'long'  => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(["code"=>VALIDATION_ERROR,"message"=>"","data"=>$validator->errors()]);
        }else{
            $clientSecret 	= 'CtMMVTspdFP9JEdvNGYchqdj3ZV6BZXd';
            $appName     	= BRAND_NAME_SHORT_NAME;
            $date           = str_replace("-","_",date('Y-m-d'));//Get Today's date into YYYY_MM_DD fromat
            $userAgent   	= $appName."/".$date;
            $x_hash_key 	= $request->header('User-Agent');
            $hash 			= hash_hmac('sha256',$userAgent, $clientSecret);
            //Check if hash key is valid or not
            if($x_hash_key == $hash){
                $apiKey = env('GOOGLE_MAP_API_KEY');
                $lat = urlencode($request->input('lat'));
                $long = urlencode($request->input('long'));
                $url = "https://maps.googleapis.com/maps/api/geocode/json?key=$apiKey&latlng=$lat,$long";

                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, $url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                $response = curl_exec($curl);
                if (curl_errno($curl)) {
                    $error = curl_error($curl);
                    curl_close($curl);
                    throw new Exception("cURL Error: $error");
                }
                curl_close($curl);
                // Decode the JSON response
                $responseData = json_decode($response, true);
                if ($responseData['status'] === 'OK') {
                    $results = $responseData;
                    return response()->json(["code"=>SUCCESS,"message"=>"","data"=>$results]);
                } else {
                    throw new Exception("Error fetching data: " . $responseData['status']);
                }
            }else{
                return response()->json(["code"=>CODE_UNAUTHORISED,"message"=>UNAUTHORIZED_ACCESS_MESSAGE,"data"=>[]]);
            }
        }
    }
}

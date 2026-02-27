<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleMapController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::any('/app-version',function(){
    \Log::info("######## VERSION API CALL START ##########".date("Y-m-d H:i:s"));
    $data = array("ANDROID_APP_VERSION" => ANDROID_APP_VERSION ,"IOS_APP_VERSION"=>IOS_APP_VERSION);
    \Log::info("######## VERSION API CALL END ##########".date("Y-m-d H:i:s"));
    return sendResponse($data,"Success");
})->name("app-version");
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post("google-map", [GoogleMapController::class,"index"])->name('google-map'); //Added By Jaimin @since 13-02-2025
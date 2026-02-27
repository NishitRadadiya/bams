<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
use App\Models\NetSuitApiLogMaster;
use App\Models\NetSuitMasterDataProcessMaster;
use Modules\Company\Entities\VendorMaster;
// use Mail;
Route::get('/', function () {
	return redirect()->route('company');
});

Route::get('/ApprovePoInBulk', function () {
	Artisan::call('ApprovePoInBulk');
});

Route::get('send-email', function () {
	Artisan::call('SendLoginCredentionalEmail');
})->name('send-mail');
Route::get('update-manully-password/{code}', function ($code) {
	$array 		= array($code);
	$user 		= \DB::table("company_user")->whereIn("orange_hrms_code",$array)->get()->toArray();
	if(!empty($user)){
		foreach($user as $key => $value){
			$ornage 	= trim($value->orange_hrms_code);
			$password 	= Hash::make($value->orange_hrms_code);
			$t = \DB::table("company_user")->where('companyuserid', $value->companyuserid)
			->update(['password' => $password,'username' =>  $value->orange_hrms_code]);
			echo $t;
		}
	}
})->name('update-password');
Route::get('send-email-to-vendor', function () {
	try{
		return false;
		$FromEmail 		= array("Email"=>"do-not-reply.letsrecycle.co.in","Name"=>"BAMS");
		$CCEmail 		= "helpdesk-bams@nepra.co.in";
		$Subject 		= "Important communication from NEPRA regarding Digital Platform BAMS";
		$emails 		= VendorMaster::whereNotNull("email")->where("status",1)->where("is_approved",1)->orderBy("id","ASC")->pluck("email")->toArray();

		if(!empty($emails)){
			foreach($emails as $value){
				$ToEmail 			= trim(strtolower($value));
				if(!empty($ToEmail)){
					$sendEmail      = Mail::send("emails.sendVendorInfo", array(),function ($message) use ($ToEmail,$CCEmail,$FromEmail,$Subject) {
						$message->from($FromEmail['Email'], $FromEmail['Name']);
						$message->to(array($ToEmail));
						$message->subject($Subject);
						// $message->bcc("helpdesk-bams@nepra.co.in");
						$message->bcc($CCEmail);
						$message->attach(public_path("VendorTrainingModule-BAMS.pptx"));
						
					});
				}
				\Log::info("#email sent to ".$value);
			}
		}
	}catch(\Exception $e){
		echo $e->getMessage();
		exit;
	}
})->name('send-mail-info');

Route::get('collect-invoice-document', function () {
	Artisan::call('CollectInvoiceDocument');
})->name('collect-invoice-document');

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CaseHistoryDetails;
use App\Models\Parameter;
use Mail;
class SendLoginCredentionalEmail extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'SendLoginCredentionalEmail';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'To Send Login Details to Company User';

	/**
	 * Create a new command instance.
	 *
	 * @return void
	 */
	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Execute the console command.
	 *
	 * @return mixed
	 */
	public function handle()
	{
		echo "\r\n--StartTime::".date("Y-m-d H:i:s")."--\r\n";
		// $array 		= array('NRMPL0110','NRMPL0273','NRMPL0399','NRMPL0357','NRMPL0336','NRMPL0233','NRMPL0327','NRMPL0201','NRMPL0402','NRMPL0418','NRMPL0145','NRMPL0356','NRMPL0361','NRMPL0407','NRMPL0299','NRMPL0335','NRMPL0360','NRMPL0385','NRMPL0392','NRMPL0282','NRMPL0366','NRMPL0101','NRMPL0211','NRMPL0313','NRMPL0259','NRMPL0347','NRMPL0412','NRMPL0305');
		$array 			= array('NRMPL0158','NRMPL0315','NRMPL0325','NRMPL0393','NRMPL0286','NRMPL0021','NRMPL0376','NRMPL0420','NRMPL0406','NRMPL0293','NRMPL0373','NRMPL0260','NRMPL0012','NRMPL0294','NRMPL0263','NRMPL0184','NRMPL0323','NRMPL0205','NRMPL0003','NRMPL0001','NRMPL0027','NRMPL0002','NRMPL0376','NRMPL0109','NRMPL0182','NRMPL0302','NRMPL0389','NRMPL0418','NRMPL0405','NRMPL0347','NRMPL0430');
		$array 			= array('NRMPL0008', 'NRMPL0236', 'NRMPL0344', 'NRMPL0275');
		$FromEmail 		= array("Email"=>"info@nepra.co.in","Name"=>"BAMS");
		$UserData 		= \DB::table("company_user")->whereIn("orange_hrms_code",$array)->get()->toArray();
		if($UserData){
			foreach($UserData as $key => $value){


			$firstname 		= $value->firstname;	
			$lastname 		= $value->lastname;
			$username 		= $value->username;
			$password 		= $value->username;
			$ToEmail 		= array($value->email);
			if(!empty($ToEmail)){
				$CCEmail 		= "axay.shah@nepra.co.in";
				$Subject 		= "BAMS login credentials";
				$sendEmail      = Mail::send("company_register",array("firstname"=>$firstname,"lastname"=>$lastname,"username"=>$username,"password"=>$username), function ($message) use ($ToEmail,$CCEmail,$FromEmail,$Subject) {
						$message->from($FromEmail['Email'], $FromEmail['Name']);
						$message->to($ToEmail);
						$message->subject($Subject);
						$message->bcc($CCEmail);
					});
				}
			}
			
		}
		echo "\r\n--EndTime::".date("Y-m-d H:i:s")."--\r\n";
	}
}
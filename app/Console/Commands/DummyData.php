<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CaseHistoryDetails;
use App\Models\Parameter;

class DummyData extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'DummyData';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Console To Save Dummy Data';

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

		// $rowcounter 		= 1;
		// $GENDERTYPES		= Parameter::retrieveParamerList(PARA_GENDER_TYPE_ID);
		// $AGEGROUPS			= Parameter::retrieveParamerList(PARA_AGE_RANGE_TYPE_ID);
		// while ($rowcounter <= 100) {
		// 	$case_history_id	= $this->getCaseHisoryID();
		// 	$case_date 			= $this->getCaseDate();
		// 	$gender_type 		= $this->getRandomID($GENDERTYPES);
		// 	$age_group 			= $this->getRandomID($AGEGROUPS);
		// 	$name_of_person 	= $this->getNameOfPerson();

		// 	$NewCaseHistoryDetails 						= new CaseHistoryDetails;
		// 	$NewCaseHistoryDetails->case_history_id 	= $case_history_id;
		// 	$NewCaseHistoryDetails->para_gender_type_id = $gender_type;
		// 	$NewCaseHistoryDetails->para_age_type_id 	= $age_group;
		// 	$NewCaseHistoryDetails->name_of_person 		= $name_of_person;
		// 	$NewCaseHistoryDetails->para_case_type_id 	= DEATH_CASE_PARA_ID;
		// 	$NewCaseHistoryDetails->case_date 			= date("Y-m-d",strtotime($case_date));
		// 	$NewCaseHistoryDetails->case_status_date 	= date("Y-m-d",strtotime($case_date));
		// 	$NewCaseHistoryDetails->created_by			= 1;
		// 	$NewCaseHistoryDetails->updated_by			= 1;
		// 	$NewCaseHistoryDetails->save();
		// 	$rowcounter++;
		// }
		echo "\r\n--EndTime::".date("Y-m-d H:i:s")."--\r\n";
	}

	private function getCaseHisoryID()
	{
		return rand(1,2);
	}

	private function getCaseDate()
	{
		$Month 	= rand(3,5);
		$Date 	= rand(1,31);
		$Year 	= 2020;
		if (checkdate($Month,$Date,$Year)) {
			return $Year."-".$Month."-".$Date;
		} else {
			date("Y-m-d");
		}
	}

	private function getRandomID($array)
	{
		return array_rand($array,1);
	}

	private function getNameOfPerson()
	{
		return "NAME OF PERSON - ".rand();
	}
}
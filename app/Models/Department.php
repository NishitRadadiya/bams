<?php
/**
 * Kalpak Prajapati Copyright (c) 2018.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;
use DataTables;
use App\Models\DepartmentReporting;
use App\Models\Designation;
use App\Models\DesignationReporting;

class Department extends Model {

	protected $table = 'department';
	protected $guarded = ['id'];


	/*
	Use 	: upload department
	Date 	: 24 Nov 2021
	Author 	: Hasmukhi
	*/
	public static function uploadDepartment($request){
		
			$headerCsv  = [
				'name','name_md5'
			];
			$filename = 'Department-KP.csv';
			$filepath = public_path("/".$filename);
			$importData_arr = array();
			$i = 0;
			$file = fopen($filepath,"r");
			while (($filedata = fgetcsv($file, 100,",")) !== FALSE) {
				$num = count($filedata);
				 
				// Skip first row (Remove below comment if you want to skip the first row)
				if($i == 0){
					$i++;
					continue; 
				}
				for ($c=0; $c < $num; $c++) {
					$importData_arr[$i][] = $filedata [$c];
				}
				$i++;
			}
			fclose($file);
			$count = 0;
			foreach($importData_arr as $importData){
				
				$insertData = array(
				   "name"=>$importData[0],
				   "name_md5"=>md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[0]))),
				   "status"=>1,
				);
				self::create($insertData);
		  	}
		
	}

	/*
	Use 	: department reporting
	Date 	: 24 Nov 2021
	Author 	: Hasmukhi
	*/
	public static function uploadDepartmentReporting($request){
		
			$headerCsv  = [
				'department_name','sub_department_name'
			];
			$filename = 'DepartmentReporting-KP.csv';
			$filepath = public_path("/".$filename);
			$importData_arr = array();
			$i = 0;
			$file = fopen($filepath,"r");
			while (($filedata = fgetcsv($file, 100,",")) !== FALSE) {
				$num = count($filedata);
				 
				// Skip first row (Remove below comment if you want to skip the first row)
				if($i == 0){
					$i++;
					continue; 
				}
				for ($c=0; $c < $num; $c++) {
					$importData_arr[$i][] = $filedata [$c];
				}
				$i++;
			}
			fclose($file);
			$count = 0;
			foreach($importData_arr as $importData){
					
				$department_id 				= self::where("name_md5",md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[1])))  )->value('id');
				$reporting_department_id 	= self::where("name_md5",md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[0])))  )->value('id');

				if(!empty($department_id)){
					$insertData = array(
					   "department_id"				=> $department_id,
					   "reporting_department_id"	=> $reporting_department_id,
					);

					DepartmentReporting::create($insertData);
				}
		  	}
		
	}

	/*
	Use 	: upload designation
	Date 	: 24 Nov 2021
	Author 	: Hasmukhi
	*/
	public static function uploadDesignation($request){
		
			$headerCsv  = [
				'designation','department'
			];
			$filename = 'Designation-KP.csv';
			$filepath = public_path("/".$filename);
			$importData_arr = array();
			$i = 0;
			$file = fopen($filepath,"r");
			while (($filedata = fgetcsv($file, 100,",")) !== FALSE) {
				$num = count($filedata);
				 
				// Skip first row (Remove below comment if you want to skip the first row)
				if($i == 0){
					$i++;
					continue; 
				}
				for ($c=0; $c < $num; $c++) {
					$importData_arr[$i][] = $filedata [$c];
				}
				$i++;
			}
			fclose($file);
			$count = 0;
			foreach($importData_arr as $importData){
				$importData[0];
				$designation = Designation::where(\DB::raw('LOWER(REPLACE(name," ",""))'),str_replace(' ', '', strtolower($importData[0])))->value('name');
				$department_id = self::where("name_md5",md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[1]))))->value('id');

				$insertData = array(
				   "name"=>$importData[0],
				   "name_md5"=>md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[0]))),
				   "department_id"=>$department_id,
				   "status"=>1,
				);
				$Designation 				= Designation::where("name_md5",md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[0])))  )->where('department_id',$department_id)->first();
				if(!empty($department_id)){
					if(empty($Designation)){
						$Designation 					= new Designation();
					}
					$Designation->name 				= $importData[0];
					$Designation->name_md5 			= md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[0])));
					$Designation->department_id 	= $department_id;
					$Designation->status 			= 1;
					$Designation->save();
				} else {
					echo $importData[1];
				}
		  	}
		
	}

	/*
	Use 	: department reporting
	Date 	: 24 Nov 2021
	Author 	: Hasmukhi
	*/
	public static function uploadDesignationReporting($request){
		
			$headerCsv  = [
				'designation','reporting_designation'
			];
			$filename = 'DesignationReporting-KP.csv';
			$filepath = public_path("/".$filename);
			$importData_arr = array();
			$i = 0;
			$file = fopen($filepath,"r");
			while (($filedata = fgetcsv($file, 100,",")) !== FALSE) {
				$num = count($filedata);
				 
				// Skip first row (Remove below comment if you want to skip the first row)
				if($i == 0){
					$i++;
					continue; 
				}
				for ($c=0; $c < $num; $c++) {
					$importData_arr[$i][] = $filedata [$c];
				}
				$i++;
			}
			fclose($file);
			$count = 0;
			foreach($importData_arr as $importData){
					
				$designation_id 			= Designation::where("name_md5",md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[0])))  )->value('id');
				$reporting_designation_id 	= Designation::where("name_md5",md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[1])))  )->value('id');

				if(!empty($designation_id) && (!empty($reporting_designation_id))){
					$insertData = array(
					   "designation_id"				=> $designation_id,
					   "reporting_designation_id"	=> $reporting_designation_id,
					);

					DesignationReporting::create($insertData);
				}
		  	}
		
	}

	/*
	Use 	: upload Supervisor Department Reporting
	Date 	: 24 Nov 2021
	Author 	: Hasmukhi
	*/
	public static function uploadDepartmentReportingWithSupervisor($request){
		
		$headerCsv  = [
			'emp_code','designation','department','orange_hrms_code_manager'
		];
		

		$filename = 'supervisor_data.csv';
		$filepath = public_path("/".$filename);
		$importData_arr = array();
		$i = 0;
		$file = fopen($filepath,"r");
		while (($filedata = fgetcsv($file, 100,",")) !== FALSE) {
			$num = count($filedata);
			 
			// Skip first row (Remove below comment if you want to skip the first row)
			if($i == 0){
				$i++;
				continue; 
			}
			for ($c=0; $c < $num; $c++) {
				$importData_arr[$i][] = $filedata [$c];
			}
			$i++;
		}
		fclose($file);
		$count = 0;
		foreach($importData_arr as $importData){
			$designation_id 		= Designation::where("name_md5",md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[1]))) )->value('id');
			$department_id 			= self::where("name_md5",md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[2]))) )->value('id');
			$orange_hrms_code_manager = CompanyUser::where('orange_hrms_code',$importData[3])->value('companyuserid');
			
			if(!empty($designation_id) && (!empty($department_id)) && (!empty($orange_hrms_code_manager)) ) {
				$CompanyUser 					= CompanyUser::where('orange_hrms_code',$importData[0])->first();
				if(!empty($CompanyUser)) {
					$CompanyUser->department_id 	= $department_id;
					$CompanyUser->designation_id 	= $designation_id;
					$CompanyUser->reporting_to 		= $orange_hrms_code_manager;
					$CompanyUser->save();
				}
			}
	  	}
	}
	
	/*
	Use 	: upload Supervisor
	Date 	: 24 Nov 2021
	Author 	: Hasmukhi
	*/
	public static function uploadSupervisor($request){
		
		$headerCsv  = [
			'emp_code','designation','department','orange_hrms_code_manager'
		];
		

		$filename = 'supervisor_data_nespl.csv';
		$filepath = public_path("/".$filename);
		$importData_arr = array();
		$i = 0;
		$file = fopen($filepath,"r");
		while (($filedata = fgetcsv($file, 100,",")) !== FALSE) {
			$num = count($filedata);
			 
			// Skip first row (Remove below comment if you want to skip the first row)
			if($i == 0){
				$i++;
				continue; 
			}
			for ($c=0; $c < $num; $c++) {
				$importData_arr[$i][] = $filedata [$c];
			}
			$i++;
		}
		fclose($file);
		$count = 0;
		foreach($importData_arr as $importData){
			
			// $designation_id = Designation::where(\DB::raw('LOWER(REPLACE(name," ",""))'),str_replace(' ', '', strtolower($importData[1])))->value('id');
			// $department_id = self::where(\DB::raw('LOWER(REPLACE(name," ",""))'),str_replace(' ', '', strtolower($importData[2])))->value('id');
			// $reporting_manager_id = Supervisor::where(\DB::raw('LOWER(REPLACE(CONCAT(first_name," ",last_name)," ",""))'),str_replace(' ', '', strtolower($importData[3])))->value('id');

			$designation_id 		= Designation::where("name_md5",md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[1]))) )->value('id');
			$department_id 			= self::where("name_md5",md5(strtolower(preg_replace('/[^a-zA-Z0-9-_\.]/','', $importData[2]))) )->value('id');
			$reporting_manager_id 	= Supervisor::where('orange_hrms_code',$importData[3])->value('id');
			$SupervisorData 		= Supervisor::where('orange_hrms_code',$importData[0])->first();
			if(!empty($SupervisorData)){
				$SupervisorData->department_id 	= $department_id;
				$SupervisorData->designation_id = $designation_id;
				$SupervisorData->reporting_to 	= $reporting_manager_id;
				$SupervisorData->save();
			}
	  	}
	}

	/*
	Use 	: upload department
	Date 	: 24 Nov 2021
	Author 	: Hasmukhi
	*/
	public static function uploadSupervisorData($request){
		
		$headerCsv  = [
			'id','code','orange_hrms_code'
		];		

		$filename = 'supervisor-password.csv';
		$filepath = public_path("/".$filename);
		$importData_arr = array();
		$i = 0;
		$file = fopen($filepath,"r");
		while (($filedata = fgetcsv($file, 100,",")) !== FALSE) {
			$num = count($filedata);
			 
			// Skip first row (Remove below comment if you want to skip the first row)
			if($i == 0){
				$i++;
				continue; 
			}
			for ($c=0; $c < $num; $c++) {
				$importData_arr[$i][] = $filedata [$c];
			}
			$i++;
		}
		fclose($file);
		$count = 0;
		foreach($importData_arr as $importData){
			
			$SupervisorData = Supervisor::where('id',$importData[0])->first();
			//dd($SupervisorData);
			if(!empty($SupervisorData)){
				$SupervisorData->password 		= (!empty($importData[2])) ? bcrypt($importData[2]) : "";
				$SupervisorData->save();
			}
	  	}
	}
	public static function getAll()
	{
		$department = self::orderBy("name","ASC")->get();
		return $department;
	}
		
}
<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Mail;
use DB;
class GenerateRoleRightsCSV extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'GenerateRoleRightsCSV';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'GenerateRoleRightsCSV';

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
		$this->GenerateRoleRightCSV();
		echo "\r\n--EndTime::".date("Y-m-d H:i:s")."--\r\n";
	}

	public function GenerateRoleRightCSV()
	{
		$arrGroupMaster 	= "SELECT company_groupmaster.group_id, company_groupmaster.group_desc FROM company_groupmaster WHERE status = 'Active'";
		$GroupMaster 		= DB::select($arrGroupMaster);
		$arrHeader 			= "";
		$arrGroupMasters 	= array();
		if (!empty($GroupMaster)) {
			$seperator = ",";
			$arrHeader .= "MenuID, MenuItem";
			foreach ($GroupMaster as $GroupMasterRow) {
				$arrGroupMasters[$GroupMasterRow->group_id] = $GroupMasterRow->group_desc;
				$arrHeader .= $seperator.$GroupMasterRow->group_desc;
			}
		}

		$arrGroupTrns 	= "SELECT group_id,trnid FROM company_group_rights_trn order by group_id asc";
		$TransRows 		= DB::select($arrGroupTrns);
		$arrGroupTrn 	= array();
		if (!empty($TransRows)) {
			foreach ($TransRows as $TransRow) {
				if (!isset($arrGroupTrn[$TransRow->group_id])) {
					$arrGroupTrn[$TransRow->group_id] = array();
				}
				array_push($arrGroupTrn[$TransRow->group_id], $TransRow->trnid);
			}
		}
		$AdminTransaction 		= "SELECT company_transaction.trnid, company_transaction.menutitle FROM company_transaction WHERE showtrnflg = 'Y'";
		$AdminTransactionRows 	= DB::select($AdminTransaction);
		$arrRights 				= "";
		if (!empty($AdminTransactionRows)) {
			foreach ($AdminTransactionRows as $AdminTransactionRow) {
				$seperator = ",";
				$arrRights .= $AdminTransactionRow->trnid.",".$AdminTransactionRow->menutitle;
				foreach ($arrGroupMasters as $GroupId=>$GroupName) {
					if (isset($arrGroupTrn[$GroupId]) && in_array($AdminTransactionRow->trnid, $arrGroupTrn[$GroupId])) {
						$arrRights .= $seperator."Y";
					} else {
						$arrRights .= $seperator."N";
					}
				}
				$arrRights .= "\r\n";
			}
		}
		$filename = "/var/www/vhosts/nepra.co.in/bams.nepra.co.in/storage/role-rights.csv";
		$fp = fopen($filename,"w+");
		fwrite($fp,$arrHeader."\r\n".$arrRights);
		fclose($fp);
	}
}
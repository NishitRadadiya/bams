<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Modules\Company\Entities\VendorPOInvoiceMaster;
use App\Models\MediaMaster;
use Illuminate\Support\Facades\Storage;
class CollectInvoiceDocument extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'CollectInvoiceDocument';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Collect Invoice Document';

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
	public function handle(Request $request)
	{
		ini_set('max_execution_time', 1000);
		echo "\r\n--StartTime::".date("Y-m-d H:i:s")."--\r\n";
		$InvoiceNumbers 	= array();
		$invoiceData = VendorPOInvoiceMaster::select('invoice_reference_no','invoice_copy','eway_bill','delivery_chalan','built_in','webridge','front_stamp','back_stamp')->whereIn('invoice_reference_no',$InvoiceNumbers)->get();
		if (!empty($invoiceData)) {
			foreach ($invoiceData as $key => $invoice_docs) {
				if(!empty($invoice_docs->invoice_copy)){
					$doc_info = MediaMaster::select('server_name','image_path')->where('id',$invoice_docs->invoice_copy)->first();
					$sourcePath1 	= storage_path("app/public/".$doc_info->image_path."/".$doc_info->server_name);
					if (file_exists($sourcePath1)) {
						$destinationPath1 	= 'app/public/invoice_docs/'.$invoice_docs->invoice_reference_no.'/invoice_copy';
						if(!is_dir(storage_path($destinationPath1))) {
							mkdir(storage_path($destinationPath1),0777,true);
						}
						$destinationPath1 = storage_path($destinationPath1);
						shell_exec("cp $sourcePath1 $destinationPath1 2>&1");
					}
				}
				if(!empty($invoice_docs->eway_bill)){
					$doc_info = MediaMaster::select('server_name','image_path')->where('id',$invoice_docs->eway_bill)->first();
					$sourcePath2 	= storage_path("app/public/".$doc_info->image_path."/".$doc_info->server_name);
					if (file_exists($sourcePath2)) {
						$destinationPath2 	= 'app/public/invoice_docs/'.$invoice_docs->invoice_reference_no.'/eway_bill';
						if(!is_dir(storage_path($destinationPath2))) {
							mkdir(storage_path($destinationPath2),0777,true);
						}
						$destinationPath2 = storage_path($destinationPath2);
						shell_exec("cp $sourcePath2 $destinationPath2 2>&1");
					}
				}
				if(!empty($invoice_docs->delivery_chalan)){
					$doc_info = MediaMaster::select('server_name','image_path')->where('id',$invoice_docs->delivery_chalan)->first();
					$sourcePath3 	= storage_path("app/public/".$doc_info->image_path."/".$doc_info->server_name);
					if (file_exists($sourcePath3)) {
						$destinationPath3 	= 'app/public/invoice_docs/'.$invoice_docs->invoice_reference_no.'/delivery_chalan';
						if(!is_dir(storage_path($destinationPath3))) {
							mkdir(storage_path($destinationPath3),0777,true);
						}
						$destinationPath3 = storage_path($destinationPath3);
						shell_exec("cp $sourcePath3 $destinationPath3 2>&1");
					}
				}
				if(!empty($invoice_docs->built_in)){
					$doc_info = MediaMaster::select('server_name','image_path')->where('id',$invoice_docs->built_in)->first();
					$sourcePath4 	= storage_path("app/public/".$doc_info->image_path."/".$doc_info->server_name);
					if (file_exists($sourcePath4)) {
						$destinationPath4 	= 'app/public/invoice_docs/'.$invoice_docs->invoice_reference_no.'/bilty';
						if(!is_dir(storage_path($destinationPath4))) {
							mkdir(storage_path($destinationPath4),0777,true);
						}
						$destinationPath4 = storage_path($destinationPath4);
						shell_exec("cp $sourcePath4 $destinationPath4 2>&1");
					}
				}
				if(!empty($invoice_docs->webridge)){
					$doc_info = MediaMaster::select('server_name','image_path')->where('id',$invoice_docs->webridge)->first();
					$sourcePath5 	= storage_path("app/public/".$doc_info->image_path."/".$doc_info->server_name);
					if (file_exists($sourcePath5)) {
						$destinationPath5 	= 'app/public/invoice_docs/'.$invoice_docs->invoice_reference_no.'/webridge';
						if(!is_dir(storage_path($destinationPath5))) {
							mkdir(storage_path($destinationPath5),0777,true);
						}
						$destinationPath5 = storage_path($destinationPath5);
						shell_exec("cp $sourcePath5 $destinationPath5 2>&1");
					}
				}
			}
		}
		echo "\r\n--EndTime::".date("Y-m-d H:i:s")."--\r\n";
	}
}
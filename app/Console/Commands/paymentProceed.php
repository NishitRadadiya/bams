<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Company\Entities\InvoicePaymentMapping;

class paymentProceed extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'paymentProceed';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Send SMS after payment sheet upload.';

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
	 * @return int
	 */
	public function handle()
	{
		echo "\r\n--StartTime::".date("Y-m-d H:i:s")."--\r\n";
		InvoicePaymentMapping::paymentProcess();
		echo "\r\n--EndTime::".date("Y-m-d H:i:s")."--\r\n";
	}
}
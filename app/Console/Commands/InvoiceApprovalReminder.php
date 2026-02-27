<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Admin\Entities\CompanyUser;
use DB;
use Modules\Company\Entities\VendorPO;
use Barryvdh\DomPDF\Facade as PDF;
use Mail;
class InvoiceApprovalReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'InvoiceApprovalReminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Invoice Approval Reminder';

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
        $data = DB::table('vendor_po_invoice_master as vpim')
                ->select(
                    'vpim.id',
                    DB::raw("CASE 
                        WHEN vpim.status = 0 THEN 'Pending'
                        WHEN vpim.status = 4 THEN 'Checked'
                        WHEN vpim.status = 5 THEN 'Verified'
                        ELSE 'Unknown' 
                    END AS status"),
                    'vpim.invoice_reference_no',
                    'vpim.invoice_date',
                    DB::raw('SUM(vpim.net_amount) AS total_net_amount'),
                    DB::raw("CASE 
                        WHEN vpim.cost_type = 4002 THEN 'OPEX'
                        WHEN vpim.cost_type = 4001 THEN 'CAPEX'
                        ELSE 'Unknown Cost Type' 
                    END AS cost_type"), 
                    'vm.name AS vendor_name',
                    'vm.vendor_code',
                    'uam.user_id',
                    'cu.email',
                    'cu.username' // Include username in the select statement
                )
                ->join('vendor_master as vm', 'vpim.vendor_id', '=', 'vm.id')
                ->leftJoin('user_activity_matrix_master as uam', 'vpim.id', '=', 'uam.record_id') 
                ->leftJoin('company_user as cu', 'uam.user_id', '=', 'cu.companyuserid') 
                ->whereIn('vpim.status', [0, 4, 5]) 
                ->where('vpim.is_approve', 1) 
                ->where('uam.record_type', 2) 
                ->where('uam.current_active', 1)
                // ->whereIn('uam.user_id', [907,89])  
                ->groupBy(
                    'uam.user_id', 
                    'vpim.id', 
                    'vpim.invoice_reference_no', 
                    'vpim.invoice_date', 
                    'vpim.cost_type', 
                    'vm.name', 
                    'vm.vendor_code',
                    'cu.email',
                    'cu.username' // Include username in the group by clause
                )
                ->get();

        $groupedData = [];
        if ($data->isNotEmpty()) { 
            foreach ($data as $row) {
                $userId = $row->user_id;
                
                if (!isset($groupedData[$userId])) {
                    $groupedData[$userId] = [
                        'email' => $row->email, 
                        'username' => $row->username,
                        'invoices' => [] 
                    ];
                }
                
                $groupedData[$userId]['invoices'][] = [
                    'id' => $row->id,
                    'status' => $row->status,
                    'invoice_reference_no' => $row->invoice_reference_no,
                    'invoice_date' => $row->invoice_date,
                    'total_net_amount' => $row->total_net_amount,
                    'cost_type' => $row->cost_type,
                    'vendor_name' => $row->vendor_name,
                    'vendor_code' => $row->vendor_code,
                ];
            }
        }
        $ccRecipients = ['tushar.ghosh@nrmpl.com', 'another.cc@example.com']; 
        foreach ($groupedData as $userId => $data) {
            $subject = 'Pending Invoice Approval';
            $invoices = $data['invoices'];
            $recipientEmail = $data['email'];
            $username = $data['username'] ?? 'User '; // Default to 'User ' if username is not set
           
            Mail::send('emails.invoice_approval_reminder', [
                'data' => $invoices,
                'username' => $username // Pass the username to the view
            ], function ($message) use ($subject, $recipientEmail) {
                $message->subject($subject);
                $message->from('donotreply@nepra.co.in', 'BAMS');
                $message->to($recipientEmail);
                $message->cc(['tushar.ghosh@nrmpl.com', 'dhaval.patel@nrmpl.com']);
                $message->bcc('raj.brahmbhatt@nrmpl.com');
            });
        }

        echo "\r\n--EndTime::".date("Y-m-d H:i:s")."--\r\n";
     
    }
}

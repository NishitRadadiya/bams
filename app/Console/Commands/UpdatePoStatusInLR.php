<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Admin\Entities\CompanyUser;
use DB;
use Modules\Company\Entities\VendorPO;

class UpdatePoStatusInLR extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'UpdatePoStatusInLR';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update PO Status In LR';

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
        $records = DB::table('pending_po_in_lr')->where('lr_updated_status', 0)->get();
        if (count($records) > 0) {
            foreach($records as $record){
                $companyUserID  = CompanyUser::where('companyuserid',$record->company_user_id)->value('orange_hrms_code');

                $loginRequest = array("username"=>$companyUserID,"from_bams"=>1);

                $loginData = VendorPO::lrlogin($loginRequest);

                if(isset($loginData->data->token) && !empty($loginData->data->token)){
                    $authorization = "authorization: Bearer ".$loginData->data->token;
                    $postRequest = array("po_number"=>$record->po_number,"lr_record_id"=>$record->lr_record_id,"status"=>$record->status);
                    $res = VendorPO::lrUpdatePOStatus($postRequest,$authorization);
                    if((isset($res->code) && $res->code == 200) && (isset($res->data) && $res->data == 1)){
                        DB::table('pending_po_in_lr')->where('id', $record->id)->update([
                            'lr_updated_status' => 1,
                            'lr_updated_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);
                    }
                }
            }
        }
        echo "\r\n--EndTime::".date("Y-m-d H:i:s")."--\r\n";
    }
}

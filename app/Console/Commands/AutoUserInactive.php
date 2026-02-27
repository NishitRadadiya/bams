<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Modules\Admin\Entities\CompanyUser;

class AutoUserInactive extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'AutoUserInactive';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Do User In-Active If Not Login From Last 15 Days';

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
        // CompanyUser::autouserinactive();
        echo "\r\n--EndTime::".date("Y-m-d H:i:s")."--\r\n";
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Report;
use App\Report\UserReport;
use Illuminate\Console\Command;

class SeedReports extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */

    protected $signature = 'seed:reports';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed Reports';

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

        $reports = [
            ['Users Report' , 'Report for Users' , UserReport::class , 'users'],
        ];

        foreach ($reports as $report)
        {
            if (!Report::query()->where('component' ,$report[3] )->exists())
            {
                Report::query()->firstOrCreate([
                    'name' => $report[0],
                    'description' => $report[1],
                    'class' => $report[2],
                    'component' => $report[3],
                ]);
            }
        }
    }
}

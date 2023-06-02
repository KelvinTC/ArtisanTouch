<?php

namespace App\Console\Commands;

use App\Models\System;
use Illuminate\Console\Command;

class SeedSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:system';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        $queues = [
            'DEFAULT',
        ];
        
        foreach ($queues as $queue)
        {
            if (!System::query()->where('name' , '=' , $queue)->exists())
            {
                System::query()->create([
                    'name' => $queue,
                    'value' => 'ON',
                    'description' => $queue
                ]);
            }
        }
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ImportDummy extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:dummy';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate fresh database and import dummy data for testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if ($this->confirm('This will wipe your database and install dummy data. Do you wish to continue?')) {
            $this->info('Running migrate:fresh...');
            Artisan::call('migrate:fresh');
            
            $this->info('Running DemoSeeder...');
            Artisan::call('db:seed', ['--class' => 'DemoSeeder']);
            
            $this->info('Dummy data has been successfully imported!');
        } else {
            $this->info('Import cancelled.');
        }
    }
}

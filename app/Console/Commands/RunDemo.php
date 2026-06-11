<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RunDemo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:demo';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed the database with realistic demo data for presentation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->warn('Perhatian: Command ini akan menambahkan banyak data dummy (Karyawan, Periode, Penilaian) ke database Anda.');
        
        if ($this->confirm('Apakah Anda yakin ingin melanjutkan eksekusi DemoSeeder?', true)) {
            $this->info('Menjalankan DemoSeeder...');
            $this->call('db:seed', [
                '--class' => 'DemoSeeder'
            ]);
            $this->info('Selesai! Data demo berhasil di-inject.');
        } else {
            $this->info('Operasi dibatalkan.');
        }
    }
}

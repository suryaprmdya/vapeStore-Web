<?php

namespace App\Console\Commands;

use App\Models\Province;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportProvinces extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:provinces';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import provinces and cities of Indonesia from wilayah.id API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $provinces = Http::get(
            'https://wilayah.id/api/provinces.json'
        )->json('data');

        foreach ($provinces as $province) {
            Province::updateOrCreate([
                'code' => $province['code'],
            ], [
                'name' => $province['name'],
            ]);
        }
    }
}

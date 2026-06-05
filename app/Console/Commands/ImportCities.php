<?php

namespace App\Console\Commands;

use App\Models\City;
use App\Models\Province;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportCities extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:cities';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import cities of Indonesia from wilayah.id API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $provinces = Province::all();

        foreach ($provinces as $province) {

            $response = Http::get(
                "https://wilayah.id/api/regencies/{$province->code}.json"
            );

            if (! $response->successful()) {
                $this->error("Gagal mengambil kota {$province->name}");
                continue;
            }

            $cities = $response->json('data');

            foreach ($cities as $city) {

                City::updateOrCreate(
                    [
                        'code' => $city['code'],
                    ],
                    [
                        'province_id' => $province->id,
                        'name' => $city['name'],
                    ]
                );
            }

            $this->info("Import {$province->name} selesai");
        }

        $this->info('Semua kota berhasil diimport');
    }
}

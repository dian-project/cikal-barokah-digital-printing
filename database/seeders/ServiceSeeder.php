<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            'Percetakan Umum',
            'Sticker',
            'Banner',
            'Kaos Sablon',
            'Stempel',
            'Undangan',
            'Bendera',
            'Nota',
            'Brosur',
        ];

        foreach ($services as $service) {
            Service::firstOrCreate([
                'name' => $service,
            ], [
                'description' => 'Melayani kebutuhan '.$service.' dengan hasil berkualitas.',
                'is_active' => true,
            ]);
        }
    }
}

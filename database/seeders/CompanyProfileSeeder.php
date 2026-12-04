<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CompanyProfile;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Cikal Barokah Digital Printing',
                'description' => 'Cikal Barokah Digital Printing menyediakan berbagai kebutuhan percetakan berkualitas untuk individu, UMKM, dan perusahaan.',
                'address' => 'JL. Gumuruh - Sajir KM.10, Kp. Kadu Pocol, Margamulya, Cileles, Lebak, Banten',
                'phone' => '082111036740',
                'email' => null,
                'logo' => 'images/logo.png',
            ]
        );
    }
}

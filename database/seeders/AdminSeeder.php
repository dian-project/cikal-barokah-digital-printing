<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@cikalbarokah.com'],
            [
                'name' => 'Administrator Cikal Barokah',
                'password' => Hash::make('CikalBarokah123'),
            ]
        );
    }
}

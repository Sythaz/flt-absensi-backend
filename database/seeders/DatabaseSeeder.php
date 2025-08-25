<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();
        User::factory()->create([
            'name' => 'Syafiq Aldiansyah',
            'email' => 'syafiq@gmail.com',
            'password' => Hash::make('123456789'),
        ]);

        Company::factory()->create([
            'name' => 'PT. Syafiq',
            'email' => 'ptsyafiq@gmail.com',
            'address' => 'Jl. Syafiq No. 1',
            'latitude' => '-6.200000',
            'longitude' => '106.800000',
            'radius_km' => '0.6',
            'time_in' => '08:00',
            'time_out' => '15:00',
        ]);

        $this->call([
            AttendanceSeeder::class,
            PermissionSeeder::class
        ]);
    }
}

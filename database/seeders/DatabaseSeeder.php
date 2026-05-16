<?php

namespace Database\Seeders;

use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $site = Site::create([
            'name' => 'Производственное подразделение №6',
            'code' => 'vrn',
            'subdomain' => 'voronezh',
            'city' => 'Воронеж',
            'is_active' => true,
            'sync_enabled' => false,
        ]);

        User::create([
            'site_id' => $site->id,
            'full_name' => 'Главный администратор',
            'login' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);
            
        
    }
}

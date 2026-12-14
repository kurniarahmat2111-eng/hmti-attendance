<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hmti-attendance.local'],
            [
                'name' => 'Administrator HMTI',
                'password' => Hash::make('GantiPasswordAdmin123!'),
                'role' => 'admin',
                'must_change_password' => false,
            ]
        );

        $this->call([
            DepartmentSeeder::class,
            PositionSeeder::class,
        ]);
    }
}
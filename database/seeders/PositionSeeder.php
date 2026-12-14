<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            ['name' => 'Ketua Himpunan', 'category' => 'core'],
            ['name' => 'Wakil Ketua Himpunan', 'category' => 'core'],
            ['name' => 'Sekretaris Himpunan', 'category' => 'core'],
            ['name' => 'Bendahara Himpunan', 'category' => 'core'],

            ['name' => 'Kepala Departemen', 'category' => 'department'],
            ['name' => 'Sekretaris Departemen', 'category' => 'department'],
            ['name' => 'Anggota Departemen', 'category' => 'department'],

            ['name' => 'Kepala Biro', 'category' => 'bureau'],
            ['name' => 'Sekretaris Biro', 'category' => 'bureau'],
            ['name' => 'Anggota Biro', 'category' => 'bureau'],
        ];

        foreach ($positions as $position) {
            Position::updateOrCreate(
                ['name' => $position['name']],
                [
                    'category' => $position['category'],
                    'is_active' => true,
                ]
            );
        }
    }
}
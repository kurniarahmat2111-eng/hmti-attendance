<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'Departemen Keanggotaan',
            'Departemen Akademi dan Keprofesian',
            'Departemen Hubungan Masyarakat',
            'Departemen Media dan Komunikasi',
            'Departemen Penelitian dan Pengembangan',
            'Biro Rumah Tangga',
        ];

        foreach ($departments as $department) {
            Department::firstOrCreate([
                'name' => $department,
            ]);
        }
    }
}
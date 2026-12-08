<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Location;
use App\Models\Department;

class CategoryDepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default categories
        $categories = [
            [
                'category_code' => 'COMP',
                'name' => 'Komputer',
                'description' => 'Perangkat komputer dan aksesoris',
                'depreciation_rate' => 20.00,
            ],
            [
                'category_code' => 'FURN',
                'name' => 'Furnitur',
                'description' => 'Meja, kursi, rak penyimpanan',
                'depreciation_rate' => 10.00,
            ],
            [
                'category_code' => 'VEH',
                'name' => 'Kendaraan',
                'description' => 'Mobil, motor, alat transportasi',
                'depreciation_rate' => 15.00,
            ],
            [
                'category_code' => 'EQU',
                'name' => 'Peralatan',
                'description' => 'Peralatan mesin, alat industri',
                'depreciation_rate' => 25.00,
            ],
            [
                'category_code' => 'ELC',
                'name' => 'Elektronika',
                'description' => 'Telepon, AC, proyektor, dll.',
                'depreciation_rate' => 30.00,
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['category_code' => $category['category_code']], $category);
        }

        // Create default locations
        $locations = [
            [
                'code' => 'B01',
                'name' => 'Gedung A',
                'description' => 'Gedung utama perusahaan',
            ],
            [
                'code' => 'B02',
                'name' => 'Gedung B',
                'description' => 'Gedung bagian',
            ],
            [
                'code' => 'L01',
                'name' => 'Lantai 1',
                'description' => 'Lantai pertama Gedung A',
            ],
            [
                'code' => 'L02',
                'name' => 'Lantai 2',
                'description' => 'Lantai kedua Gedung A',
            ],
            [
                'code' => 'R01',
                'name' => 'Ruang Rapat 1',
                'description' => 'Ruang rapat kecil',
            ],
        ];

        foreach ($locations as $location) {
            Location::firstOrCreate(['code' => $location['code']], $location);
        }

        // Create default departments
        $departments = [
            [
                'code' => 'HR',
                'name' => 'Human Resources',
                'location_id' => 1, // Gedung A
            ],
            [
                'code' => 'IT',
                'name' => 'Information Technology',
                'location_id' => 1, // Gedung A
            ],
            [
                'code' => 'FIN',
                'name' => 'Finance',
                'location_id' => 1, // Gedung A
            ],
            [
                'code' => 'OP',
                'name' => 'Operational',
                'location_id' => 2, // Gedung B
            ],
        ];

        foreach ($departments as $department) {
            Department::firstOrCreate(['code' => $department['code']], $department);
        }

        $this->command->info('Categories, Locations, and Departments seeded successfully!');
        $this->command->info('Categories: ' . count($categories));
        $this->command->info('Locations: ' . count($locations));
        $this->command->info('Departments: ' . count($departments));
    }
}
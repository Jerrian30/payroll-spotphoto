<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BusinessUnit;
use App\Models\Position;

class InitialMasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Unit bisnis
        BusinessUnit::firstOrCreate(
            ['code' => 'SP1'],
            ['name' => 'SpotPhoto 1', 'is_active' => true]
        );

        BusinessUnit::firstOrCreate(
            ['code' => 'SP2'],
            ['name' => 'SpotPhoto 2', 'is_active' => true]
        );

        // Jabatan awal
        $positions = [
            'Crew',
            'Studio Manager',
            'Assistant Manager',
            'Visual Designer',
            'Accounting Manager',
            'Creative Marketing'
        ];

        foreach ($positions as $position) {
            Position::firstOrCreate(
                ['name' => $position],
                ['is_active' => true]
            );
        }
    }
}

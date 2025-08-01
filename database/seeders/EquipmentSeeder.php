<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipment;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $equipments = [
            [
                'name' => 'Projector',
                'description' => 'High-quality projector for presentations and multimedia displays',
                'total_quantity' => 5,
                'category' => 'visual',
                'is_active' => true
            ],
            [
                'name' => 'Microphone',
                'description' => 'Wireless microphone for presentations and events',
                'total_quantity' => 10,
                'category' => 'audio',
                'is_active' => true
            ],
            [
                'name' => 'Chairs',
                'description' => 'Comfortable chairs for events and meetings',
                'total_quantity' => 100,
                'category' => 'furniture',
                'is_active' => true
            ],
            [
                'name' => 'Tables',
                'description' => 'Standard tables for events and meetings',
                'total_quantity' => 20,
                'category' => 'furniture',
                'is_active' => true
            ],
            [
                'name' => 'Sound System',
                'description' => 'Complete sound system with speakers and amplifier',
                'total_quantity' => 3,
                'category' => 'audio',
                'is_active' => true
            ],
            [
                'name' => 'Whiteboard',
                'description' => 'Large whiteboard for presentations and meetings',
                'total_quantity' => 8,
                'category' => 'visual',
                'is_active' => true
            ],
            [
                'name' => 'Laptop',
                'description' => 'Laptop for presentations and demonstrations',
                'total_quantity' => 2,
                'category' => 'technology',
                'is_active' => true
            ],
            [
                'name' => 'Extension Cord',
                'description' => 'Extension cords for power supply',
                'total_quantity' => 15,
                'category' => 'electrical',
                'is_active' => true
            ]
        ];

        foreach ($equipments as $equipment) {
            Equipment::create($equipment);
        }
    }
}

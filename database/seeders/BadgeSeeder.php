<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run()
    {
        $badges = [
            [
                'name' => 'Pemula',
                'description' => 'Mencapai 100 poin',
                'image_path' => 'badges/beginner.png',
                'criteria_type' => 'points',
                'criteria_value' => 100
            ],
            [
                'name' => 'Ahli',
                'description' => 'Mencapai 500 poin',
                'image_path' => 'badges/expert.png',
                'criteria_type' => 'points',
                'criteria_value' => 500
            ],
            [
                'name' => 'Juara Kelas',
                'description' => 'Mencapai level 5',
                'image_path' => 'badges/champion.png',
                'criteria_type' => 'level',
                'criteria_value' => 5
            ],
            [
                'name' => 'Tugas Sempurna',
                'description' => 'Mendapat nilai sempurna pada tugas',
                'image_path' => 'badges/perfect.png',
                'criteria_type' => 'perfect_assignment',
                'criteria_value' => 100
            ]
        ];

        foreach ($badges as $badge) {
            Badge::create($badge);
        }
    }
}
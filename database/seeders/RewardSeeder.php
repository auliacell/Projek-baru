<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reward;

class RewardSeeder extends Seeder
{
    public function run(): void
    {
        Reward::create([
            'name' => 'Keyboard Mechanical',
            'description' => 'Keyboard mechanical RGB untuk gaming',
            'points_required' => 800,
            'stock' => 15,
            'image' => 'rewards/keyboard.jpg',
        ]);

        Reward::create([
            'name' => 'Monitor LED 24 inch',
            'description' => 'Monitor LED Full HD 24 inch untuk produktivitas',
            'points_required' => 2000,
            'stock' => 8,
            'image' => 'rewards/monitor.jpg',
        ]);

        Reward::create([
            'name' => 'Mouse Gaming',
            'description' => 'Mouse gaming RGB dengan DPI tinggi',
            'points_required' => 500,
            'stock' => 20,
            'image' => 'rewards/mouse.jpg',
        ]);
    }
}

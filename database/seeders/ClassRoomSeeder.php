<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClassRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\ClassRoom::insert([
        ['name' => 'Class 1', 'status' => 'active'],
        ['name' => 'Class 2', 'status' => 'active'],
        ['name' => 'Class 3', 'status' => 'active'],
    ]);
    }
}

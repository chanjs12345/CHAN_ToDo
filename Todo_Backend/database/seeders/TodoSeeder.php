<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Todos;

class TodoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Todos::create(
            [
                'name' => 'Buy Banana',
                'description' => 'Buy at lotus puchong',
                'is_completed' => false,
                'start_date'  => '2025-10-01 09:00:00',
                'due_date'    => '2025-10-04 10:00:00',
            ]
            );

        Todos::create(
            [
                'name' => 'DANCE',
                'description' => 'ding ding dong dong',
                'is_completed' => false,
                'start_date'  => '2025-11-01 09:00:00',
                'due_date'    => '2025-11-03 10:00:00',
            ]
            );

            Todos::create(
            [
                'name' => 'MCD',
                'description' => 'Burger yumz',
                'is_completed' => false,
                'start_date'  => '2025-10-02 09:00:00',
                'due_date'    => '2025-10-03 10:00:00',
            ]
            );
    }
}

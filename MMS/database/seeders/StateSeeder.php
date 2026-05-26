<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\State;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        State::create([
            'country_id' => 1,
            'state' => 'Gujarat',
            'state_code' => 24,
            'created_by' => 1
        ]);

        State::create([
            'country_id' => 1,
            'state' => 'Maharashtra',
            'state_code' => 27,
            'created_by' => 1
        ]);

        State::create([
            'country_id' => 1,
            'state' => 'Rajasthan',
            'state_code' => 8,
            'created_by' => 1
        ]);

        State::create([
            'country_id' => 1,
            'state' => 'Delhi',
            'state_code' => 7,
            'created_by' => 1
        ]);

    }
}

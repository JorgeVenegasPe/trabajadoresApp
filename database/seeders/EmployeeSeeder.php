<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public function run()
    {
        Employee::create([
            'name' => 'Juan Perez',
            'position' => 'Desarrollador'
        ]);

        Employee::create([
            'name' => 'Maria Lopez',
            'position' => 'Diseñadora'
        ]);

        Employee::create([
            'name' => 'Carlos Gomez',
            'position' => 'Analista'
        ]);
    }
}

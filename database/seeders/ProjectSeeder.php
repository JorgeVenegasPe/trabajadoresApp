<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public function run()
    {
        Project::create(['name' => 'ERP']);
        Project::create(['name' => 'Sistema Web']);
        Project::create(['name' => 'App Móvil']);
    }
}

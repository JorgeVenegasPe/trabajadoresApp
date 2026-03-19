<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Contract;
class ContractSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public function run()
    {
        Contract::create([
            'employee_id' => 1,
            'project_id' => 1,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31'
        ]);

        Contract::create([
            'employee_id' => 2,
            'project_id' => 2,
            'start_date' => '2026-02-01',
            'end_date' => '2026-10-30'
        ]);

        Contract::create([
            'employee_id' => 3,
            'project_id' => 3,
            'start_date' => '2026-03-01',
            'end_date' => null
        ]);
    }
}

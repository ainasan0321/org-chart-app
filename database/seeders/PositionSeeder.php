<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach(['社長', '相談役', '専務', '取締役', '部長', '次長', '課長', '係長', '主任', '一般'] as $index => $name) {
            Position::create(['name' => $name, 'sort_order' => $index]);
        }
    }
}

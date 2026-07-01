<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            GejalaSeeder::class,
            KerusakanSeeder::class,
            RuleSeeder::class,
        ]);
    }
}

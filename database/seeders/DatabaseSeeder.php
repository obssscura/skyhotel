<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Вызываем наш демо-сидер
        $this->call([
            DemoSeeder::class,
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Quizz;

class QuizzSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('table_quizz')->insert([
            'title' => Str::random(10),
            'logo_url' => Str::random(10)
        ]);

        Quizz::factory()->count(50)->create();
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Word;
use Carbon\Carbon;

class WordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Word::truncate(); // Optional: Clears the table before seeding

        $words = [
            ['word' => 'قەڵەم', 'date' => Carbon::today()->subDays(2)], // Pen
            ['word' => 'دەرگا', 'date' => Carbon::today()->subDays(1)], // Door
            ['word' => 'کورسی', 'date' => Carbon::today()],            // Chair (Word for today)
            ['word' => 'بازاڕ', 'date' => Carbon::today()->addDays(1)], // Market
            ['word' => 'هاوڕێ', 'date' => Carbon::today()->addDays(2)], // Friend
        ];

        foreach ($words as $wordData) {
            Word::create($wordData);
        }
    }
}

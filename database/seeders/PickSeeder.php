<?php

namespace Database\Seeders;

use App\Models\Pick;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PickSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = Student::all();

        foreach ($students as $student) {

            $dates = collect(range(0, 3))
                    ->map(function ($day) {
                        return Carbon::now()
                            ->startOfWeek()
                            ->addDays(now()->dayOfWeek) // kembali ke hari ini
                            ->subDays($day);
                    });


            foreach ($dates as $date) {
                $hour = 13;
                $minute = rand(0, 10);

                $createdAt = $date->copy()->setTime($hour, $minute, rand(0, 59));

                $exists = Pick::where('student_id', $student->id)
                    ->whereDate('created_at', $createdAt->toDateString())
                    ->exists();

                if (!$exists) {
                    Pick::create([
                        'student_id' => $student->id,
                        'sended' => fake()->boolean(),
                        'created_at' => $createdAt,
                    ]);
                }
            }
        }
        $students = Student::inRandomOrder()->limit(5)->get();

        foreach ($students as $student) {

            $dates = collect(range(1, 4))
                ->random(4)
                ->map(function ($day) {
                    return Carbon::now()->startOfWeek()->subDays(0);
                });

            foreach ($dates as $date) {
                $hour = 13;
                $minute = rand(0, 10);

                $createdAt = $date->copy()->setTime($hour, $minute, rand(0, 59));

                $exists = Pick::where('student_id', $student->id)
                    ->whereDate('created_at', $createdAt->toDateString())
                    ->exists();

                if (!$exists) {
                    Pick::create([
                        'student_id' => $student->id,
                        'sended' => fake()->boolean(),
                        'created_at' => $createdAt,
                    ]);
                }
            }
        }
    }
}

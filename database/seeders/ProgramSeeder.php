<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        Program::insert([

            [
                'name' => 'General Nursing',
                'description' => 'Professional nursing diploma program.',
                'duration' => '2 Years',
                'study_mode' => 'On Campus',
                'image' => 'programs/nursing.jpg',
                'is_open' => true,
            ],

            [
                'name' => 'Midwifery',
                'description' => 'Professional midwifery diploma.',
                'duration' => '2 Years',
                'study_mode' => 'On Campus',
                'image' => 'programs/midwifery.jpg',
                'is_open' => true,
            ],

            [
                'name' => 'General Ultrasound',
                'description' => 'General ultrasound training.',
                'duration' => '6 Months',
                'study_mode' => 'On Campus',
                'image' => 'programs/ultrasound.jpg',
                'is_open' => true,
            ],

            [
                'name' => 'Obstetric Ultrasound',
                'description' => 'Obstetric & Gynecology Ultrasound.',
                'duration' => '3 Months',
                'study_mode' => 'On Campus',
                'image' => 'programs/obgyn.jpg',
                'is_open' => true,
            ],

            [
                'name' => 'First Aid',
                'description' => 'Emergency first aid training.',
                'duration' => '1 Month',
                'study_mode' => 'On Campus',
                'image' => 'programs/firstaid.jpg',
                'is_open' => true,
            ],

            [
                'name' => 'Basic Surgery',
                'description' => 'Fundamentals of surgery.',
                'duration' => '2 Months',
                'study_mode' => 'On Campus',
                'image' => 'programs/surgery.jpg',
                'is_open' => true,
            ],

            [
                'name' => 'Medical English',
                'description' => 'English for healthcare professionals.',
                'duration' => '3 Months',
                'study_mode' => 'On Campus',
                'image' => 'programs/english.jpg',
                'is_open' => true,
            ],

            [
                'name' => 'Computer',
                'description' => 'Basic computer skills.',
                'duration' => '3 Months',
                'study_mode' => 'On Campus',
                'image' => 'programs/computer.jpg',
                'is_open' => true,
            ],

        ]);
    }
}
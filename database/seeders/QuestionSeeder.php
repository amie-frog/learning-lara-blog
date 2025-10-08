<?php

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\Questions;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       // Find the quiz you want to add questions to
        $laravelQuiz = Quiz::where('name', 'Laravel Basics Quiz')->first();
        $phpQuiz = Quiz::where('name', 'PHP Fundamentals Quiz')->first();
        $webSecurityQuiz = Quiz::where('name', 'Web Security Basics')->first();
        $databaseQuiz = Quiz::where('name', 'Database Fundamentals')->first();

        // Laravel Quiz Questions
        Questions::create([
            'quiz_id' => $laravelQuiz->id,
            'question_text' => 'What is the command to create a new Laravel project?',
            'type' => 'multiple_choice'
        ]);

        Questions::create([
            'quiz_id' => $laravelQuiz->id,
            'question_text' => 'What is Eloquent?',
            'type' => 'multiple_choice'
        ]);

        Questions::create([
            'quiz_id' => $laravelQuiz->id,
            'question_text' => 'Which Artisan command is used to run database migrations?',
            'type' => 'multiple_choice'
        ]);

        // PHP Quiz Question
        Questions::create([
            'quiz_id' => $phpQuiz->id,
            'question_text' => 'What is the correct way to output "Hello World" in PHP?',
            'type' => 'multiple_choice'
        ]);

        Questions::create([
            'quiz_id' => $phpQuiz->id,
            'question_text' => 'How do you declare a variable in PHP?',
            'type' => 'multiple_choice'
        ]);

        // New Web Security Quiz Questions
        Questions::create([
            'quiz_id' => $webSecurityQuiz->id,
            'question_text' => 'What does CSRF stand for?',
            'type' => 'multiple_choice'
        ]);

        Questions::create([
            'quiz_id' => $webSecurityQuiz->id,
            'question_text' => 'Which type of attack involves injecting malicious scripts into web pages?',
            'type' => 'multiple_choice'
        ]);

        // New Database Quiz Questions
        Questions::create([
            'quiz_id' => $databaseQuiz->id,
            'question_text' => 'What is a primary key in a database?',
            'type' => 'multiple_choice'
        ]);

        Questions::create([
            'quiz_id' => $databaseQuiz->id,
            'question_text' => 'What does SQL stand for?',
            'type' => 'multiple_choice'
        ]);
    }
}

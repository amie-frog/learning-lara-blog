<?php

namespace Database\Seeders;


use App\Models\Options;
use App\Models\Questions;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Get the questions you created in the previous seeder
        $question1 = Questions::where('question_text', 'What is the command to create a new Laravel project?')->first();
        $question2 = Questions::where('question_text', 'What is Eloquent?')->first();
        $question3 = Questions::where('question_text', 'What is the correct way to output "Hello World" in PHP?')->first();
        $question4 = Questions::where('question_text', 'Which Artisan command is used to run database migrations?')->first();
        $question5 = Questions::where('question_text', 'How do you declare a variable in PHP?')->first();
        $question6 = Questions::where('question_text', 'What does CSRF stand for?')->first();
        $question7 = Questions::where('question_text', 'Which type of attack involves injecting malicious scripts into web pages?')->first();
        $question8 = Questions::where('question_text', 'What is a primary key in a database?')->first();
        $question9 = Questions::where('question_text', 'What does SQL stand for?')->first();

        // Options for Question 1
        Options::create(['question_id' => $question1->id, 'option_text' => 'laravel new project', 'is_correct' => false]);
        Options::create(['question_id' => $question1->id, 'option_text' => 'composer create-project laravel/laravel', 'is_correct' => true]);
        Options::create(['question_id' => $question1->id, 'option_text' => 'php artisan new project', 'is_correct' => false]);

        // Options for Laravel Question 3
        Options::create(['question_id' => $question4->id, 'option_text' => 'php artisan migrate', 'is_correct' => true]);
        Options::create(['question_id' => $question4->id, 'option_text' => 'php migrate', 'is_correct' => false]);
        Options::create(['question_id' => $question4->id, 'option_text' => 'artisan db:run', 'is_correct' => false]);

        // Options for PHP Question 2
        Options::create(['question_id' => $question5->id, 'option_text' => 'var $name;', 'is_correct' => false]);
        Options::create(['question_id' => $question5->id, 'option_text' => 'let $name;', 'is_correct' => false]);
        Options::create(['question_id' => $question5->id, 'option_text' => '$name = "value";', 'is_correct' => true]);


        // Options for Question 2
        Options::create(['question_id' => $question2->id, 'option_text' => 'A CSS framework', 'is_correct' => false]);
        Options::create(['question_id' => $question2->id, 'option_text' => 'A command-line tool', 'is_correct' => false]);
        Options::create(['question_id' => $question2->id, 'option_text' => 'An ORM (Object-Relational Mapper)', 'is_correct' => true]);

        // Options for Question 3
        Options::create(['question_id' => $question3->id, 'option_text' => 'print "Hello World";', 'is_correct' => false]);
        Options::create(['question_id' => $question3->id, 'option_text' => 'echo "Hello World";', 'is_correct' => true]);
        Options::create(['question_id' => $question3->id, 'option_text' => 'console.log("Hello World");', 'is_correct' => false]);

        // Options for Web Security Questions
        Options::create(['question_id' => $question6->id, 'option_text' => 'Cross-Site Request Forgery', 'is_correct' => true]);
        Options::create(['question_id' => $question6->id, 'option_text' => 'Client-Side Routing Fix', 'is_correct' => false]);
        Options::create(['question_id' => $question6->id, 'option_text' => 'Code-Signed Request Form', 'is_correct' => false]);

        Options::create(['question_id' => $question7->id, 'option_text' => 'SQL Injection', 'is_correct' => false]);
        Options::create(['question_id' => $question7->id, 'option_text' => 'Cross-Site Scripting (XSS)', 'is_correct' => true]);
        Options::create(['question_id' => $question7->id, 'option_text' => 'Denial of Service (DoS)', 'is_correct' => false]);

        // Options for Database Questions
        Options::create(['question_id' => $question8->id, 'option_text' => 'A unique identifier for each record in a table', 'is_correct' => true]);
        Options::create(['question_id' => $question8->id, 'option_text' => 'A non-unique key that links to another table', 'is_correct' => false]);
        Options::create(['question_id' => $question8->id, 'option_text' => 'A key used to encrypt data', 'is_correct' => false]);

        Options::create(['question_id' => $question9->id, 'option_text' => 'Standard Query Language', 'is_correct' => true]);
        Options::create(['question_id' => $question9->id, 'option_text' => 'Structured Question Language', 'is_correct' => false]);
        Options::create(['question_id' => $question9->id, 'option_text' => 'Sequential Query Logic', 'is_correct' => false]);
    }
}

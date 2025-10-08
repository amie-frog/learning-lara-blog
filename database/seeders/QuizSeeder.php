<?php

namespace Database\Seeders;

use App\Models\Quiz;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      Quiz::create(['name' => 'Laravel Basics Quiz', 'description' => 'Test your knowledge of Laravel fundamentals.','language'=>'laavel']);
        Quiz::create(['name' => 'PHP Fundamentals Quiz', 'description' => 'A quiz on the basics of PHP.','language'=>'php']);
        Quiz::create(['name' => 'Web Security Basics', 'description' => 'Learn about common web vulnerabilities and how to prevent them.','language'=>'security']);
        Quiz::create(['name' => 'Database Fundamentals', 'description' => 'Test your knowledge on SQL and database concepts.','language'=>'database']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Questions;
use Illuminate\Http\Request;
use App\Models\UserQuizResults;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class QuizzesController extends Controller
{
    //
    //     public function index()
    //     {

    //         // $quizzes = Quiz::all(); // Fetches all quizzes from the database
    //         //  return view('quizzes.view',compact('quizzes'));

    //         // Your QuizAPI.io API key
    //         $apiKey = env('QUIZAPI_KEY');

    //         // Fetch quizzes from the API
    //         $response = Http::withHeaders([
    //             'X-Api-Key' => $apiKey
    //         ])->get('https://quizapi.io/api/v1/questions', [
    //             'category' => 'Code',   // Category: Code/Programming
    //             'difficulty' => 'Easy', // Optional
    //             'limit' => 10           // Number of questions
    //         ]);

    //         $quizzes = $response->json();

    //         // Map API response to match your Blade variables
    //         $quizzes = collect($quizzes)->map(function($item) {
    //             return (object)[
    //                 'name' => $item['question'] ?? 'Quiz Question',
    //                 'description' => $item['description'] ?? 'Test your knowledge!',
    //                 'language' => $item['category'] ?? 'Programming',
    //                 'id' => $item['id'] ?? rand(1000,9999) // fallback ID
    //             ];
    //         });

    //         return view('quizzes.view', compact('quizzes'));
    //     }

    //     public function show($id)
    //     {
    //         //  $quiz->load('questions.options');

    //         // return view('quizzes.show', compact('quiz'));

    //          $apiKey = env('QUIZAPI_KEY');

    //     // Fetch the quiz by ID from QuizAPI.io
    //    $response = Http::withHeaders([
    //     'X-Api-Key' => env('QUIZAPI_KEY')
    // ])->get('https://quizapi.io/api/v1/questions', [
    //     'category' => 'Code',
    //     'limit' => 10
    // ]);

    // $questions = $response->json(); // array of questions

    // // Pick the first question (or a specific index)
    // $quizData = $questions[0]; // <-- this is a single question array

    // // Map it to an object for Blade
    // $quiz = (object)[
    //     'id' => $quizData['id'] ?? null,
    //     'question' => $quizData['question'] ?? 'Quiz Question',
    //     'description' => $quizData['description'] ?? '',
    //     'answers' => $quizData['answers'] ?? [],
    //     'multiple_correct_answers' => $quizData['multiple_correct_answers'] ?? 'false',
    //     'correct_answers' => $quizData['correct_answers'] ?? []
    // ];

    // // dd($quiz); // ✅ now it will have actual answers




    //     return view('quizzes.show', compact('quiz'));
    //     }

    public function index()
    {

        $quizzes = Quiz::all(); // Fetches all quizzes from the database
        return view('quizzes.view', compact('quizzes'));
    }

    public function show(Quiz $quiz, Request $request)
    {
        // Get the current page number from the request, default to 1
        $page = $request->input('page', 1);
        $quiz->load('questions.options');

        // Get the specific question for the current page
        $question = $quiz->questions->get($page - 1);
        if (!$question) {
            return redirect()->route('quizzes.show', ['quiz' => $quiz->id, 'page' => 1]);
        }

        return view('quizzes.show', [
            'quiz' => $quiz,
            'question' => $question,
            'currentPage' => $page,
            'totalQuestions' => $quiz->questions->count(),
        ]);
    }


    public function submit(Request $request)
    {
        // Validate the incoming request to ensure questions were answered
        $validated = $request->validate([
            'questions' => 'required|array',
            'quiz_id' => 'required|exists:quizzes,id',
        ]);

        $quizId = $validated['quiz_id'];

        $score = 0;
        $totalQuestions = count($validated['questions']);
        $userAnswers = $validated['questions'];
        // dd($userAnswers);

        // Get the correct answers from the database
        $correctAnswers = Questions::with('options')
            ->whereIn('id', array_keys($userAnswers))
            ->get();

        // dd($correctAnswers);

        $results = [];

        foreach ($correctAnswers as $question) {
            //get user's answer option id
            $userAnswerId = $userAnswers[$question->id];

            $isCorrect = false;

            // Find the user's selected option for this question
            $userOption = $question->options->firstWhere('id', $userAnswerId);



            if ($userOption && $userOption->is_correct) {
                $isCorrect = true;
                $score++;
            }

            $results[] = [
                'question_text' => $question->question_text,
                'user_answer' => $userOption ? $userOption->option_text : null,
                'is_correct' => $isCorrect,
                'correct_answer' => $question->options->firstWhere('is_correct', true)->option_text ?? 'N/A'
            ];
        }
        UserQuizResults::create([
            'user_id' => auth()->user()->id,
            'quiz_id' => $quizId,
            'score' => $score,
            'is_complete' => true
        ]);

        return view('quizzes.result', compact('score', 'totalQuestions', 'results'));
    }
}

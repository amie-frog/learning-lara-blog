<x-layout>
    <div class="container py-5 text-white">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="card bg-dark text-white p-4">
                    <div class="card-body">
                        <h2 class="card-title">Quiz Results! 🚀</h2>
                        <p class="fs-4">You scored {{ $score }} out of {{ $totalQuestions }}</p>

                        @if($score == $totalQuestions)
                            <p class="fs-2 text-success">Amazing! You're a true expert! 👑</p>
                        @elseif($score > $totalQuestions / 2)
                            <p class="fs-3 text-warning">Great job! You've got this! 👍</p>
                        @else
                            <p class="fs-4 text-danger">Keep learning! You'll get there. 🌱</p>
                        @endif
                    </div>
                </div>

                <div class="mt-5 text-start">
                    <h3>Your Answers:</h3>
                    @foreach($results as $result)
                        <div class="card mb-3 {{ $result['is_correct'] ? 'border-success' : 'border-danger' }} bg-dark text-white">
                            <div class="card-body">
                                <p class="mb-1"><strong>Q:</strong> {{ $result['question_text'] }}</p>
                                <p class="mb-1">
                                    <strong>Your Answer:</strong>
                                    {{ $result['user_answer'] }}
                                    @if($result['is_correct'])
                                        <span class="text-success ms-2">✅ Correct!</span>
                                    @else
                                        <span class="text-danger ms-2">❌ Incorrect. The correct answer was: {{ $result['correct_answer'] }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('home') }}" class="btn btn-primary mt-4">Go Home</a>
                 <a href="" class="btn btn-primary mt-4">Go Certificate View</a>
            </div>
        </div>
    </div>
</x-layout>

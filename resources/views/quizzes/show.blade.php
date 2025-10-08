<x-layout>
    <div class="container py-5">
        <h1 class="text-white text-center mb-4">{{ $quiz->name }}</h1>
        <p class="text-white text-center mb-5">{{ $quiz->description }}</p>

        {{-- Add a row to contain and center the cards --}}
        <div class="row justify-content-center">
            {{-- Use a column to define the card's width --}}
            <div class="col-md-8 col-lg-6">
                <form action="{{route('quiz.submit')}}" method="POST">
                    @csrf
                    <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
                     @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @foreach($quiz->questions as $index => $question)
                        <div class="card mb-4">
                            <div class="card-body">
                                <h5 class="card-title text-white">
                                    {{ ($index + 1) }}. {{ $question->question_text }}
                                </h5>
                                <div class="mt-3">
                                    @foreach($question->options as $option)
                                        <div class="form-check text-white">
                                            <input class="form-check-input" type="radio" name="questions[{{ $question->id }}]" id="option-{{ $option->id }}" value="{{ $option->id }}">
                                            <label class="form-check-label" for="option-{{ $option->id }}">
                                                {{ $option->option_text }}
                                            </label>

                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="text-center mt-5">
                        <button type="submit" class="btn admin-btn">Submit Quiz</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>

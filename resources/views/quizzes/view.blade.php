<x-layout>
    <div class="container py-5">
        <h1 class="text-white text-center mb-4">Explore Quizzes</h1>
        <p class="text-white text-center mb-5">
            Test your knowledge with our quizzes on various programming languages and frameworks.
        </p>

        <div class="row">
            @foreach($quizzes as $quiz)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-white">{{ $quiz->name }}</h5>
                            <p class="card-text text-white-50">{{ $quiz->description }}</p>
                            <span class="badge course-badge mt-2 align-self-start">{{ $quiz->language }}</span>
                            <div class="mt-auto pt-3">
                                <a href="{{ route('quizzes.show', $quiz->id) }}" class="btn admin-btn d-block">Start Quiz</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>

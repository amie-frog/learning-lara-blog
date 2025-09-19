@props(['courses'])

    <section class="container py-5">
    <div class="text-center mb-5">
        <h1 class="hero-title">
            <span class="text-primary-gradient">A Zin's</span> Sharing Courses
        </h1>
        <p class="hero-text text-white-50 text-center">Above 6,000 students are learning . Why are you waiting for ?</p>
    </div>

    <div class="row justify-content-center mb-4">
        <div class="col-lg-8">
            <form class="search-form-group d-flex p-1">
                 @foreach($courses as $slug => $course)
                    <a href="{{ route('courses.show', $slug) }}"
                       class="btn course-badge rounded-pill px-4 py-2">
                        {{ $course['name'] }}
                    </a>
                @endforeach

                <input type="text" class="form-control custom-search-input" placeholder="Search For Courses">
            </form>
        </div>
    </div>

    {{-- <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">PHP</button>
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">JavaScript</button>
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">Laravel</button>
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">Python</button>
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">Tools</button>
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">Vuejs</button>
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">React</button>
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">Nodejs</button>
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">Server</button>
            </div>
        </div>
    </div> --}}
    <hr class="my-5">

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        {{-- Loop through each course and display its data in a card --}}
        @foreach($courses as $slug => $course)
            <div class="col">
                <div class="card course-card h-100 p-3">
                    <img src="{{ $course['image'] }}" class="card-img-top blog-card-img" alt="{{ $course['name'] }} image">
                    <div class="card-body blog-card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge rounded-pill bg-primary course-badge">{{ $course['name'] }}</span>
                            <span class="text-white-50 course-info">{{ $course['video_count'] }} Videos</span>
                        </div>
                        <h5 class="card-title course-title mt-2">{{ $course['name'] }} Tutorial</h5>
                        <p class="card-text course-subtitle">This course provides a comprehensive guide to {{ $course['name'] }} from beginner to advanced levels.</p>
                        <div class="mt-auto d-flex justify-content-between align-items-center pt-3">
                            <span class="course-fee">Free</span>
                            <a href="{{ route('courses.show', $slug) }}" class="btn custom-search-btn rounded-pill">Learn Now</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>


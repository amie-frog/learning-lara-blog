<x-layout>
    <section class="container py-5">
<div class="container">
<div class="row w-100">
<div class="col-lg-6 d-flex align-items-center justify-content-center justify-content-lg-start p-5">
<div class="text-white text-center text-lg-start">
<p class="h5 fw-light text-primary-gradient">Web Development</p>
<h1 class="display-3 fw-bold">Learning Path</h1>
<p class="mt-4 lead text-white-50">
Follow a clear, step-by-step path to become a professional developer.
</p>
{{-- <a href="#" class="btn btn-lg custom-search-btn rounded-pill mt-3">
Watch Learning Path
</a> --}}
</div>
</div>
<div class="col-lg-6 d-none d-lg-flex justify-content-center align-items-center">
<!-- Image for the Learning Path graphic -->
<img src="{{ asset('img/path1.jpg') }}" alt="Learning Path Graphic" class="img-fluid" style="max-height: 600px; filter: drop-shadow(0 0 10px #00c6ff); width: 100%; height: auto; object-fit: contain;">
</div>
</div>
</div>
</section>

<!-- New Section for Learning Path Steps -->
<section class="container py-5">
    <div class="text-center mb-5">
        <h2 class="hero-title">
            <span class="text-primary-gradient">Your</span> Journey to a Professional Developer
        </h2>
    </div>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <!-- Step 1: HTML & CSS -->
        <div class="col">
            <div class="card course-card h-100 p-3 text-center">
                <div class="mx-auto my-3" style="width: 80px; height: 80px; background-color: #1a2a53; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #007bff;">
                    <span class="h2 fw-bold text-white">1</span>
                </div>
                <h5 class="card-title course-title mt-2">HTML & CSS Fundamentals</h5>
                <p class="card-text course-subtitle">Learn the foundational languages of the web to structure content and apply stunning styles.</p>
            </div>
        </div>

        <!-- Step 2: JavaScript -->
        <div class="col">
            <div class="card course-card h-100 p-3 text-center">
                <div class="mx-auto my-3" style="width: 80px; height: 80px; background-color: #1a2a53; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #007bff;">
                    <span class="h2 fw-bold text-white">2</span>
                </div>
                <h5 class="card-title course-title mt-2">Modern JavaScript</h5>
                <p class="card-text course-subtitle">Master the core concepts of JavaScript to add interactivity and dynamic behavior to your websites.</p>
            </div>
        </div>

        <!-- Step 3: Back-end Development -->
        <div class="col">
            <div class="card course-card h-100 p-3 text-center">
                <div class="mx-auto my-3" style="width: 80px; height: 80px; background-color: #1a2a53; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #007bff;">
                    <span class="h2 fw-bold text-white">3</span>
                </div>
                <h5 class="card-title course-title mt-2">PHP & Laravel</h5>
                <p class="card-text course-subtitle">Build powerful server-side applications and APIs using the world's most popular backend stack.</p>
            </div>
        </div>

        <!-- Step 4: Database & APIs -->
        <div class="col">
            <div class="card course-card h-100 p-3 text-center">
                <div class="mx-auto my-3" style="width: 80px; height: 80px; background-color: #1a2a53; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #007bff;">
                    <span class="h2 fw-bold text-white">4</span>
                </div>
                <h5 class="card-title course-title mt-2">Database & APIs</h5>
                <p class="card-text course-subtitle">Learn how to manage data with MySQL and connect your applications through RESTful APIs.</p>
            </div>
        </div>

        <!-- Step 5: Version Control -->
        <div class="col">
            <div class="card course-card h-100 p-3 text-center">
                <div class="mx-auto my-3" style="width: 80px; height: 80px; background-color: #1a2a53; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #007bff;">
                    <span class="h2 fw-bold text-white">5</span>
                </div>
                <h5 class="card-title course-title mt-2">Git & GitHub</h5>
                <p class="card-text course-subtitle">Collaborate effectively with other developers and manage your code with version control.</p>
            </div>
        </div>

        <!-- Step 6: Deployment -->
        <div class="col">
            <div class="card course-card h-100 p-3 text-center">
                <div class="mx-auto my-3" style="width: 80px; height: 80px; background-color: #1a2a53; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #007bff;">
                    <span class="h2 fw-bold text-white">6</span>
                </div>
                <h5 class="card-title course-title mt-2">Deployment</h5>
                <p class="card-text course-subtitle">Take your applications live on a server and share them with the world.</p>
            </div>
        </div>
    </div>
</section>

{{-- <section class="container py-5">
    <div class="row">
        <div class="col-12 text-center">
            <h2 class="text-white mb-4">Choose Your Path</h2>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">Full Stack</button>
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">Vue & Laravel</button>
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">React & Laravel</button>
                <button type="button" class="btn course-badge rounded-pill px-4 py-2">MERN Stack</button>
            </div>
        </div>
    </div>
</section> --}}

</x-layout>

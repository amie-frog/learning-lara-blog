<x-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-white">
            {{ __('My Profile') }}
        </h2>
    </x-slot>
    @if (session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif
    <div class="row mt-5">
        <div class="col-md-4 text-center ">
            <div class="profile-card d-inline-block">
                <div class="d-flex align-items-center mb-2">
                    @if (auth()->user()->avatar)
                        <img src="{{asset('storage/'.auth()->user()->avatar)}}" class="profile-avatar rounded-circle me-3" alt="User Profile" style=" width: 60px;  height: 60px;  object-fit: cover; ">
                    @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=E53935&color=fff"
                        class="profile-avatar rounded-circle me-3"  alt="User Profile">
                     @endif
                    <div>
                        <h3 class="profile-name text-white mb-0">{{ auth()->user()->name }}</h3>
                        <p class="profile-email mb-0">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="row">
                <div class="col-6 mb-3">
                    <div class="stat-card learning-card">
                        <h4 class="stat-number">1</h4>
                        <p class="stat-label">Courses Learning</p>
                    </div>
                </div>
                <div class="col-6 mb-3">
                    <div class="stat-card completed-card">
                        <h4 class="stat-number">0</h4>
                        <p class="stat-label">Courses Completed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <h1 class="hero-title text-center mt-5 mb-5">My Certificate</h1>

    <h1 class="hero-title text-center mt-5 mb-5">My Course</h1>
</x-layout>

  {{-- <nav class="navbar navbar-dark bg-dark">
      <div class="container">
          <img class="d-block mx-auto mb-4 rounded margin-end" src="{{asset('img/logo.png')}}" alt="" width="150" />
        <a class="navbar-brand" href="/">Blog For You</a>
        <div class="d-flex">
          <a href="#home" class="nav-link">Home</a>
          <a href="#blogs" class="nav-link">Blogs</a>
          <a href="#subscribe" class="nav-link">Subscribe</a>
        </div>
      </div>
    </nav> --}}
  {{-- <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="/">
      <img src="{{ asset('img/logo.png') }}" alt="Logo" width="60" height="60" class="me-2 rounded">
      <strong>Blog For You</strong>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
      <ul class="navbar-nav gap-3">
        @guest
         <li class="nav-item">
          <a href="register" class="nav-link">Register</a>
        </li>
        <li class="nav-item">
          <a href="login" class="nav-link">Login</a>
        </li>
        @else
            <li class="nav-item">
          <a href="" class="nav-link">Welcome {{auth()->user()->name}}</a>
        </li>
         <form action="logout" method="post">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link">
                        LogOut
                    </button>

                </form>
        @endguest

        <li class="nav-item">
          <a href="#blogs" class="nav-link">Blogs</a>
        </li>
        <li class="nav-item">
          <a href="#subscribe" class="nav-link">Subscribe</a>
        </li>
      </ul>
    </div>
  </div>
</nav> --}}
  <nav class="navbar navbar-expand-lg py-3" style="background-color: #0c1a3b;">
      <div class="container">
          <a class="navbar-brand d-flex align-items-center" href="/">
              <img src="{{ asset('img/logo.png') }}" alt="Logo" width="60" height="60" class="me-2 rounded">
              <strong>Blog For You</strong>
          </a>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
              aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
              <ul class="navbar-nav align-items-lg-center gap-3">
                  <li class="nav-item">
                      <a class="nav-link text-white" href="#home">Home</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link text-white" href="{{ route('courses.index') }}">Courses</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link text-white" href="{{route('learning.path')}}">Learning Path</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link text-white" href="#blogs-tricks">Blogs &amp; Tricks</a>
                  </li>

                  @guest
                      <li class="nav-item">
                          <a href="register" class="nav-link text-white">Register</a>
                      </li>
                      <li class="nav-item">
                          <a href="login" class="nav-link text-white">Login</a>
                      </li>
                  @else
                     <li class="nav-item">
                        <a class="nav-link text-white" href="{{route('quizzes')}}">Quizzes</a>
                    </li>

                      <li class="nav-item dropdown d-flex align-items-center">
                          <a class="nav-link text-white dropdown-toggle" href="#" role="button"
                              data-bs-toggle="dropdown" aria-expanded="false">
                              @if (auth()->user()->avatar)
                                  <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Profile Image"
                                      class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                              @else
                                  <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0D8ABC&color=fff"
                                      class="rounded-circle" width="30" height="30" alt="User Profile">
                              @endif

                          </a>
                          <ul class="dropdown-menu dropdown-menu-dark">
                              <li><a class="dropdown-item" href="{{ route('profile.show') }}">Profile</a></li>
                              <li><a class="dropdown-item" href="{{ route('settings') }}">Settings</a></li>
                              <li>
                                  <hr class="dropdown-divider">
                              </li>
                              <li>
                                  <form action="{{ route('logout') }}" method="post" class="dropdown-item p-0">
                                      @csrf
                                      <button type="submit"
                                          class="btn btn-link text-white text-decoration-none w-100 text-start">
                                          Logout
                                      </button>
                                  </form>
                              </li>
                          </ul>
                      </li>
                      <li class="nav-item">
                          <a href="#" class="nav-link text-white d-flex align-items-center">
                              <i class="bi bi-bell-fill"></i>
                          </a>
                      </li>
                  @endguest
              </ul>
          </div>
      </div>
  </nav>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

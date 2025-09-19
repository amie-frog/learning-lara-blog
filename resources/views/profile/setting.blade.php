                    <x-profile-sidebar>
                        <div class="col-md-9 mt-4 mt-md-0">
                            <div class="setting-content">
                                 @if (session('success'))
                                    <div class="alert alert-success text-center">{{ session('success') }}</div>
                                @endif
                                <div class="d-flex align-items-center mb-4">
                                    <div class="profile-avatar-container position-relative me-3">
                                        @if (auth()->user()->avatar)
                                            <img src="{{asset('storage/'.auth()->user()->avatar)}}"  class="rounded-circle profile-img" alt="Profile Picture">
                                            @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=E53935&color=fff"
                                            class="rounded-circle profile-img" alt="Profile Picture">
                                            @endif
                                      <a href="#" class="edit-icon" data-bs-toggle="modal" data-bs-target="#uploadImageModal">
                                            <i class="bi bi-camera-fill"></i>
                                        </a>
                                    </div>
                                    <div>
                                        <h4 class="text-white">{{ auth()->user()->name }}</h4>
                                        <span class="badge bg-warning text-dark premium-badge">Premium User</span>
                                    </div>
                                </div>

                                <form method="POST" action="{{ route('settings.store') }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control form-control-dark" id="name"
                                            name="name" value="{{ auth()->user()->name }}">
                                        @error('name')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" class="form-control form-control-dark" id="username"
                                            name="username" value="{{ auth()->user()->username }}">
                                        @error('username')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control form-control-dark" id="email"
                                            name="email" value="{{ auth()->user()->email }}">
                                        @error('email')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="dob" class="form-label">Choose Date Of Birth</label>
                                        <p class="form-text-small">There will be special activities for Birthday person
                                            in the future.</p>
                                        <input type="date" class="form-control form-control-dark" id="dob"
                                            name="dob" value="{{ auth()->user()->DOB }}">
                                        @error('dob')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="job" class="form-label">Job</label>
                                        <input type="text" class="form-control form-control-dark" id="job"
                                            name="job" placeholder="Junior Laravel Developer"
                                            value="{{ auth()->user()->job }}">
                                        @error('job')
                                            <p class="text-danger small mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-primary subscribe-btn">Save Profile</button>
                                </form>
                            </div>
                        </div>
                        <div class="modal fade" id="uploadImageModal" tabindex="-1"
                            aria-labelledby="uploadImageModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content custom-modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="uploadImageModalLabel">Upload Profile Picture</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <div class="mb-3">
                                            @if (auth()->user()->avatar)
                                                <img id="currentProfileImage"
                                                    src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                                    class="rounded-circle mb-3"
                                                    style="width: 150px; height: 150px; object-fit: cover;">
                                            @else
                                                <img id="currentProfileImage"
                                                    src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=E53935&color=fff"
                                                    class="rounded-circle mb-3"
                                                    style="width: 150px; height: 150px; object-fit: cover;">
                                            @endif
                                        </div>
                                        <form id="uploadImageForm" action="{{route('change.image')}}"
                                            method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="input-group mb-3">
                                                <input type="file" name="image"
                                                    class="form-control form-control-dark" id="profileImageInput">
                                            </div>
                                            <button type="submit" class="btn subscribe-btn w-100">Upload</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </x-profile-sidebar>
@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editIcon = document.querySelector('.edit-icon');
        const uploadModal = new bootstrap.Modal(document.getElementById('uploadImageModal'));

        if (editIcon) {
            editIcon.addEventListener('click', function (event) {
                event.preventDefault();
                uploadModal.show();
            });
        }
    });
</script>
@endsection

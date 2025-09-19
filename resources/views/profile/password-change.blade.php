<x-profile-sidebar>
<div class="col-md-9 mt-4 mt-md-0">
    <div class="setting-content">
        <h4 class="text-white mb-4">Change Password</h4>
    @if (session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
         @elseif(session('error'))
     <p class="alert alert-danger text-center">{{ session('error') }}</p>
    @endif
        <form method="post" action="{{route('password.store')}}">
            @csrf
            <div class="mb-3">
                <label for="currentPassword" class="form-label">Current Password</label>
                <input type="password" class="form-control form-control-dark" id="currentPassword" name="currentPassword">
                @error('currentPassword')
                    <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="newPassword" class="form-label">New Password</label>
                <input type="password" class="form-control form-control-dark" id="newPassword" name="newPassword">
                @error('newPassword')
                    <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
            <div class="mb-3">
                <label for="confirmPassword" class="form-label">Confirm New Password</label>
                <input type="password" class="form-control form-control-dark" id="confirmPassword" name="newPassword_confirmation">
                 @error('confirmPassword')
                    <p class="text-danger">{{$message}}</p>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary subscribe-btn">Update Password</button>
        </form>
    </div>
</div>
</x-profile-sidebar>

<x-profile-sidebar>
<div class="col-md-9 mt-4 mt-md-0">
    <div class="setting-content">
        <h4 class="text-white mb-4">Change Email</h4>
        @if (session('success'))
            <div class="alert alert-success text-center">{{session('success')}}</div>
        @endif
        <form method="post" action="{{route('change.email.store')}}">
            @csrf
            <div class="mb-3">
                <label for="eamil" class="form-label">Email</label>
                <input type="eamil" class="form-control form-control-dark" id="email" name="email">
                @error('email')
                    <p class="text-danger mt-1 text-small">{{$message}}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary subscribe-btn">Update Email</button>
        </form>
        <small>We will send to your email when we upload a new post or youtube video.</small>
    </div>
</div>
</x-profile-sidebar>

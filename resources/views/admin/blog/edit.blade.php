<x-admin-layout>
    <div class="d-flex justify-content-center align-items-center min-vh-100">
        <div class="w-100"> {{-- Adjust max-width as needed --}}
            <div class="card shadow-lg rounded-3 p-5">
                <h2 class="h2 fw-bold text-center mb-4 text-dark">Create New Blog Post</h2>

                <form action="{{ route('blogs.editStore',$blog->id) }}" method="POST" enctype="multipart/form-data" class="row g-4">
                    @csrf

                    <!-- Title Input -->
                    <x-form.input name="title" value="{{$blog->title}}"></x-form.input>
                    <!-- Slug Input -->
                    <x-form.input name="slug" value="{{$blog->slug}}"></x-form.input>
                    <x-form.input name="intro" value="{{$blog->intro}}"></x-form.input>
                    <!-- Thumbnail Input -->
                  <x-form.input name="image" type="file"></x-form.input>
                  <img src="{{asset('storage/'.$blog->image)}}" alt="" width="100px" height="200px">

                    <!-- Category Select -->
                    <div class="col-12">
                        <label for="categories_id" class="form-label text-secondary">Category</label>
                        <select name="categories_id" id="categories_id" class="form-select form-select-lg rounded">
                            <option value="">Select a category</option>
                            {{-- Assume $categories is passed from the controller --}}
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('categories_id',$blog->category->id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('categories_id')
                            <p class="text-danger small mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Body Textarea -->
                   <x-form.textarea name="body" value="{!!$blog->body!!}"></x-form.textarea>

                    <!-- Submit Button -->
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm rounded">
                            Publish Blog Post
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>


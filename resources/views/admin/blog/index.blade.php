<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight text-white">
            {{ __('Blog Posts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="admin-panel-card overflow-hidden shadow-sm sm:rounded-lg">
                @if (session('success'))
                    <div class="alert alert-success text-center">{{ session('success') }}</div>
                @endif
                <div class="p-6 text-gray-900 admin-panel-content">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="text-lg font-medium text-white">List of Blog Posts</h3>
                        <a href="{{ route('blogs.create') }}" class="btn btn-primary admin-btn">Create Blog</a>
                    </div>

                    <div class="mt-6 table-responsive">
                        <table class="table admin-table">
                            <thead class="thead-dark">
                                <tr>
                                    <th scope="col">No.</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">Intro</th>
                                    <th scope="col" style="width: 150px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($blogs as $post)
                                <tr>
                                    <th scope="row">{{ $post->id }}</th>
                                    <td><a href="/blog/{{ $post->slug }}" target="_blank" class="text-white">{{ $post->title }}</a></td>
                                    <td>{{ $post->intro }}</td>
                                    <td>
                                        <a href="{{ route('blogs.editPage', $post->id) }}" class="btn admin-btn-warning btn-sm me-2">Edit</a>
                                        <form action="" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn admin-btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $blogs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>

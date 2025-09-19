<x-layout>

    <div class="container py-5">
        <h2 class="mb-4">{{ $course['name'] }} Playlist</h2>
        <div class="row">
            @foreach($videos as $video)
                <div class="col-md-6 mb-4">
                    <h5>{{ $video['snippet']['title'] }}</h5>
                <iframe width="100%" height="315"
                        src="https://www.youtube.com/embed/{{ $video['snippet']['resourceId']['videoId'] }}"
                        frameborder="0" allowfullscreen>
                </iframe>
            </div>
        @endforeach
</div>
</x-layout>

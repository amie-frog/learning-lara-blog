{{-- {{-- <x-card-wrapper>
                <div class="d-flex">
                    <div>
                        <img src="{{$comment->author->avatar }}" width="50" height="50" class="rounded-circle" alt="">
                    </div>
                    <div class="ms-3">
                        <h5>{{$comment->author->name}}</h5>
                        <p class="text-secondary">{{$comment->created_at->diffForHumans()}}</p>
                    </div>
                </div>
                <p class="mt-1">
                    {{$comment->body}}
                </p>
</x-card-wrapper> --}}


<x-card-wrapper>
    <div class="d-flex">
        <div>
            <img src="{{ $comment->author->avatar }}" width="50" height="50" class="rounded-circle">
        </div>
        <div class="ms-3 flex-grow-1">
            <h5 class="text-primary">{{ $comment->author->name }}</h5>
            <p class="text-secondary">{{ $comment->created_at->diffForHumans() }}</p>
        </div>
        @if (isset(auth()->user()->id) && $comment->author->id === auth()->user()->id)

            <div class="d-flex justify-content-end align-items-start">
               <form action="/comment/delete/{{$comment->id}}" method="post">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        Delete
                    </button>
               </form>

        </div>
        @endif
    </div>
    <p class="mt-1">
        {{ $comment->body }}
    </p>
</x-card-wrapper>

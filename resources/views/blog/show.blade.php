{{-- <x-layout>


    <h1>{{$blog->title}}</h1>
    <span>{{$blog->intro}}</span>
    <p>{{$blog->body}}</p>


<a href="/"> Back </a>

</x-layout> --}}

<x-layout>

     @if (session('success'))
        <div class="alert alert-success text-center">{{session('success')}}</div>
    @endif
        <!-- singloe blog section -->
    <div class="container">
      <div class="row">
        <div class="col-md-6 mx-auto text-center">

            <img
                src="{{asset('storage/' .$blog->image)}}"
                class="card-img-top"
                alt="{{ $blog->title ?? 'Blog Post Image' }}"
            />
          <h3 class="my-3">{{$blog->title}}</h3>
          <div>
                <div><a href="/?username={{$blog->author->username}}">Author - {{$blog->author->name}}</a></div>
                <a href="/?category={{$blog->category->slug}}">
                      <div class="badge bg-primary mt-3">Category Name - {{$blog->category->name}}</div>
                </a>

                    <form action="{{route('subscribeHandler',$blog->slug)}}" method="POST">
                        @csrf
                        @auth
                            @if (auth()->user()->isSubscribedTo($blog))
                            <div class="mt-3">
                                <button type="submit" class="btn btn-danger btn-sm">Unsubscribe</button>
                            </div>

                            @else
                            <div class="mt-3">
                                    <button type="submit" class="btn btn-warning btn-sm">Subscribe</button>
                            </div>
                            @endif
                        @endauth
                    </form>

                <div class="text-secondary mt-3">Publish Date - {{$blog->created_at->diffForHumans()}}</div>
          </div>
          <p class="lh-md mt-3">
            {!!$blog->body!!}
          </p>

        </div>
      </div>
    </div>

    {{-- comment-form section --}}

    <section class="container">
        <div class="col-md-8 mx-auto">

        @auth
          <x-comment-form :blog="$blog" />
        @else
        <p class="text-center">please <a href="/login"> Login </a> to participate in this discussion. </p>
        @endauth


        </div>
        </div>
    </section>



    {{-- comment Section --}}
    @if ($blog->comments->count())

    <x-comment :comments="$blog->comments()->latest()->paginate(3)"></x-comment>

    @endif
    <!-- subscribe new blogs -->
    {{-- <x-subscribe/> --}}
    <x-you-may-like-section :randomBlog='$randomBlog'/>
</x-layout>

<section class="container">
        <div class="col-md-8 mx-auto">

            <h3 class="my-3 text-secondary">Comment ( {{count($comments)}} )</h3>
            {{-- single comment card --}}
            @foreach ($comments as $comment)
                <x-single-component :comment="$comment"/>
            @endforeach
        </div>

        {{$comments->links()}}
    </section>

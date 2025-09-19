{{-- <x-layout >
    @foreach ($blogs as $item)

    <div class="{{$loop->odd ? 'bg-pink' : '' }}" >
        <h1><a href="/blog/{{$item->slug}}">{{$item->title}}</a></h1>
        <h2><a href="/category/{{$item->category->slug}}">{{$item->category->name}}</a></h2>
        <p> Publish at : {{$item->created_at->diffForHumans()}}</p>
        <p><a href="user/{{$item->author->username}}">Author:: {{$item->author->name}}</a></p>
        <span>{{$item->intro}}</span>
        <p>{{$item->body}}</p>
    </div>
  @endforeach
</x-layout> --}}


<x-layout>


       @if (session('success'))
        <div class="alert alert- text-center">{{session('success')}}</div>
    @endif
     <!-- hero section -->
    <x-hero/>

    <x-three-section :blogs='$blogs'/>


    <!-- blogs section -->
    <x-blog-section
    :blogs='$blogs'
    :currentCategories='$currentCategories??null'/>


    <!-- subscribe new blogs -->

 <x-subscribe/>

</x-layout>



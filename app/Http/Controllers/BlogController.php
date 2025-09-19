<?php

namespace App\Http\Controllers;

use App\Blog;
use App\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BlogController extends Controller
{
    //
    public function index(){
        return view ('blog.index',[
            // 'blogs'=>$this->getSearchValue(),
            'blogs'=>Blog::latest()
                            ->filter(request(['search','category','username']))
                            ->paginate(5)
                            ->withQueryString()
        ]);
}

public function show (Blog $blog){

    return view('blog.show',[
        'blog'=> $blog,
        'randomBlog'=>Blog::inRandomOrder()->take(3)->get(),

    ]
);
}


//subscribe or not
public function subscribeHandler(Blog $blog)
{
    if(auth()->user()->isSubscribedTo($blog))
    {
        $blog->unSubscribed();
    }
    else
    {
        $blog->subscribed();
    }

    return redirect()->back();
}




//admin blog store
// public function store(Request $request)
// {
//    $request->validate([
//         'title'=>'required',
//         'slug'=>'required|unique:blogs,slug',
//         'categories_id'=>'required',
//         'body'=>'required',
//         'image'=>'required'
//    ]);


//    Blog::create([
//         'title'=>$request->title,
//         'categories_id'=>$request->categories_id,
//         'user_id'=>auth()->user()->id,
//         'intro'=>$request->intro,
//         'slug'=>$request->slug,
//         'body'=>$request->body,
//    ]);

//    return redirect()->back('/');

// }




// private function getSearchValue()
// {

//


//     // $query=Blog::latest();

//     // $query->when(request('search'),function($query,$search)
//     // {
//     //         $query->where('title','LIKE', '%' .request('search').'%')
//     //                     ->orWhere('body','LIKE','%'.request('search').'%')
//     //                     ->orWhere('intro','LIKE','%'.request('search').'%');
//     // });
//         // if(request('search')){
//         //     $blogs=$blogs->where('title','LIKE', '%' .request('search').'%')
//         //                 ->orWhere('body','LIKE','%'.request('search').'%')
//         //                 ->orWhere('intro','LIKE','%'.request('search').'%');
//         // }
//         // return $query->get();
// }
}

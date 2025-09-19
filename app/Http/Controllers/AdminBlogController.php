<?php

namespace App\Http\Controllers;

use App\Blog;
use App\Categories;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Auth\Events\Validated;


class AdminBlogController extends Controller
{
    //admin index
    public function index()
    {
        $blogs=Blog::paginate(5);
        return view('admin.blog.index',compact('blogs'));
    }
    //admin blog create
    public function create()
    {
        $categories= Categories::get();
        return view('admin.blog.create',compact('categories'));
    }
 public function store(Request $request)
    {
        // 1. Validate the incoming request data
        $validatedData = $request->validate([
            'title'        => ['required', 'string', 'max:255'],
            'slug'         => ['required', 'string', 'max:255', 'unique:blogs'],
            'intro'         =>'required',
            'image'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'], // For image uploads
            'categories_id' => ['required', 'exists:categories,id'], // Ensure category_id exists in categories table
            'body'         => ['required', 'string'],
        ]);

        // 2. Handle the thumbnail upload if present
        $thumbnailPath = null;
        if ($request->hasFile('image')) {
          $thumbnailPath = $request->file('image')->store('thumbnails', 'public');
            // 'thumbnails' is the folder inside storage/app/public
        }

        // 3. Create a new Blog instance
        $blog = new Blog();

        // 4. Assign validated data and derived values
        $blog->title = $validatedData['title'];
        $blog->slug = $validatedData['slug'];
        $blog->categories_id = $validatedData['categories_id']; // This now matches your DB column
        $blog->body = $validatedData['body'];
        $blog->intro= $validatedData['intro'];
        $blog->image = $thumbnailPath; // Save the path to the thumbnail

        // Assign the user_id of the authenticated user
        $blog->user_id = auth()->id(); // Or auth()->user()->id;

        // 5. Save the blog post to the database
        $blog->save();

        // 6. Redirect or return a response
        return redirect()->route('home')->with('success', 'Blog post created successfully!');
    }

    //blog edit page
    public function editPage(Blog $blog)
    {
       $blog=Blog::where('id',$blog->id)->first();
        $categories=Categories::get();
        return view('admin.blog.edit',compact('categories','blog'));
    }

    public function editStore(Request $request, $id)
    {
        $request->validate([
            'title'=>'required',
            'slug' => ['required', 'string', 'max:255', Rule::unique('blogs','slug')->ignore($id)],
            'intro'=>'required',
            'image'    => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'], // For image uploads
            'categories_id' => ['required', 'exists:categories,id'], // Ensure category_id exists in categories table
            'body'         => ['required', 'string'],
        ]);
        // dd($request->all());

        $thumbnailPath = null;
        if($request->hasFile('image'))
        {
           $thumbnailPath=$request->file('image')->store('thumbnails','public');
        }


        
        $blog=Blog::findOrFail($id);
       $blog->update([
            'title'=> $request->title,
            'slug'=> $request->slug,
            'intro'=>$request->intro,
            'image'=> $thumbnailPath ?? $blog->image,
            'categories_id'=>$request->categories_id,
            'body'=>$request->body
        ]);

        return redirect()->route('admin.index')->with('success','This blog updated successfully');

    }
}

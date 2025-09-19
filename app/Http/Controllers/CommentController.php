<?php

namespace App\Http\Controllers;

use App\Blog;
use App\Comment;
use App\Mail\SubscriberMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CommentController extends Controller
{
    //

    public function store(Blog $blog)
    {
       request()->validate([
            'body'=>'required'
        ]);

       $subscriber= $blog->subscribers->filter(fn($subscriber) => $subscriber->id !=  auth()->id());

       $subscriber->each(function ($subscriber) use ($blog)
       {
            Mail::to($subscriber->email)->send(new SubscriberMail($blog));
       }
    );

        $blog->comments()->create([
            'body' => request('body'),
            'user_id' => auth()->id(),
        ]);



        return redirect('/blog/'.$blog->slug)
            ->with('success', 'Your comment has been added successfully!');
    }


    //comment Delete
    public function delete(Comment $comment)
    {
       Comment::where('id',$comment->id)->delete();
       return redirect()->back()->with('success','Your comment has been deleted successfully');
    }
}

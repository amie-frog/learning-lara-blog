<?php

namespace App;
use App\User;
use App\Comment;
use App\Categories;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blog extends Model
{
    use HasFactory;
    //
    protected $fillable=['title','slug','intro','body','user_id','categories_id'];

    protected $with=['category','author'];


    public function category()
    {
        return $this->belongsTo(Categories::class,'categories_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    //search filter
    public function scopeFilter($query,$filter)
    {
        $query->when($filter['search']?? false,function($query,$search)
            {

                   $query->where(function($query) use ($search){    //logical grouping
                        $query-> where('title','LIKE', '%' .$search.'%')
                                ->orWhere('body','LIKE','%'.$search.'%')
                                ->orWhere('intro','LIKE','%'.$search.'%');
                   });
            });
        //category key
        $query->when($filter['category']?? false,function($query,$slug)
                {

                    $query->whereHas('category',function($query) use ($slug)
                    {
                        $query->where('slug',$slug);
                    });
                });


        //user key
        $query->when($filter['username']?? false,function ($query,$username){

            $query->whereHas('author',function($query) use ($username){
                $query->where('username',$username);
            });
        });

        }



        public function comments()
        {
            return $this->hasMany(Comment::class);
        }


        public function subscribers()
        {
            return $this->belongsToMany(User::class);
        }

         //subscribe

        public function subscribed()
        {
            return $this->subscribers()->attach(auth()->user());
        }

        //unscribe
        public function unSubscribed()
        {
            return $this->subscribers()->detach(auth()->user());
        }

}

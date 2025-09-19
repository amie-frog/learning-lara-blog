<?php

namespace App;

use App\Blog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Categories extends Model
{
    use HasFactory;
    //
    protected $fillable=['name,slug'];

     public function blog()
     {
        return $this->hasMany(Blog::class);
     }
}

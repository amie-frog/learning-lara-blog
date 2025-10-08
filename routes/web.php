<?php

use App\User;
use App\Categories;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AdminBlogController;
use App\Http\Controllers\QuizzesController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/',[BlogController::class,'index'])->name('home');

Route::get('blog/{blog:slug}',[BlogController::class,'show']);

//comment store
Route::post('blog/{blog:slug}/comments',[CommentController::class,'store']);
Route::post('comment/delete/{comment}',[CommentController::class,'delete']);


//subscribe
Route::post('blogs/{blog:slug}/subscribe',[BlogController::class,'subscribeHandler'])->name('subscribeHandler');

//course
Route::get('courses',[CourseController::class,'course'])->name('courses.index');
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');

//learning Path
Route::get('/learning-path', [CourseController::class, 'learningPath'])->name('learning.path');

//quiz
Route::get('quizzes',[QuizzesController::class,'index'])->middleware('auth')->name('quizzes');
Route::get('quizzes/show/{quiz}',[QuizzesController::class,'show'])->middleware('auth')->name('quizzes.show');

//quiz submit
Route::post('/quiz-submit', [QuizzesController::class, 'submit'])->name('quiz.submit');

// Route::get('certificate/{}')

//register form
Route::get('register',[AuthController::class,'register'])->middleware('guest');
Route::post('register',[AuthController::class,'store'])->middleware('guest');
//login For
Route::get('login',[AuthController::class,'login'])->middleware('guest');
Route::post('login',[AuthController::class,'create'])->middleware('guest');

//profile
Route::get('/profile', [AuthController::class, 'show'])->middleware('auth')->name('profile.show');
//profile edit page
Route::get('/settings', [AuthController::class, 'setting'])->middleware('auth')->name('settings');
//profile  info edit store
Route::post('settings/store',[AuthController::class,'settingStore'])->middleware('auth')->name('settings.store');
//profile image change store
Route::post('/change/image',[AuthController::class,'changeimage'])->middleware('auth')->name('change.image');
//password change page show
Route::get('/password',[AuthController::class,'passwordChange'])->middleware('auth')->name('password.change');
//password change store
Route::post('/password/store',[AuthController::class,'passwordStore'])->middleware('auth')->name('password.store');

Route::get('/invoice/list',[AuthController::class,'invoiceList'])->middleware('auth')->name('invoice.list');
//email change page
Route::get('/change/email',[AuthController::class,'changeEmail'])->middleware('auth')->name('chnage.email');
//change email store
Route::post('/change/email',[AuthController::class,'changeEmailStore'])->middleware(('auth'))->name('change.email.store');



//logout
Route::post('logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');



//admin
Route::get('admin/dashboard',[AdminBlogController::class,'index'])->name('admin.index');
Route::get('admin/blog/create',[AdminBlogController::class,'create'])->name('blogs.create')->middleware('admin');
Route::post('admin/blog/store',[AdminBlogController::class,'store'])->name('blogs.store')->middleware('admin');
Route::get('admin/blog/editPage/{blog:id}',[AdminBlogController::class,'editPage'])->name('blogs.editPage')->middleware('admin');
Route::post('admin/blog/editStore/{blog:id}',[AdminBlogController::class,'editStore'])->name('blogs.editStore')->middleware('admin');


// Route::get('category/{category:slug}',function(Categories $category)
// {
//         return view('blogs',[
//             'blogs'=>$category->blog,
//             'categories'=>Categories::all(),
//              'currentCategories'=>$category
//         ]);
// });

// Route::get('user/{user:username}',function(User $user){
//     return view('blogs',[
//         'blogs'=>$user->blogs,
//         'categories'=>Categories::all()
//     ]);
// });

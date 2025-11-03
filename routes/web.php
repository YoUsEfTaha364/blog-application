<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\ThemeController;
use Illuminate\Support\Facades\Route;



/// themes

Route::controller(ThemeController::class)->group(function(){
     Route::get("/","index")->name("theme.index");
     Route::get("category/{id}","category")->name("theme.category");
     Route::get("contact","contact")->name("theme.contact");
     Route::get("singleBlog","singleBlog")->name("theme.singleBlog");
    //  Route::get("register","register")->name("theme.register");
    //  Route::get("login","login")->name("theme.login");
});


     //subscribers  

     Route::post("subscriber/store",[SubscriberController::class,"store"])->name("subscriber.store");





     //contacts  

     Route::post("contact/store",[ContactController::class,"store"])->name("contact.store");


    // blogs
   route::get("blogs/my-blogs",[BlogController::class,"myBlogs"])->name("blogs.my-blogs");
    Route::resource("blogs",BlogController::class);

   //comments
  Route::post("comment/store/{id}",[CommentController::class,"store"])->name("comments.store");



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

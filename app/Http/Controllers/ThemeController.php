<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index(){
         $blogs=Blog::paginate("1");
         $sliderBlogs=Blog::latest()->take(5)->get();


        
        
        return view("themes.index",compact("blogs","sliderBlogs"));
    }
    public function category($id){
        $categoryName=Category::find($id)->name;
        $blogs=Blog::where("category_id",$id)->paginate(2);
        return view("themes.category",compact("blogs","categoryName"));
    }
    public function contact(){
        
        return view("themes.contact");
    }
    public function singleBlog(){
        
        return view("themes.singleBlog");
    }
    // public function register(){
        
    //     return view("themes.register");
    // }
    // public function login(){
        
    //     return view("themes.login");
    // }
}

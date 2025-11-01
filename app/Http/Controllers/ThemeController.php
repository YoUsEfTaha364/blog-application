<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index(){
        
        return view("themes.index");
    }
    public function category(){
        
        return view("themes.category");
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

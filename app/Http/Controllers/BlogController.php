<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogForm;
use App\Http\Requests\UpdateBlog;
use App\Models\Blog;
use App\Models\Category;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Storage;



class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(Auth::check()){
        $categories=Category::all();
        return view("themes.blogs.create",compact("categories"));

        }

        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogForm $request)
    {
        
        $data=$request->validated();
        // image uploading 
        //1-get image
        $image=$request->image;
        //2-change image name
        $newImageName=time() . "-" . $image->getClientOriginalName();
        //3-save image in sorage
        $image->storeAs("blogs",$newImageName,"public");
        //4-save the image in database

        $data["image"]=$newImageName;
        $data["user_id"]=Auth::user()->id;

        Blog::create($data);

        return back()->with("createBlog","Created Successfuly");
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
           if(Auth::check()){
        
        return view("themes.singleBlog",compact("blog"));
        }

        abort(404);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        if($blog->user->id==Auth::user()->id){
        $categories=Category::get();
       
        return view("themes.blogs.edit",compact("blog","categories"));
        }
        abort(404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBlog $request, Blog $blog)
    {
        if($blog->user->id==Auth::user()->id){
        
        $data=$request->validated();

        if($request->hasFile("image")){
            
        // image uploading 
        //0-delete old image from storage
      Storage::disk('public')->delete('blogs/'. $blog->image);
        //1-get image
        $image=$request->image;
        //2-change image name
        $newImageName=time() . "-" . $image->getClientOriginalName();
        //3-save image in sorage
        $image->storeAs("blogs",$newImageName,"public");
        //4-save the image in database

        $data["image"]=$newImageName;


        }
    

        $blog->update($data);

        return back()->with("updateBlog","Updated Successfuly");
    }
        abort(404);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        if($blog->user->id==Auth::user()->id){
        // 1-delete image from storage
        Storage::delete("public/blogs/" . $blog->image);
        Blog::destroy($blog->id);

        
        return back()->with("deleteBlog","Deleted Successfuly");

        }
        abort(404);
    }
     
    public function myBlogs()
    {
         if(Auth::check()){
        $blogs=Blog::where("user_id",Auth::user()->id)->paginate(3);
        return view("themes.blogs.my-blogs",compact("blogs"));
         }

         abort(404);
    }
}

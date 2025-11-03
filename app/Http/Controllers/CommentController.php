<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentsRequest;
use App\Models\Comment ;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(CommentsRequest $request,$id)  {
        
         $data=$request->validated();
        
            $data["blog_id"]=$id;
         Comment::create($data);
         

         return back()->with("createComment","Comment Created Successfuly");

        
    }
}

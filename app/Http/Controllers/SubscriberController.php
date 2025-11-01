<?php

namespace App\Http\Controllers;

use App\Models\subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
     public function store(Request $request){
        $data= $request->validate(
            ["email"=>"email|required|unique:subscribers,email"]
         );

         subscriber::create($data);


         return back()->with("status","subscribed successfuly");
     }
}

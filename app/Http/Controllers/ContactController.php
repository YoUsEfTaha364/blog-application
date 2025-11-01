<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;

class ContactController extends Controller
{
     public function store(Request $request){
        $data= $request->validate(
            ["email"=>"email|required|unique:contacts,email",
             "name"=>"string|required",
             "subject"=>"string",
             "message"=>"string",]
         );

         Contact::create($data);


         return back()->with("status","send successfuly");
     }
  
}

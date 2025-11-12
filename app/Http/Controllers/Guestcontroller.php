<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use Illuminate\Http\Request;

class Guestcontroller extends Controller
{
    public function viewblogs(){
      $lifestyleblog=Blog::where('genre','personal_lifestyle')->get();

      $viewblogs = Blog::all();

      return view('welcome' ,compact('viewblogs','lifestyleblog'));

    }

        public function about(){

        return view('about');
    }
}

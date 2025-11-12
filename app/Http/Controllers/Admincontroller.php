<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use Illuminate\Http\Request;

class Admincontroller extends Controller
{
    public function adminlogin(){

        return view('auth.login');

    }

    public function dashboard(){
        return view('admin.dashboard');
    }



        public function Blog(){

                            $display_blog = Blog::all();

                            // dd($display_blog);
        return view('admin.manage_blogs' , compact('display_blog'));
        
    }


            public function write_blogs(){
        return view('admin.write_blogs');
    }


    public function store_blogs( Request $req){

        $req->validate([
            "myeditor"=> "required",
            "Thumbnail"=>'required',
            "blog_title"=>'required',
            "Author"=>'required'
        ]);

    //  $imagePath = null;

    //     if ($req->hasFile('Thumbnail')) {
    //         $imageName = $req->file('Thumbnail')->hashName();
    //         $req->file('Thumbnail')->storeAs('Featured_image', $imageName, 'public');
    //         $imagePath = $imageName;
    //     }

     $imagePath = null;
        if ($req->hasFile('Thumbnail')) {
            $imagePath = $req->file('Thumbnail')->store('uploads', 'public'); 
        }

Blog::create([
    "blogs_data"=>$req->myeditor,
    "Thumbnail"=>$imagePath,
    "blog_title"=>$req->blog_title,
    "Author"=>$req->Author,
    "genre"=>$req->genre
]);
    return redirect()->back()->with("success", "Blog saved successfully!");

    }



    public function show_blog($id){

       $blog= Blog:: find($id);

        return view('admin.readblog', compact('blog'));
    }



}

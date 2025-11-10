<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\blogs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use PhpParser\Builder\Function_;

class blogscontroller extends Controller
{
    public function index(){
        $blogs = blogs::all();
        return view('admin.blogs',compact('blogs'));
    }

    public function sumit(Request $request){
        $valid = $request->validate([
            'title'=>'required',
            'name'=>'required',
            'short_description'=>'required',
            'description'=>'required',
            'image'=>'nullable',
        ]);

        if($request->hasFile('image')){
            $path = $request->file('image')->store('blogs','public');
        }
        $valid['image']=$path;

        blogs::create($valid);
        return Redirect()->back();
    }

    public function update(string $id , Request $request){
         $valid = $request->validate([
            'title'=>'required',
            'name'=>'required',
            'short_description'=>'required',
            'description'=>'required',
            'image'=>'nullable',
        ]);
        $blogs = blogs::findOrFail($id);

        if($request->hasFile('image')){
            if($blogs->image&& Storage::disk('public')->exists($blogs->image)){
                Storage::disk('public')->delete($blogs->image);
            }

            $path = $request->file('image')->store('blogs','public');
        }
        $valid['image']=$path;

        $blogs->update($valid);
        return Redirect()->back();
    }

    public function edit(string $id){
        $blogs = blogs::findOrFail($id);
        return view('admin.blogs.blogsedit',compact('blogs'));
    }

    public function view(){
        return view('admin.blogs.blogscreate');
    }

    public function del(string $id){
        $blogs = blogs::findOrFail($id);
        $blogs->delete();
        return Redirect()->back();
    }
}

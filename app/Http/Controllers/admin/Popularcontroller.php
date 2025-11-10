<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\popular;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Popularcontroller extends Controller
{
    public function index(){
        $popular = popular::all();
        return view('admin.popular',compact('popular'));
    }

    public function sumit(Request $request){
        $valid = $request->validate([
            'title'=>'required',
            'name'=>'required',
            'short_description'=>'required',
            'description'=>'required',
            'image'=>'nullable',
            'price'=>'required',
        ]);

        if($request->hasFile('image')){
            $path = $request->file('image')->store('popular','public');
        }
        $valid['image']=$path;

        popular::create($valid);
        return Redirect()->back();
    }

    public function update(string $id , Request $request){
         $valid = $request->validate([
            'title'=>'required',
            'name'=>'required',
            'short_description'=>'required',
            'description'=>'required',
            'image'=>'nullable',
                        'price'=>'required',

        ]);
        $popular = popular::findOrFail($id);

        if($request->hasFile('image')){
            if($popular->image&& Storage::disk('public')->exists($popular->image)){
                Storage::disk('public')->delete($popular->image);
            }

            $path = $request->file('image')->store('blogs','public');
        }
        $valid['image']=$path;

        $popular->update($valid);
        return Redirect()->back();
    }

    public function edit(string $id){
        $popular = popular::findOrFail($id);
        return view('admin.popular.popularedit',compact('popular'));
    }

    public function view(){
        return view('admin.popular.popularcreate');
    }

    public function del(string $id){
        $popular = popular::findOrFail($id);
        $popular->delete();
        return Redirect()->back();
    }
}

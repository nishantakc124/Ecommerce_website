<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Latest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Latestcontroller extends Controller
{
    public function index(){
        $latest = Latest::all();
        return view('admin.latest',compact('latest'));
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
            $path = $request->file('image')->store('latest','public');
        }
        $valid['image']=$path;

        Latest::create($valid);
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
        $latest = Latest::findOrFail($id);

        if($request->hasFile('image')){
            if($latest->image&& Storage::disk('public')->exists($latest->image)){
                Storage::disk('public')->delete($latest->image);
            }

            $path = $request->file('image')->store('latest','public');
        }
        $valid['image']=$path;

        $latest->update($valid);
        return Redirect()->back();
    }

    public function edit(string $id){
        $latest = Latest::findOrFail($id);
        return view('admin.latest.latestedit',compact('latest'));
    }

    public function view(){
        return view('admin.latest.latestcreate');
    }

    public function del(string $id){
        $latest = Latest::findOrFail($id);
        $latest->delete();
        return Redirect()->back();
    }
}

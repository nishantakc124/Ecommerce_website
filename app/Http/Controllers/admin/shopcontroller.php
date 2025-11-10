<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class shopcontroller extends Controller
{
    public function index(){
        $shop = shop::all();
        return view('admin.shop',compact('shop'));
    }

    public function sumit(Request $request)
    {
        $valid = $request->validate([
            'title' => 'required',
            'name' => 'required',
            'short_description' => 'required',
            'description' => 'required',
            'image' => 'nullable',
            'price' => 'required',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('shop', 'public');
        }
        $valid['image'] = $path;

        shop::create($valid);
        return Redirect()->back();
    }

    public function update(string $id, Request $request)
    {
        $valid = $request->validate([
            'title' => 'required',
            'name' => 'required',
            'short_description' => 'required',
            'description' => 'required',
            'image' => 'nullable',
            'price' => 'required',

        ]);
        $shop = shop::findOrFail($id);

        if ($request->hasFile('image')) {
            if ($shop->image && Storage::disk('public')->exists($shop->image)) {
                Storage::disk('public')->delete($shop->image);
            }

            $path = $request->file('image')->store('blogs', 'public');
        }
        $valid['image'] = $path;

        $shop->update($valid);
        return Redirect()->back();
    }

    public function edit(string $id)
    {
        $shop = shop::findOrFail($id);
        return view('admin.shop.shopedit', compact('shop'));
    }

    public function view()
    {
        return view('admin.shop.shopcreate');
    }

    public function del(string $id)
    {
        $shop = shop::findOrFail($id);
        $shop->delete();
        return Redirect()->back();
    }
}

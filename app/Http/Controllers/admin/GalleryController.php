<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\GalleryFormRequest;
use App\Models\Gallery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
class GalleryController extends Controller
{
    public function index(){
        $gallery=Gallery::all();
        return view('admin.gallery.index',compact('gallery'));
    }
    public function add(){
        return view('admin.gallery.add');
    }
    public function save(GalleryFormRequest $request){
        $data=$request->validated();
        
       
        $gallery= new Gallery;
        $gallery->name=$data['name'];
        $gallery->details=$data['details'];
         
        if($request->hasfile('image')){
            $file= $request->file('image');
            $filename=time().'.'.$file->getClientOriginalExtension();
            $file->move('uploads/gallery/',$filename);
            $gallery->image=$filename;
        }
        
        

        $gallery->save();
        return redirect('admin/allgallery')->with('message','added successfully');

    }
    public function delete($id){
        $gallery=Gallery::find($id);
        $gallery->delete();
        return redirect('admin/allgallery')->with('message','deleted successfuly');

    }
}

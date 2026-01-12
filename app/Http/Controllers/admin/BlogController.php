<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\BlogFormRequest;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
class BlogController extends Controller
{
    public function index(){
        $blog=Blog::all();
        return view('admin.blog.index',compact('blog'));
    }
    public function edit($blog_id){
        $blog=Blog::find($blog_id);
        return view('admin.blog.edit',compact('blog'));
    }
    public function add(){
        return view('admin.blog.add');
    }
    public function save(BlogFormRequest $request){
        $data=$request->validated();
        $slug = Str::slug($data['name']);
        $count = Blog::where('slug', $slug)->count(); 
         if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }
        $blog= new Blog;
        $blog->name=$data['name'];
        $blog->tag=$data['tag'];
        $blog->slug = $slug;
        if($request->hasfile('image')){
            $file= $request->file('image');
            $filename=time().'.'.$file->getClientOriginalExtension();
            $file->move('uploads/blog/',$filename);
            $blog->image=$filename;
        }
        $blog->ref_link=$data['ref_link'];
        $blog->description=$data['description'];
        $blog->meta_title=$data['meta_title'];
        $blog->meta_keyword=$data['meta_keyword'];
        $blog->created_by=Auth::user()->id;

        $blog->save();
        return redirect('admin/allblog')->with('message','added successfully');

    }
    public function update(BlogFormRequest $request, $id){
        $data=$request->validated();
        $blog=Blog::find($id);
        $blog->name=$data['name'];
        $blog->tag=$data['tag'];
        $blog->slug = \Str::slug($data['name']);
        if($request->hasfile('image')){

            $destination='uploads/blog/'.$blog->image;
            if(File::exists($destination)){
                File::delete($destination);
            }
            $file= $request->file('image');
            $filename=time().'.'.$file->getClientOriginalExtension();
            $file->move('uploads/blog/',$filename);
            $blog->image=$filename;
        }
        $blog->ref_link=$data['ref_link'];
        $blog->description=$data['description'];
        $blog->meta_title=$data['meta_title'];
        $blog->meta_keyword=$data['meta_keyword'];
 
        $blog->update();
        return redirect('admin/allblog')->with('message','updated successfully');
    }
    public function delete($id){
        $blog=Blog::find($id);
        $blog->delete();
        return redirect('admin/allblog')->with('message','deleted successfuly');

    }
}

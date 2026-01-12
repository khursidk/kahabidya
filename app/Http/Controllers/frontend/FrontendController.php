<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
  use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Comment;
use App\Models\Subscriber;
use App\Models\Enquiry;
 
use App\Models\Gallery;
use App\Models\Video;
 use Illuminate\Support\Facades\Mail;

class FrontendController extends Controller
{
    public function index(){
        $videoslide = Video::latest()->take(3)->get();
        $videos = Video::latest()->take(10)->get();

         return view('frontend.index' , compact('videoslide','videos'));
    }
    public function aboutus(){
        return view('frontend.about');
    }
    public function contactus(){
        return view('frontend.contactus');
    }
     
   
    public function faq(){
        return view('frontend.faq');
    }
    
    public function support(){
        return view('frontend.support');
    }
     
    public function terms(){
        return view('frontend.terms');
    }
    
    
     
     
    public function gallery(){
       $gallery=Gallery::paginate(10);
        return view('frontend.gallery',compact('gallery'));
    }
  
    
     
    
    public function allBlog(){
        $blog=Blog::paginate(5);
        $search=request()->query('search');
        if(  $search){
            $blog = Blog::where('name', 'LIKE', '%' . $search . '%')->paginate(4);
          }
          $newblog = Blog::orderBy('created_at', 'desc')->take(5) ->get();

        return view('frontend.blog',compact('blog','newblog' ));
    }
    
 
    
     
    public function blogdetails($slug){
        $blog = Blog::where('slug', $slug)->with('comment')->first();
        if (!$blog) {
            abort(404); // or redirect to a 404 page or handle it as you see fit
        }
        $search=request()->query('search');
        if(  $search){
            $blog = Blog::where('name', 'LIKE', '%' . $search . '%')->paginate(4);
          }
          $newblog = Blog::orderBy('created_at', 'desc')->take(5) ->get();
          $prevBlog = Blog::where('created_at', '<', $blog->created_at)
          ->orderBy('created_at', 'desc')
          ->first();

        // Find the next post
        $nextBlog = Blog::where('created_at', '>', $blog->created_at)
            ->orderBy('created_at', 'asc')
            ->first();

         
        return view('frontend.blog_details',compact('blog','newblog','prevBlog','nextBlog' ));
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'comment' => 'required|string',
            'name' => 'required|string',
            'email' => 'required|email',
             'blog_id' => 'required', // Add validation for post_id

        ]);

        Comment::create($validatedData);

        return redirect()->back()->with('success', 'Comment posted successfully!');
    }
    public function subscribe(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:subscribers,email',
    ]);

    Subscriber::create([
        'email' => $request->email,
    ]);

    return redirect()->back()->with('success', 'Email subscribed successfully.');
}
public function save(Request $request){
    $validatedData = $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'phone' => 'nullable|string',
        'message' => 'required|string',
    ]);
    
    
    
    // Create a new Enquiry record using the validated data
    Enquiry::create($validatedData);

    return redirect()->back()->with('success', 'Enquiry submitted successfully!');

}
 
public function test(){
    return view('frontend.appmail');
}
public function pricing(){
    return view('frontend.pricing');
}

}

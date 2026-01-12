<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
 
use Illuminate\Http\Request;
use App\Models\Subscriber;
use App\Models\Enquiry;
 use App\Models\Gallery; 
 class AdminController extends Controller
{
    public function index(){
         $totalimage = Gallery::count(); // Count the total number of orders
       
        $enquiries = Enquiry::orderBy('created_at', 'desc')->take(5)->get();     
           return view('admin.dashboard', [
             'totalimage'=>$totalimage,
           
            'enquiries'=>$enquiries,
            
        ]);
    }
    public function subscribers(){
        $subscribers=Subscriber::all();
        return view('admin.subscribers',compact('subscribers'));
    }
    public function enq(){
        $enquiry=Enquiry::all();
        return view('admin.enquiry',compact('enquiry'));
    }
     
    // In your controller method
 

    public function delete_enq($id){
        $enquiry=Enquiry::find($id);
        $enquiry->delete();
        return redirect('admin/enquiries')->with('message','deleted successfully');
 
    }
 
 
  
    public function delete_sub($id){
        $subscriber=Subscriber::find($id);
        $subscriber->delete();
        return redirect('admin/subscribers')->with('message','deleted successfully');
 
    }
}

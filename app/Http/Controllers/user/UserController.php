<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order; 

class UserController extends Controller
{
    public function index(){
        // Get the currently authenticated user
        $user = auth()->user();
    
         
    
        // Calculate average, handle division by zero
     
        // Get the latest 10 orders of the current user
     
        return view('user.dashboard', 
        );
    }
    
}

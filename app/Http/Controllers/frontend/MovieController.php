<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;
class MovieController extends Controller
{
    
    public function movies()
        {
            // Fetch all movies
            $movies = Video::all();
            return view('frontend.movies', compact('movies'));
        }
    
        public function show($name)
        {
            // Fetch a single movie by title for the detail view
            $movie = Video::where('title', $name)->first();
            
            // Check if the movie exists
            if (!$movie) {
                return redirect()->route('movies.index')->with('error', 'Movie not found');
            }
        
            return view('frontend.movie_details', compact('movie'));
        }
   
    
    public function register(){
        return view('frontend.register');
    }
    public function login(){
        return view('frontend.login');
    }
    public function category(){
        return view('frontend.category');
    }
}

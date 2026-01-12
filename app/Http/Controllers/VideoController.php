<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function create()
    {
        return view('admin.videos.create');
    }
    public function all()
    {  $videos=Video::all();
        return view('admin.videos.index',compact('videos'));
    }

    public function store(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'required|integer',
            'genre' => 'required|string', // Comma-separated string
            'description' => 'required|string',
            'thumbnail' => 'required|image|mimes:jpg,png,jpeg|max:10240', // Max size 10MB
            'video' => 'required|max:5000000', // Max size 50MB
        ]);

        // Process the genre input into an array
        $genresArray = array_map('trim', explode(',', $request->genre));

        // Store the thumbnail and video files in the public storage
        $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        $videoPath = $request->file('video')->store('videos', 'public');

        // Create a new Video entry in the database
        Video::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'views' => 0,
            'genre' => $genresArray,  // Store genres as an array
            'description' => $request->description,
            'thumbnail' => $thumbnailPath,
            'video' => $videoPath,
        ]);

        // Redirect back with success message
        return redirect()->back()->with('success', 'Video uploaded successfully');
    }
    public function edit($id)
{
    // Fetch the video record by ID
    $video = Video::findOrFail($id);
    return view('admin.videos.edit', compact('video'));
}

public function update(Request $request, $id)
{
    // Validate the request data
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'duration' => 'required|integer',
        'genre' => 'required|string', // Comma-separated string
        'description' => 'required|string',
        'thumbnail' => 'nullable|image|mimes:jpg,png,jpeg|max:10240', // Optional, Max size 10MB
        'video' => 'nullable|max:5000000', // Optional, Max size 50MB
    ]);

    // Fetch the video record by ID
    $video = Video::findOrFail($id);

    // Process the genre input into an array
    $genresArray = array_map('trim', explode(',', $request->genre));

    // Check if new thumbnail or video files are uploaded, store them if provided
    if ($request->hasFile('thumbnail')) {
        // Delete the old thumbnail
        Storage::disk('public')->delete($video->thumbnail);
        // Store the new thumbnail
        $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        $video->thumbnail = $thumbnailPath;
    }

    if ($request->hasFile('video')) {
        // Delete the old video file
        Storage::disk('public')->delete($video->video);
        // Store the new video file
        $videoPath = $request->file('video')->store('videos', 'public');
        $video->video = $videoPath;
    }

    // Update video attributes
    $video->title = $request->title;
    $video->duration = $request->duration;
    $video->genre = $genresArray; // Store genres as an array
    $video->description = $request->description;

    // Save the updated video record
    $video->save();

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Video updated successfully');
}
public function destroy($id)
{
    $video = Video::findOrFail($id);

    // Delete the video file if it exists
    if ($video->video && Storage::disk('public')->exists($video->video)) {
        Storage::disk('public')->delete($video->video);
    }

    // Delete the thumbnail file if it exists
    if ($video->thumbnail && Storage::disk('public')->exists($video->thumbnail)) {
        Storage::disk('public')->delete($video->thumbnail);
    }

    // Delete the video record from the database
    $video->delete();

    // Redirect back with success message
    return redirect()->route('videos.all')->with('success', 'Video deleted successfully');
}
public function incrementViewCount($id)
{
    $video = Video::findOrFail($id);
    $video->increment('views');
    return response()->json(['status' => 'success', 'views' => $video->views]);
}


}
 
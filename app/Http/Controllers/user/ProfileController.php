<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profileformrequest;
use App\Models\Profileuser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function userprofile(){
        $profile=ProfileUser::first();
        return view('user.profile.add',compact('profile'));
    }
    public function profiledetails(){
        $profile=ProfileUser::first();
        return view('user.profile.index',compact('profile'));
    }
    public function editprofile(){
        $profile=ProfileUser::first();
        return view('user.profile.edit',compact('profile'));
    }
    public function save(Profileformrequest $request){
        $data=$request->validated();
        $existingProfile = Profileuser::where('email', $data['email'])->first();

        if ($existingProfile) {
            // Profile with the email already exists, you may want to handle this case
            return redirect('user/profiledetails')->with('message', 'Profile with this email already exists. Edit that one.');
        }
    
        $profile=new Profileuser;
        $profile->user_id=$data['user_id'];
        $profile->name=$data['name'];
        $profile->email=$data['email'];
        $profile->phone=$data['phone'];
        $profile->address=$data['address'];
        $profile->youtube_link=$data['youtube_link'];
        $profile->instagram_link=$data['instagram_link'];
        $profile->twitter_link=$data['twitter_link'];
        $profile->linkedin_link=$data['linkedin_link'];
        $profile->facebook_link=$data['facebook_link'];
        $profile->telegram_link=$data['telegram_link'];
        $profile->tiktok_link=$data['tiktok_link'];
        $profile->quora_link=$data['quora_link'];
        $profile->whatsup_link=$data['whatsup_link'];
        $profile->threads_link=$data['threads_link'];
        $profile->other_Platform=$data['other_Platform'];
        $profile->other_link=$data['other_link'];
        $profile->save();
        return redirect('user/profiledetails')->with('message','added succesfully');


    }

    public function update(Profileformrequest $request)
    {
        $data = $request->validated();
        $user = Auth::user();
    
        // Retrieve the profile associated with the user
        $profile = Profileuser::where('user_id', $user->id)->first();
    
        if (!$profile) {
            // Handle the case where the profile does not exist
            return redirect('user/profiledetails')->with('message', 'Profile does not exist. Create a new profile.');
        }
    
        // Update the profile details
        $profile->phone = $data['phone'];
        $profile->address = $data['address'];
        $profile->youtube_link = $data['youtube_link'];
        $profile->instagram_link = $data['instagram_link'];
        $profile->twitter_link = $data['twitter_link'];
        $profile->linkedin_link = $data['linkedin_link'];
        $profile->facebook_link = $data['facebook_link'];
        $profile->telegram_link = $data['telegram_link'];
        $profile->tiktok_link = $data['tiktok_link'];
        $profile->quora_link = $data['quora_link'];
        $profile->whatsup_link = $data['whatsup_link'];
        $profile->threads_link = $data['threads_link'];
        $profile->other_Platform = $data['other_Platform'];
        $profile->other_link = $data['other_link'];
    
        // Save the updated profile
        $profile->save();
    
        return redirect('user/profiledetails')->with('message', 'Profile updated successfully');
    }
    
}

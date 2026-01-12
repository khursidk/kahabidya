<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
class UserController extends Controller
{
     public function alluser(){
        $user=User::all();
        return view('admin.user.index',compact('user'));
     }
     public function adduser(){
         return view('admin.user.add' );
     }
     public function edit($id){
      $user=User::find($id);
         return view('admin.user.edit',compact('user') );
     }
     public function save(Request $request){
      $request->validate([
         'name' => 'required|string',
         'email' => 'required|email|unique:users,email',
         'password' => 'required|min:8',
         'role_as' => 'required|string',
     ]);
      $user= new User;
      $user->name=$request['name'];
      $user->email=$request['email'];
      $user->password=$request['password'];
      $user->role_as=$request['role_as'];
       
      $user->save();
      return redirect('admin/all-user')->with('message','added successfully');

  }
  public function update(Request $request, $id)
  {
      $request->validate([
          'name' => 'required|string',
          'email' => 'required|email|unique:users,email,' . $id,
          'password' => 'nullable|min:8', // Allow updating password, make it nullable
          'role_as' => 'required|in:0,1', // Make sure role_as is either 0 or 1
      ]);
  
      $user = User::findOrFail($id);
      $user->name = $request->input('name');
      $user->email = $request->input('email');
  
      // Check if a new password is provided and update it
      if ($request->filled('password')) {
          $user->password = bcrypt($request->input('password'));
      }
  
      $user->role_as = $request->input('role_as');
      $user->update();
  
      return redirect('admin/all-user')->with('message', 'User updated successfully');
  }
  public function delete($id){
   $user=User::find($id);
   $user->delete();
   return redirect('admin/all-user')->with('message','deleted successfuly');

}
  
}

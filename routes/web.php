<?php

use App\Http\Controllers\ViewerAuthController;
 use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideoController;
  use App\Http\Controllers\frontend\FrontendController;
  use App\Http\Controllers\frontend\MovieController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

 

Auth::routes();

 Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
 Route::post('/home', [App\Http\Controllers\HomeController::class, 'profilenameupdate'])->name('profilenameupdate');
 Route::post('/change-password', [App\Http\Controllers\HomeController::class, 'updatePassword'])->name('update-password');

Route::prefix('user')->middleware(['auth','isUser'])->group(function(){
Route::get('/dashboard',[App\Http\Controllers\user\UserController::class,'index'])->name('user.dashboard');
Route::get('/change-password', [App\Http\Controllers\HomeController::class, 'changePasswordUser'])->name('change-password');
 Route::get('/profileupdatepage', [App\Http\Controllers\HomeController::class, 'updatepageuser'])->name('updatepage');
Route::post('/profilesave', [App\Http\Controllers\HomeController::class, 'profileupdate'])->name('profileupdate');
Route::get('/userprofile', [App\Http\Controllers\user\ProfileController::class, 'userprofile'])->name('userprofile');
Route::get('/profiledetails', [App\Http\Controllers\user\ProfileController::class, 'profiledetails'])->name('profiledetails');
Route::get('/editprofile', [App\Http\Controllers\user\ProfileController::class, 'editprofile'])->name('user.editprofile');
Route::post('/profiledetailssave', [App\Http\Controllers\user\ProfileController::class, 'save'])->name('profiledetailssave');
Route::post('/userprofileupdate', [App\Http\Controllers\user\ProfileController::class, 'update'])->name('userprofileupdate');

 

});
Route::prefix('admin')->middleware(['auth','isAdmin'])->group(function(){
 Route::get('/dashboard',[App\Http\Controllers\admin\AdminController::class,'index'])->name('admin.dashboard');
Route::get('/allblog',[App\Http\Controllers\admin\BlogController::class,'index'])->name('admin.allblog');
Route::get('/blog/{blog_id}',[App\Http\Controllers\admin\BlogController::class,'edit']);
Route::get('/add-blog',[App\Http\Controllers\admin\BlogController::class,'add']);
Route::post('/save-post',[App\Http\Controllers\admin\BlogController::class,'save']);
Route::post('/update_blog/{id}',[App\Http\Controllers\admin\BlogController::class,'update'])->name('update_post');
Route::get('/delete_blog/{id}',[App\Http\Controllers\admin\BlogController::class,'delete']);
Route::get('/admin_updatepassword', [App\Http\Controllers\HomeController::class, 'admin_updatepassword'])->name('admin_updatepassword');
 Route::get('/profileupdatepage', [App\Http\Controllers\HomeController::class, 'adminupdatepage'])->name('admin_updatepage');


 


//gallery
Route::get('/allgallery',[App\Http\Controllers\admin\GalleryController::class,'index'])->name('admin.allgallery');
Route::get('/add-gallery',[App\Http\Controllers\admin\GalleryController::class,'add']);
Route::post('/save-gallery',[App\Http\Controllers\admin\GalleryController::class,'save']);
Route::get('/delete_gallery/{id}',[App\Http\Controllers\admin\GalleryController::class,'delete']);
 
 

 
Route::get('/video-create', [VideoController::class, 'create'])->name('videos.create');
Route::get('/allvideos', [VideoController::class, 'all'])->name('videos.all');
Route::post('/videos-store', [VideoController::class, 'store'])->name('videos.store');
Route::get('/video/{id}/edit', [VideoController::class, 'edit'])->name('videos.edit');
Route::put('/video/{id}', [VideoController::class, 'update'])->name('videos.update');
Route::get('/video/{id}', [VideoController::class, 'destroy'])->name('video.destroy');
 // Define the delete route for videos
 
//user
Route::get('/all-user',[App\Http\Controllers\admin\UserController::class,'alluser']);
Route::get('/add-user',[App\Http\Controllers\admin\UserController::class,'adduser']);
Route::get('/edit-user/{id}',[App\Http\Controllers\admin\UserController::class,'edit']);
Route::get('/delete_user/{id}',[App\Http\Controllers\admin\UserController::class,'delete']);
Route::post('/update-user/{id}',[App\Http\Controllers\admin\UserController::class,'update']);
Route::post('/save-user',[App\Http\Controllers\admin\UserController::class,'save']);


//subscribers
Route::get('/subscribers',[App\Http\Controllers\admin\AdminController::class,'subscribers']);
Route::get('/delete_sub/{id}',[App\Http\Controllers\admin\AdminController::class,'delete_sub']);
 
//enquiry
Route::get('/enquiries',[App\Http\Controllers\admin\AdminController::class,'enq']);
Route::get('/delete_enq/{id}',[App\Http\Controllers\admin\AdminController::class,'delete_enq']);

 
});


//frontend
Route::get('/', [FrontendController::class, 'index'])->name('index');
Route::get('/aboutus', [FrontendController::class, 'aboutus'])->name('aboutus');
Route::get('/contactus', [FrontendController::class, 'contactus'])->name('contactus');
Route::get('/all-blogs', [FrontendController::class, 'allBlog'])->name('allblog');
Route::get('/ourblogs', [FrontendController::class, 'allBlog'])->name('allblog');
 Route::get('/blog-details/{slug}', [FrontendController::class, 'blogdetails'])->name('blogdetails');
Route::post('/submit-comment', [FrontendController::class, 'store'])->name('comment.store');
Route::post('/subscribe', [FrontendController::class, 'subscribe'])->name('subscribe.store');
 Route::get('/pricing', [FrontendController::class, 'pricing'])->name('pricing');
Route::post('/enquiry/save', [FrontendController::class, 'save'])->name('enquiry.save');
 Route::get('/gallery', [FrontendController::class, 'gallery'])->name('gallery');
 Route::get('/movies', [MovieController::class, 'movies'])->name('movies');
 Route::get('/movie-details', [MovieController::class, 'movie_details'])->name('movie_details');
 
 Route::get('/category', [MovieController::class, 'category'])->name('category');
 Route::get('/movies/{slug}', [MovieController::class, 'show'])->name('movie.details');

Route::get('/support', [FrontendController::class, 'support'])->name('support');
 Route::get('/terms', [FrontendController::class, 'terms']);
 Route::get('/faq', [FrontendController::class, 'faq']);
 Route::middleware(['viewer.auth'])->group(function () {
  Route::get('/movies/{slug}', [MovieController::class, 'show'])->name('movie.details');
});
 Route::prefix('viewers')->group(function () {
  Route::get('/register', [ViewerAuthController::class, 'showRegistrationForm'])->name('viewer.register');
  Route::post('/register', [ViewerAuthController::class, 'register']);
  Route::get('/login', [ViewerAuthController::class, 'showLoginForm'])->name('viewer.login');
  Route::post('/login', [ViewerAuthController::class, 'login']);
  
});

Route::post('/viewers/video/{id}/increment-view', [VideoController::class, 'incrementViewCount'])->name('viewer.video.incrementView');

 
Route::prefix('viewers')->middleware(['viewer.auth'])->group(function () {
  Route::post('/logout', [ViewerAuthController::class, 'logout'])->name('viewer.logout');

  Route::get('/video/{id}', [VideoController::class, 'show'])->name('viewer.video.show');
});







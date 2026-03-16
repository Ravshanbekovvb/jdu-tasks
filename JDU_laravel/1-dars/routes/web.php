<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Post;

Route::get('/', function () {
    return view('home');
} )->name('home');

Route::get('/about', function () {
    return view('about');
} )->name('about');

Route::get('/services', function () {
    return view('services');
} )->name('services');

Route::get('/contact', function () {
    return view('contact');
} )->name('contact');

Route::get('/posts', function () {
    $posts = Post::with('comments')->get();
    return view('posts', ['posts'=>$posts]);
} )->name('posts');

// Teacher CRUD - Resource Route
Route::resource('teachers', TeacherController::class);

// Subject CRUD - Resource Route
Route::resource('subjects', SubjectController::class)->middleware('auth');

Route::get('/users', function () {
    $users = Student::all();

    return view('users',[
        'users' => $users,
    ]);
} )->name('users');

Route::get('/users/{id}', function($id) {
    $user = Student::findOrFail($id);
    return view('user', ['user' => $user]);
})->name('users.show');

Route::get('/test',function(){
    $teacher = Teacher::find(1);
    \App\Jobs\showingTeacher::dispatch($teacher);
    return 'done';
});


Route::get('/register',[\App\Http\Controllers\RegisterController::class,'create']);
Route::post('/register',[\App\Http\Controllers\RegisterController::class,'store']);


Route::get('/login',[\App\Http\Controllers\LoginController::class,'create'])->name('login');
Route::post('/login',[\App\Http\Controllers\LoginController::class,'store']);
Route::post('/logout',[\App\Http\Controllers\LoginController::class,'destroy'])->name('logout');
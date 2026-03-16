<?php

namespace App\Http\Controllers;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create(){
        return view('auth.login');
    }
    
    public function store(Request $request){
        // Validation
        $attributes = $request->validate([
            'name'=>['required', 'string', 'max:255'], 
            'lastName'=>['required', 'string', 'max:255'] 
        ]);
        
        // Find teacher by name and lastName
        $teacher = Teacher::where('name', $attributes['name'])
                         ->where('lastName', $attributes['lastName'])
                         ->first();
        
        if (!$teacher) {
            throw ValidationException::withMessages([
                'name' => 'Teacher topilmadi. Name yoki lastName noto\'g\'ri.'
            ]);
        }
        
        // Login the teacher
        Auth::login($teacher);
        
        // Session regenerate
        $request->session()->regenerate();
        
        // Redirect
        return redirect('/teachers');
    }
    
    public function destroy(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}

<?php

namespace App\Http\Controllers;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function create() {
        return view('auth.register');
    }
    
    public function store(Request $request) {
        $request->validate([
            'name'=>['required', 'string', 'max:255'], 
            'lastName'=>['required', 'string', 'max:255'] 
        ]);

        // Check if teacher already exists
        $existingTeacher = Teacher::where('name', $request->input('name'))
                                 ->where('lastName', $request->input('lastName'))
                                 ->first();
        
        if ($existingTeacher) {
            throw ValidationException::withMessages([
                'name' => 'Bu name va lastName bilan teacher allaqachon mavjud.'
            ]);
        }

        $teacher = Teacher::create([
            'name' => $request->input('name'),
            'lastName' => $request->input('lastName'),
        ]);
        
        Auth::login($teacher);
        return redirect('/teachers');
    }
}
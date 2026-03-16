<?php

namespace App\Http\Controllers;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index() {
        $teachers = Teacher::latest()->simplePaginate();

        return view('teachers', [
            'teachers' => $teachers,
        ]);
    }
    public function create() {
        return view('teacher-create');
    }
    public function store(Request $request) {
        $request->validate([
            'name'     => ['required', 'min:3'],
            'lastName' => ['required', 'min:5'],
            'email'    => ['required', 'email', 'unique:teachers']
        ], [
            'name.required'     => 'Nameni kiriting!',
            'name.min'          => '3 tadan kop belgi bolsin!',
            'lastName.required' => 'Last name kiriting!',
            'lastName.min'      => '5 tadan kop belgi bolsin!',
            'email.required'    => 'Email manzilini kiriting!',
            'email.email'       => 'Email manzili noto\'g\'ri formatda!',
            'email.unique'      => 'Bu email manzili allaqachon ishlatilgan!'
        ]);

        $teacher = Teacher::create([
            'name'     => $request->name,
            'lastName' => $request->lastName,
            'email'    => $request->email
        ]);
        
        try {
            \Illuminate\Support\Facades\Mail::to($teacher->email)->queue(new \App\Mail\teacherMail($teacher));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send teacher email: ' . $e->getMessage());
        }
        
        return redirect('/teachers')->with('success', 'Teacher muvaffaqiyatli yaratildi!');
    }
    public function show($id) {
        $teacher = Teacher::findOrFail($id);
        return view('teacher', ['teacher' => $teacher]);
    }
    public function edit($id) {
        $teacher = Teacher::findOrFail($id);
        return view('teacher-edit', ['teacher' => $teacher]);
    }
    public function update(Request $request, $id) {
        $request->validate([
            'name'     => ['required', 'min:3'],
            'lastName' => ['required', 'min:5'],
            'email'    => ['required', 'email', 'unique:teachers,email,' . $id]
        ], [
            'name.required'     => 'Nameni kiriting!',
            'name.min'          => '3 tadan kop belgi bolsin!',
            'lastName.required' => 'Last name kiriting!',
            'lastName.min'      => '5 tadan kop belgi bolsin!',
            'email.required'    => 'Email manzilini kiriting!',
            'email.email'       => 'Email manzili noto\'g\'ri formatda!',
            'email.unique'      => 'Bu email manzili allaqachon ishlatilgan!'
        ]);

        $teacher = Teacher::findOrFail($id);

        $teacher->update([
            'name'     => $request->name,
            'lastName' => $request->lastName,
            'email'    => $request->email
        ]);

        // Send email notification for update
        try {
            \Illuminate\Support\Facades\Mail::to($teacher->email)->send(new \App\Mail\TeacherUpdatedMail($teacher));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send teacher update email: ' . $e->getMessage());
        }

        return redirect('/teachers/' . $teacher->id)->with('success', 'Teacher muvaffaqiyatli yangilandi!');
    }
    public function destroy($id) {
        $teacher = Teacher::findOrFail($id);
        
        // Send email notification before deletion
        try {
            \Illuminate\Support\Facades\Mail::to($teacher->email)->send(new \App\Mail\TeacherDeletedMail($teacher));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to send teacher deletion email: ' . $e->getMessage());
        }
        
        $teacher->delete();
        
        return redirect('/teachers')->with('success', 'Teacher muvaffaqiyatli o\'chirildi!');
    }
}
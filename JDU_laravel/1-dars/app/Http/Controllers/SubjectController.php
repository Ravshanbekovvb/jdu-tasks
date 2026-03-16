<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subjects = Subject::with(['teachers', 'creator'])->get();
        return view('subjects.index', compact('subjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teachers = Teacher::all();
        return view('subjects.create', compact('teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'teachers' => 'array',
            'teachers.*' => 'exists:teachers,id'
        ]);

        // Get the authenticated teacher
        $currentTeacher = Auth::user();

        $subject = Subject::create([
            'name' => $request->name,
            'teacher_id' => $currentTeacher ? $currentTeacher->id : null,
        ]);

        // Attach teachers to the subject (including the creator if exists)
        $teachersToAttach = $request->teachers ?? [];
        if ($currentTeacher && !in_array($currentTeacher->id, $teachersToAttach)) {
            $teachersToAttach[] = $currentTeacher->id; // Ensure creator is always attached
        }
        
        if (!empty($teachersToAttach)) {
            $subject->teachers()->attach($teachersToAttach);
        }

        return redirect()->route('subjects.index')->with('success', 'Subject created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        $subject->load('teachers');
        return view('subjects.show', compact('subject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        // Check authorization using the gate
        if (Gate::denies('edit-subject', $subject)) {
            abort(403, 'You are not authorized to edit this subject.');
        }

        $teachers = Teacher::all();
        return view('subjects.edit', compact('subject', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        // Check authorization using the gate
        if (Gate::denies('edit-subject', $subject)) {
            abort(403, 'You are not authorized to edit this subject.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'teachers' => 'array',
            'teachers.*' => 'exists:teachers,id'
        ]);

        $subject->update([
            'name' => $request->name,
        ]);

        // Sync teachers with the subject
        if ($request->has('teachers')) {
            $subject->teachers()->sync($request->teachers);
        } else {
            $subject->teachers()->detach();
        }

        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        // Check authorization using the gate
        if (Gate::denies('edit-subject', $subject)) {
            abort(403, 'You are not authorized to delete this subject.');
        }

        $subject->teachers()->detach(); // Remove all teacher relationships
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully!');
    }
}
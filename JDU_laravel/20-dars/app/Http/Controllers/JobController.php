<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Tag;
use App\Models\Employer;
use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');
        
        $jobs = Job::with('employer', 'tags')
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', '%' . $search . '%');
            })
            ->latest()
            ->get();
        
        return view('jobs.index', compact('jobs', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $employers = Employer::all();
        return view('jobs.create', compact('employers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreJobRequest $request)
    {
        $validated = $request->validated();
        
        // Create the job
        $job = Job::create($validated);
        
        // Handle tags if provided
        if ($request->filled('tags')) {
            $tags = explode(',', $request->tags);
            foreach ($tags as $tagName) {
                $job->tag(trim($tagName));
            }
        }
        
        return redirect()->route('jobs.index')->with('success', 'Job created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Job $job)
    {
        $job->load('employer', 'tags');
        return view('jobs.show', compact('job'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Job $job)
    {
        $employers = Employer::all();
        $job->load('tags');
        return view('jobs.edit', compact('job', 'employers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateJobRequest $request, Job $job)
    {
        $validated = $request->validated();
        
        // Update the job
        $job->update($validated);
        
        // Handle tags if provided
        if ($request->filled('tags')) {
            // First, detach all existing tags
            $job->tags()->detach();
            
            // Then attach new tags
            $tags = explode(',', $request->tags);
            foreach ($tags as $tagName) {
                $job->tag(trim($tagName));
            }
        } else {
            // If no tags provided, remove all tags
            $job->tags()->detach();
        }
        
        return redirect()->route('jobs.index')->with('success', 'Job updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $job)
    {
        // Detach all tags before deleting
        $job->tags()->detach();
        
        // Delete the job
        $job->delete();
        
        return redirect()->route('jobs.index')->with('success', 'Job deleted successfully!');
    }
}

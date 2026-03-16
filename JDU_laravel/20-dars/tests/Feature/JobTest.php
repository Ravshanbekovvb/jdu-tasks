<?php

namespace Tests\Feature;

use App\Models\Employer;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_belongs_to_employer(): void
    {
        // Create a user first (required for employer)
        $user = User::factory()->create();
        
        // Create an employer
        $employer = Employer::factory()->create([
            'user_id' => $user->id
        ]);

        // Create a job for this employer
        $job = Job::factory()->create([
            'employer_id' => $employer->id
        ]);

        // Test the relationship
        $this->assertTrue($job->employer->is($employer));
        $this->assertEquals($employer->name, $job->employer->name);
    }

    public function test_employer_has_many_jobs(): void
    {
        // Create a user first
        $user = User::factory()->create();
        
        // Create an employer
        $employer = Employer::factory()->create([
            'user_id' => $user->id
        ]);

        // Create multiple jobs for this employer
        $jobs = Job::factory()->count(3)->create([
            'employer_id' => $employer->id
        ]);

        // Test the relationship
        $this->assertCount(3, $employer->jobs);
        $this->assertTrue($employer->jobs->contains($jobs[0]));
    }
}
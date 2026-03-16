<?php

namespace Tests\Unit;

use App\Models\Job;
use PHPUnit\Framework\TestCase;

class JobTest extends TestCase
{
    public function test_job_has_correct_fillable_attributes()
    {
        $job = new Job();
        
        $expectedFillable = [
            'title',
            'salary',
            'location',
            'schedule',
            'url',
            'featured',
            'employer_id'
        ];
        
        $this->assertEquals($expectedFillable, $job->getFillable());
    }

    public function test_job_title_can_be_set_and_retrieved()
    {
        $job = new Job();
        $title = 'Senior PHP Developer';
        
        $job->title = $title;
        
        $this->assertEquals($title, $job->title);
    }

    public function test_job_salary_can_be_set_and_retrieved()
    {
        $job = new Job();
        $salary = '$100,000';
        
        $job->salary = $salary;
        
        $this->assertEquals($salary, $job->salary);
    }

    public function test_job_featured_is_boolean()
    {
        $job = new Job();
        
        $job->featured = true;
        $this->assertTrue($job->featured);
        
        $job->featured = false;
        $this->assertFalse($job->featured);
    }

    public function test_job_location_can_be_set()
    {
        $job = new Job();
        $location = 'Remote';
        
        $job->location = $location;
        
        $this->assertEquals($location, $job->location);
    }

    public function test_job_schedule_can_be_set()
    {
        $job = new Job();
        $schedule = 'Full Time';
        
        $job->schedule = $schedule;
        
        $this->assertEquals($schedule, $job->schedule);
    }

    public function test_job_url_can_be_set()
    {
        $job = new Job();
        $url = 'https://example.com/jobs/1';
        
        $job->url = $url;
        
        $this->assertEquals($url, $job->url);
    }

    public function test_job_employer_id_can_be_set()
    {
        $job = new Job();
        $employerId = 123;
        
        $job->employer_id = $employerId;
        
        $this->assertEquals($employerId, $job->employer_id);
    }
}

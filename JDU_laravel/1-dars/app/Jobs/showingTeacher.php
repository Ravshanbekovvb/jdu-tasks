<?php

namespace App\Jobs;
use App\Models\Teacher;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class showingTeacher implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Teacher $teacher)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        logger('showing teacher!' . $this->teacher->name);
    }
}

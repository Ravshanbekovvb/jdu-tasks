<?php

namespace App\Providers;

use App\Models\Subject;
use App\Models\Teacher;
use App\Policies\SubjectPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Subject::class => SubjectPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define the edit-subject gate
        Gate::define('edit-subject', function ($teacher, Subject $subject) {
            // Teacher can edit subject if they created it OR if they are assigned to it
            return $subject->teacher_id === $teacher->id || 
                   $subject->teachers()->where('teacher_id', $teacher->id)->exists();
        });
    }
}
<?php

namespace App\Policies;

use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Auth\Access\Response;

class SubjectPolicy
{
    /**
     * Determine whether the teacher can view any models.
     */
    public function viewAny(Teacher $teacher): bool
    {
        return true;
    }

    /**
     * Determine whether the teacher can view the model.
     */
    public function view(Teacher $teacher, Subject $subject): bool
    {
        return true;
    }

    /**
     * Determine whether the teacher can create models.
     */
    public function create(Teacher $teacher): bool
    {
        return true;
    }

    /**
     * Determine whether the teacher can update the model.
     * Teachers can edit subjects they created or are assigned to.
     */
    public function update(Teacher $teacher, Subject $subject): bool
    {
        return $subject->teacher_id === $teacher->id || 
               $subject->teachers()->where('teacher_id', $teacher->id)->exists();
    }

    /**
     * Determine whether the teacher can delete the model.
     * Teachers can delete subjects they created or are assigned to.
     */
    public function delete(Teacher $teacher, Subject $subject): bool
    {
        return $subject->teacher_id === $teacher->id || 
               $subject->teachers()->where('teacher_id', $teacher->id)->exists();
    }

    /**
     * Determine whether the teacher can restore the model.
     */
    public function restore(Teacher $teacher, Subject $subject): bool
    {
        return false;
    }

    /**
     * Determine whether the teacher can permanently delete the model.
     */
    public function forceDelete(Teacher $teacher, Subject $subject): bool
    {
        return false;
    }

    /**
     * Custom method for edit-subject gate authorization.
     * Teachers can only edit subjects they created or are assigned to.
     */
    public function editSubject(Teacher $teacher, Subject $subject): bool
    {
        return $subject->teacher_id === $teacher->id || 
               $subject->teachers()->where('teacher_id', $teacher->id)->exists();
    }
}

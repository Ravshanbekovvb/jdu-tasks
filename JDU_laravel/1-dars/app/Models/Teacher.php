<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Teacher extends Authenticatable
{
    use HasFactory;
    
    protected $table = 'teachers';
    
    protected $fillable = [
        'name','lastName','email'
    ];

    public function subjects(){
        return $this->belongsToMany(Subject::class, 'teacher_subject');
    }

    /**
     * Get the name of the unique identifier for the user.
     */
    public function getAuthIdentifierName()
    {
        return 'name'; // Use 'name' instead of 'email' for authentication
    }

    /**
     * Get the password for the user (we'll use lastName as password for this simple case)
     */
    public function getAuthPassword()
    {
        return $this->lastName;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;
    
    protected $table = 'subjects';
    
    protected $fillable = [
        'name',
        'teacher_id',
    ];
    public function teachers(){
        return $this->belongsToMany(Teacher::class, 'teacher_subject');
    }
    
    public function creator(){
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}

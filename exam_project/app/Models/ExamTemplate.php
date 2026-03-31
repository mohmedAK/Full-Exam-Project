<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'subject_id', 'created_by', 
        'total_marks', 'duration_minutes', 'instructions'
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sections()
    {
        return $this->hasMany(ExamTemplateSection::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }
}

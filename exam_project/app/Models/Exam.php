<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_template_id', 'subject_id', 'generated_by', 
        'title', 'academic_year', 'semester',
        'total_marks', 'duration_minutes', 'instructions'
    ];

    public function template()
    {
        return $this->belongsTo(ExamTemplate::class, 'exam_template_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'exam_questions')
                    ->withPivot('section_order', 'question_order', 'marks')
                    ->withTimestamps();
    }
}

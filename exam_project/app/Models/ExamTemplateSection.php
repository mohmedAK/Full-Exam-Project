<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamTemplateSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_template_id', 'title', 'question_type', 
        'question_count', 'marks_per_question', 
        'difficulty_distribution', 'chapter_ids', 'order'
    ];

    protected $casts = [
        'difficulty_distribution' => 'array',
        'chapter_ids' => 'array',
    ];

    public function template()
    {
        return $this->belongsTo(ExamTemplate::class, 'exam_template_id');
    }
}

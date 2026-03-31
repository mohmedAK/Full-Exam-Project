<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamTemplate;
use App\Models\Question;
use Exception;
use Illuminate\Support\Facades\DB;

class ExamGeneratorService
{
    /**
     * @throws Exception
     */
    public function generate(ExamTemplate $template, array $data, $user_id): Exam
    {
        DB::beginTransaction();
        try {
            $exam = Exam::create([
                'exam_template_id' => $template->id,
                'subject_id' => $template->subject_id,
                'title' => $data['title'] ?? ($template->name . ' - ' . now()->format('Y-m-d')),
                'academic_year' => $data['academic_year'] ?? optional($template->subject)->academic_year,
                'semester' => $data['semester'] ?? optional($template->subject)->semester,
                'generated_by' => $user_id,
            ]);

            // If manual question selection is provided
            if (!empty($data['question_ids']) && is_array($data['question_ids'])) {
                $order = 1;
                $questions = Question::whereIn('id', $data['question_ids'])->get();
                foreach ($questions as $q) {
                    $exam->questions()->attach($q->id, [
                        'section_order' => 1,
                        'question_order' => $order++,
                        'marks' => 1, // Default marks for manual selection
                    ]);
                }
            } else {
                // Template-based random selection
                foreach ($template->sections as $section) {
                    $query = Question::where('subject_id', $template->subject_id)
                        ->where('type', $section->question_type);

                    if (!empty($section->chapter_ids) && is_array($section->chapter_ids)) {
                        $query->whereIn('chapter_id', $section->chapter_ids);
                    }

                    $questions = $query->inRandomOrder()->take($section->question_count)->get();

                    if ($questions->count() < $section->question_count) {
                        throw new Exception("لا يوجد أسئلة كافية في بنك الأسئلة للمادة {$template->subject->name} ونوع السؤال: {$section->question_type}");
                    }

                    $order = 1;
                    foreach ($questions as $q) {
                        $exam->questions()->attach($q->id, [
                            'section_order' => $section->order,
                            'question_order' => $order++,
                            'marks' => $section->marks_per_question,
                        ]);
                    }
                }
            }
            DB::commit();

            return $exam;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

}

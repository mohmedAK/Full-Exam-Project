<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Subject;
use App\Models\Chapter;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\ExamTemplate;
use App\Models\ExamTemplateSection;
use App\Models\User;

class FullDemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $head = User::where('role', 'department_head')->first() ?? User::first();
        $teacher = User::where('role', 'teacher')->first() ?? User::first();

        if (!$head || !$teacher) {
            $this->command->error('يرجى تشغيل DemoDataSeeder أولاً لإنشاء المستخدمين.');
            return;
        }

        $englishData = [
            'Computer Science' => [
                'desc' => 'Graduates specialists in Computer Science and IT.',
                'subjects' => [
                    'Introduction to Computing' => [
                        ['type' => 'mcq', 'difficulty' => 'easy', 'text' => 'What is the main component of a computer responsible for processing data?', 'options' => ['Hard Drive', 'Central Processing Unit (CPU)', 'Random Access Memory (RAM)', 'Monitor'], 'correct' => 2],
                        ['type' => 'mcq', 'difficulty' => 'easy', 'text' => 'Which of the following is an Operating System?', 'options' => ['Microsoft Word', 'Windows 10', 'Google Chrome', 'AutoCAD'], 'correct' => 2],
                        ['type' => 'true_false', 'difficulty' => 'medium', 'text' => 'RAM (Random Access Memory) loses its data when the computer is turned off.', 'is_true' => true],
                        ['type' => 'true_false', 'difficulty' => 'medium', 'text' => 'An IP address is the physical address of a network card.', 'is_true' => false],
                        ['type' => 'essay', 'difficulty' => 'hard', 'text' => 'Briefly explain the difference between RAM and a Hard Disk.', 'model_answer' => 'RAM is fast, volatile memory used for active tasks, whereas a Hard Disk is slower, non-volatile storage used for long-term data retention.'],
                    ]
                ]
            ],
            'General Science' => [
                'desc' => 'Department featuring foundational scientific disciplines such as Physics and Chemistry.',
                'subjects' => [
                    'Physics Basics' => [
                        ['type' => 'mcq', 'difficulty' => 'easy', 'text' => 'What is the SI unit of force?', 'options' => ['Joule', 'Newton', 'Watt', 'Pascal'], 'correct' => 2],
                        ['type' => 'mcq', 'difficulty' => 'medium', 'text' => 'Which scientist is credited with discovering the law of universal gravitation?', 'options' => ['Albert Einstein', 'Isaac Newton', 'Galileo Galilei', 'Marie Curie'], 'correct' => 2],
                        ['type' => 'true_false', 'difficulty' => 'easy', 'text' => 'Heat can be transferred through a vacuum by conduction.', 'is_true' => false],
                        ['type' => 'true_false', 'difficulty' => 'medium', 'text' => 'The speed of light in a vacuum is approximately 300,000 kilometers per second.', 'is_true' => true],
                        ['type' => 'essay', 'difficulty' => 'hard', 'text' => 'Explain Newton\'s Third Law of Motion and provide a practical example.', 'model_answer' => 'For every action, there is an equal and opposite reaction. Example: A rocket propels upward as its engines push exhaust gases downward.'],
                    ],
                    'Introduction to Chemistry' => [
                        ['type' => 'mcq', 'difficulty' => 'easy', 'text' => 'What is the chemical symbol for Gold?', 'options' => ['Ag', 'Au', 'Fe', 'Cu'], 'correct' => 2],
                        ['type' => 'mcq', 'difficulty' => 'easy', 'text' => 'Which gas makes up the majority of Earth\'s atmosphere?', 'options' => ['Oxygen', 'Nitrogen', 'Carbon Dioxide', 'Hydrogen'], 'correct' => 2],
                        ['type' => 'true_false', 'difficulty' => 'medium', 'text' => 'Pure water is an acidic solution.', 'is_true' => false],
                        ['type' => 'true_false', 'difficulty' => 'easy', 'text' => 'The pH of a neutral substance is 7.', 'is_true' => true],
                        ['type' => 'essay', 'difficulty' => 'hard', 'text' => 'What is the difference between an endothermic and an exothermic reaction?', 'model_answer' => 'An endothermic reaction absorbs heat from its surroundings, while an exothermic reaction releases heat.'],
                    ]
                ]
            ]
        ];

        $subjectIndex = 1;
        foreach ($englishData as $deptName => $deptData) {
            $department = Department::firstOrCreate(
                ['name' => $deptName],
                ['description' => $deptData['desc']]
            );

            foreach ($deptData['subjects'] as $subjectName => $questionsData) {
                $subject = Subject::firstOrCreate(
                    ['code' => 'SUB' . $subjectIndex],
                    [
                        'name' => $subjectName,
                        'department_id' => $department->id,
                        'semester' => 1,
                        'academic_year' => '2025-2026'
                    ]
                );
                $subjectIndex++;

                $chapter = Chapter::firstOrCreate(
                    ['name' => 'Chapter 1: Basic Concepts', 'subject_id' => $subject->id],
                    ['order' => 1]
                );

                foreach ($questionsData as $qData) {
                    $question = Question::create([
                        'subject_id' => $subject->id,
                        'chapter_id' => $chapter->id,
                        'created_by' => $teacher->id,
                        'type' => $qData['type'],
                        'difficulty' => $qData['difficulty'],
                        'text' => $qData['text'],
                        'model_answer' => $qData['model_answer'] ?? null,
                        'marks' => 5,
                    ]);

                    if ($qData['type'] === 'mcq') {
                        foreach ($qData['options'] as $idx => $optText) {
                            QuestionOption::create([
                                'question_id' => $question->id,
                                'text' => $optText,
                                'is_correct' => ($idx + 1) === $qData['correct'],
                                'order' => $idx + 1,
                            ]);
                        }
                    } elseif ($qData['type'] === 'true_false') {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'text' => 'True',
                            'is_correct' => $qData['is_true'],
                            'order' => 1,
                        ]);
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'text' => 'False',
                            'is_correct' => !$qData['is_true'],
                            'order' => 2,
                        ]);
                    }
                }

                // Generate Exam Template for the subject
                $template = ExamTemplate::create([
                    'name' => 'Midterm Exam - ' . $subjectName,
                    'subject_id' => $subject->id,
                    'created_by' => $head->id,
                    'total_marks' => 100,
                    'duration_minutes' => 60,
                    'instructions' => 'Please read the questions carefully and mark the correct answer.',
                ]);

                ExamTemplateSection::create([
                    'exam_template_id' => $template->id,
                    'title' => 'Objective Questions',
                    'question_type' => 'mcq',
                    'question_count' => 2,
                    'marks_per_question' => 5,
                    'order' => 1,
                ]);
            }
        }
    }
}

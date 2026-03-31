<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\ExamTemplate;
use App\Services\ExamGeneratorService;
use App\Utils\ArabicShaper;

class ExamController extends Controller
{
    public function index(Request $request)
    {
        $exams = Exam::with('subject')
            ->where('generated_by', $request->user()->id)
            ->orderBy('id', 'desc')
            ->paginate(15);
            
        return response()->json($exams);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'subject_id' => 'required|exists:subjects,id',
            'academic_year' => 'nullable|string',
            'semester' => 'nullable|integer',
            'duration_minutes' => 'nullable|integer',
            'total_marks' => 'nullable|integer',
            'instructions' => 'nullable|string',
        ]);

        $validated['generated_by'] = $request->user()->id;

        $exam = Exam::create($validated);

        return response()->json([
            'message' => 'تم إنشاء الاختبار بنجاح', 
            'exam' => $exam->load('subject')
        ]);
    }

    public function update(Request $request, $id)
    {
        $exam = Exam::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'sometimes|string',
            'subject_id' => 'sometimes|exists:subjects,id',
            'academic_year' => 'nullable|string',
            'semester' => 'nullable|integer',
            'duration_minutes' => 'nullable|integer',
            'total_marks' => 'nullable|integer',
            'instructions' => 'nullable|string',
        ]);

        $exam->update($validated);

        return response()->json([
            'message' => 'تم تحديث الاختبار بنجاح', 
            'exam' => $exam->load('subject')
        ]);
    }

    public function destroy($id)
    {
        $exam = Exam::findOrFail($id);
        $exam->delete();
        return response()->json(['message' => 'تم الحذف بنجاح']);
    }

    public function syncQuestions(Request $request, $id)
    {
        $exam = Exam::findOrFail($id);
        
        $request->validate([
            'questions' => 'present|array',
            'questions.*.id' => 'required|exists:questions,id',
            'questions.*.marks' => 'required|numeric|min:1',
        ]);

        $syncData = [];
        foreach ($request->questions as $q) {
            $syncData[$q['id']] = ['marks' => $q['marks']];
        }

        $exam->questions()->sync($syncData);

        // Calculate total marks implicitly or let them provide it
        $exam->update(['total_marks' => collect($request->questions)->sum('marks')]);

        return response()->json([
            'message' => 'تم تحديث أسئلة الاختبار بنجاح',
            'exam' => $exam->load('questions.options')
        ]);
    }

    public function show($id)
    {
        $exam = Exam::with(['subject', 'questions.options'])->findOrFail($id);
        return response()->json($exam);
    }

    public function pdf($id)
    {
        $exam = Exam::with(['subject', 'subject.department', 'template', 'questions.options'])->findOrFail($id);
        
        // Detect language based on exam title
        $isArabic = preg_match('/\p{Arabic}/u', $exam->title);

        // Group questions by type
        $questionsByType = $exam->questions->groupBy('type');
        
        $sectionMap = [
            'mcq' => $isArabic ? 'القسم الأول: أسئلة الاختيار من متعدد' : 'Section 1: Multiple Choice Questions',
            'true_false' => $isArabic ? 'القسم الثاني: أسئلة الصح والخطأ' : 'Section 2: True/False Questions',
            'essay' => $isArabic ? 'القسم الثالث: الأسئلة المقالية' : 'Section 3: Essay Questions',
            'fill_blank' => $isArabic ? 'القسم الرابع: أسئلة ملء الفراغات' : 'Section 4: Fill in the Blanks',
        ];

        $sectionOrder = ['mcq', 'true_false', 'essay', 'fill_blank'];
        $sections = [];
        $globalIndex = 1;

        foreach ($sectionOrder as $type) {
            if (!isset($questionsByType[$type])) continue;
            
            $questions = $questionsByType[$type];
            $sectionQuestions = [];

            foreach ($questions as $q) {
                $qIsArabic = preg_match('/\p{Arabic}/u', $q->text);
                
                $qTextStr = ($qIsArabic ? "س" : "Q") . " " . $globalIndex . ": " . $q->text;
                $marksStr = "[" . $q->pivot->marks . ($qIsArabic ? " درجات" : " Marks") . "]";

                $options = $q->options->map(function($o) use ($qIsArabic) {
                    $optText = ($qIsArabic ? "  " : "  ") . $o->text;
                    return ['text' => ArabicShaper::shape($optText)];
                });

                // Handle True/False defaults
                if ($q->type === 'true_false' && $options->isEmpty()) {
                    $trueText = $qIsArabic ? "  صح" : "  True";
                    $falseText = $qIsArabic ? "  خطأ" : "  False";
                    $options = collect([
                        ['text' => ArabicShaper::shape($trueText)],
                        ['text' => ArabicShaper::shape($falseText)],
                    ]);
                }

                $sectionQuestions[] = [
                    'is_arabic' => $qIsArabic,
                    'text_shaped' => ArabicShaper::shape($qTextStr),
                    'marks_shaped' => ArabicShaper::shape($marksStr),
                    'type' => $q->type,
                    'options' => $options,
                ];
                $globalIndex++;
            }

            $sections[] = [
                'title' => ArabicShaper::shape($sectionMap[$type]),
                'questions' => $sectionQuestions,
            ];
        }

        // Academic info
        $academicInfo = '';
        if ($exam->academic_year || $exam->semester) {
            $parts = [];
            if ($exam->academic_year) {
                $parts[] = ($isArabic ? 'العام الدراسي: ' : 'Academic Year: ') . $exam->academic_year;
            }
            if ($exam->semester) {
                $parts[] = ($isArabic ? 'الفصل: ' : 'Semester: ') . $exam->semester;
            }
            $academicInfo = implode(' | ', $parts);
        }

        $totalMarks = $exam->total_marks ?? $exam->questions->sum('pivot.marks');
        $duration = $exam->duration_minutes ?? 60;

        $printData = [
            'department_name' => ArabicShaper::shape($exam->subject?->department?->name ?? ''),
            'subject_name' => ArabicShaper::shape($exam->subject?->name ?? ''),
            'exam_title' => ArabicShaper::shape($exam->title),
            'academic_info_label' => ArabicShaper::shape($isArabic ? 'العام الدراسي' : 'Academic Year'),
            'academic_info' => ArabicShaper::shape($academicInfo),
            'total_marks_label' => ArabicShaper::shape($isArabic ? 'الدرجة الكلية' : 'Total Marks'),
            'total_marks' => ArabicShaper::shape((string)$totalMarks),
            'duration_label' => ArabicShaper::shape($isArabic ? 'المدة' : 'Duration'),
            'duration' => ArabicShaper::shape($duration . ($isArabic ? ' دقيقة' : ' Minutes')),
            'student_name_label' => ArabicShaper::shape($isArabic ? 'اسم الطالب' : 'Student Name'),
            'student_id_label' => ArabicShaper::shape($isArabic ? 'الرقم الجامعي' : 'Student ID'),
            'date_label' => ArabicShaper::shape($isArabic ? 'التاريخ' : 'Date'),
            'instructions_label' => ArabicShaper::shape($isArabic ? 'التعليمات' : 'Instructions'),
            'instructions' => $exam->instructions ? ArabicShaper::shape($exam->instructions) : null,
            'sections' => $sections,
            'footer_text' => ArabicShaper::shape($isArabic ? 'انتهت الأسئلة - مع تمنياتنا بالتوفيق' : 'End of Questions - Good Luck!'),
        ];
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.exam', ['data' => $printData]);
        $output = $pdf->output();

        return response($output)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="exam-'.$exam->id.'.pdf"');
    }
}



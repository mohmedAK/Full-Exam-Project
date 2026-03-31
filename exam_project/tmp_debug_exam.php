<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Exam;
use App\Models\Question;

$exams = Exam::with('subject')->get();

if ($exams->isEmpty()) {
    echo "No exams found" . PHP_EOL;
} else {
    foreach ($exams as $exam) {
        $qCount = Question::where('subject_id', $exam->subject_id)->count();
        echo "Exam ID: {$exam->id} | Title: {$exam->title} | Subject ID: {$exam->subject_id} | Subject Name: " . ($exam->subject?->name ?? 'N/A') . " | Questions for this subject: {$qCount}" . PHP_EOL;
    }
}

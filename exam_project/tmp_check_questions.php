<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Question;
use App\Models\Subject;

$totalQuestions = Question::count();
echo "Total Questions in database: {$totalQuestions}" . PHP_EOL;

$questionsBySubject = Question::select('subject_id', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
    ->groupBy('subject_id')
    ->get();

foreach ($questionsBySubject as $item) {
    $subject = Subject::find($item->subject_id);
    echo "Subject: " . ($subject?->name ?? 'Unknown') . " (ID: {$item->subject_id}) | Questions: {$item->count}" . PHP_EOL;
}

<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Question;
use App\Models\Subject;

$subject = Subject::where('name', 'Algorithms')->first();

if (!$subject) {
    echo "Subject 'Algorithms' not found" . PHP_EOL;
    return;
}

$questions = [
    [
        'text' => 'What is the time complexity of Bubble Sort in worst case?',
        'type' => 'mcq',
        'difficulty' => 'easy',
        'marks' => 2,
    ],
    [
        'text' => 'Dijkstra algorithm is used for finding shortest path.',
        'type' => 'true_false',
        'difficulty' => 'medium',
        'marks' => 3,
    ],
    [
        'text' => 'Explain the concept of Divide and Conquer.',
        'type' => 'essay',
        'difficulty' => 'hard',
        'marks' => 10,
    ],
];

foreach ($questions as $q) {
    Question::create(array_merge($q, [
        'subject_id' => $subject->id,
        'created_by' => 1, // Assuming admin
    ]));
}

echo "Added 3 questions to 'Algorithms'" . PHP_EOL;

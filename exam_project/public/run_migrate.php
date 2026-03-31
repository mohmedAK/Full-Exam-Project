<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

echo "<pre>";

// Step 1: Alter the enum column to include 'admin'
try {
    DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('teacher', 'exam_supervisor', 'department_head', 'admin') DEFAULT 'teacher'");
    echo "✅ Altered role enum to include 'admin'\n";
} catch (\Exception $e) {
    echo "⚠️ Alter enum: " . $e->getMessage() . "\n";
}

// Step 2: Update head user to admin
try {
    DB::table('users')
        ->where('email', 'head@exam.com')
        ->update(['role' => 'admin']);
    echo "✅ Updated head@exam.com to admin role\n";
} catch (\Exception $e) {
    echo "⚠️ Update user: " . $e->getMessage() . "\n";
}

// Step 3: Mark the migration as run (so it doesn't try again)
try {
    $exists = DB::table('migrations')->where('migration', '2026_03_31_180002_update_head_to_admin_role')->exists();
    if (!$exists) {
        DB::table('migrations')->insert([
            'migration' => '2026_03_31_180002_update_head_to_admin_role',
            'batch' => DB::table('migrations')->max('batch') + 1,
        ]);
        echo "✅ Marked migration as complete\n";
    } else {
        echo "ℹ️ Migration already marked as run\n";
    }
} catch (\Exception $e) {
    echo "⚠️ Migration record: " . $e->getMessage() . "\n";
}

echo "\n✅ All done!";
echo "</pre>";

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        // First, alter the enum column to include 'admin'
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('teacher', 'exam_supervisor', 'department_head', 'admin') DEFAULT 'teacher'");
        
        // Then update head@exam.com to admin role
        DB::table('users')
            ->where('email', 'head@exam.com')
            ->update(['role' => 'admin']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('email', 'head@exam.com')
            ->update(['role' => 'department_head']);
            
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('teacher', 'exam_supervisor', 'department_head') DEFAULT 'teacher'");
    }
};

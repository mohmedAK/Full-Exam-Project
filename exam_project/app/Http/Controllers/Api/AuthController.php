<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['البيانات المدخلة غير صحيحة.'],
            ]);
        }

        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'user' => $user->load('department', 'roles'),
            'token' => $token,
        ]);
    }

    public function user(Request $request)
    {
        return response()->json($request->user()->load('department', 'roles'));
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $deptId = $user->department_id;

        $stats = [
            'subjects_count' => \App\Models\Subject::when($deptId, fn($q) => $q->where('department_id', $deptId))->count(),
            'questions_count' => \App\Models\Question::where('created_by', $user->id)->count(),
            'templates_count' => \App\Models\ExamTemplate::when($deptId, fn($q) => $q->whereHas('subject', fn($sq) => $sq->where('department_id', $deptId)))->count(),
            'exams_count' => \App\Models\Exam::where('generated_by', $user->id)->count(),
        ];

        return response()->json($stats);
    }
}



<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $department_id = $request->user()->department_id;
        $subjects = Subject::with('chapters');
        
        if ($department_id) {
            $subjects->where('department_id', $department_id);
        }

        return response()->json($subjects->get());
    }

    public function store(Request $request)

    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:subjects,code',
            'department_id' => 'required|exists:departments,id',
            'semester' => 'nullable|integer',
            'academic_year' => 'nullable|string',
        ]);

        $subject = Subject::create($validated);
        return response()->json($subject, 201);
    }

    public function show($id)
    {
        return Subject::with('chapters')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|unique:subjects,code,' . $id,
            'department_id' => 'sometimes|exists:departments,id',
            'semester' => 'nullable|integer',
            'academic_year' => 'nullable|string',
        ]);

        $subject->update($validated);
        return response()->json($subject);
    }

    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();
        return response()->json(null, 204);
    }

    public function chapters(Request $request, $id)
    {
        $subject = Subject::with('chapters')->findOrFail($id);
        return response()->json($subject->chapters);
    }

    public function storeChapter(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $chapter = $subject->chapters()->create($validated);
        return response()->json($chapter, 201);
    }
}


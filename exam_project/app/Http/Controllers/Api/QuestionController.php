<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = Question::with('options')->where('created_by', $request->user()->id)
                 ->orWhereHas('subject', function($q) use ($request) {
                     $q->where('department_id', $request->user()->department_id);
                 });
        
        if ($request->has('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        if ($request->has('chapter_id')) {
            $query->where('chapter_id', $request->chapter_id);
        }
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        if ($request->has('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }
        
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)

    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'chapter_id' => 'required|exists:chapters,id',
            'type' => 'required|in:mcq,true_false,essay',
            'difficulty' => 'required|in:easy,medium,hard',
            'text' => 'required|string',
            'marks' => 'required|integer',
            'options' => 'required_if:type,mcq,true_false|array',
            'options.*.text' => 'required|string',
            'options.*.is_correct' => 'required|boolean',
        ]);

        $validated['created_by'] = $request->user()->id;
        $question = Question::create(collect($validated)->except('options')->toArray());

        if (in_array($request->type, ['mcq', 'true_false'])) {
            foreach ($request->options as $index => $option) {
                $question->options()->create([
                    'text' => $option['text'],
                    'is_correct' => $option['is_correct'],
                    'order' => $index + 1,
                ]);
            }
        }

        return response()->json($question->load('options'), 201);
    }

    public function show($id)
    {
        return Question::with('options')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $question = Question::findOrFail($id);
        $validated = $request->validate([
            'text' => 'sometimes|string',
            'difficulty' => 'sometimes|in:easy,medium,hard',
            'marks' => 'sometimes|integer',
        ]);

        $question->update($validated);
        return response()->json($question);
    }

    public function destroy($id)
    {
        $question = Question::findOrFail($id);
        $question->delete();
        return response()->json(null, 204);
    }
}


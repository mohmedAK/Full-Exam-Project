<x-filament-panels::page>
    {{-- Summary Cards --}}
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1.5rem;">
        <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); border-radius: 0.75rem; padding: 1rem; text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: #22c55e;">
                {{ $this->exam->questions()->count() }}
            </div>
            <div style="color: #9ca3af; font-size: 0.875rem;">الأسئلة المختارة</div>
        </div>
        <div style="background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); border-radius: 0.75rem; padding: 1rem; text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: #3b82f6;">
                {{ $this->exam->questions()->sum('exam_questions.marks') }}
            </div>
            <div style="color: #9ca3af; font-size: 0.875rem;">مجموع الدرجات</div>
        </div>
        <div style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); border-radius: 0.75rem; padding: 1rem; text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: #f59e0b;">
                {{ \App\Models\Question::where('subject_id', $this->exam->subject_id)->whereNotIn('id', $this->exam->questions()->pluck('questions.id'))->count() }}
            </div>
            <div style="color: #9ca3af; font-size: 0.875rem;">الأسئلة المتاحة</div>
        </div>
    </div>

    {{-- Table of available questions --}}
    {{ $this->table }}
</x-filament-panels::page>

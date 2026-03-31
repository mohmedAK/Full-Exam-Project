<?php

namespace App\Filament\Resources\Exams\Pages;

use App\Filament\Resources\Exams\ExamResource;
use App\Models\Question;
use App\Models\Exam;
use Filament\Resources\Pages\Page;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;

class SelectQuestions extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string $resource = ExamResource::class;

    protected string $view = 'filament.resources.exams.pages.select-questions';

    public Exam $exam;

    public function mount(int|string $record): void
    {
        $this->exam = Exam::findOrFail($record);
    }

    public function getTitle(): string
    {
        return 'اختيار الأسئلة: ' . $this->exam->title;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Question::query()
                    ->where('subject_id', $this->exam->subject_id)
                    ->whereNotIn('id', $this->exam->questions()->pluck('questions.id'))
            )
            ->columns([
                TextColumn::make('text')
                    ->label('نص السؤال')
                    ->limit(80)
                    ->searchable()
                    ->wrap(),
                TextColumn::make('type')
                    ->label('النوع')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'mcq' => __('labels.options.mcq'),
                        'true_false' => __('labels.options.true_false'),
                        'essay' => __('labels.options.essay'),
                        'fill_blank' => __('labels.options.fill_blank'),
                        default => $state,
                    })
                    ->badge(),
                TextColumn::make('difficulty')
                    ->label('الصعوبة')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'easy' => __('labels.options.easy'),
                        'medium' => __('labels.options.medium'),
                        'hard' => __('labels.options.hard'),
                        default => $state,
                    })
                    ->badge(),
                TextColumn::make('chapter.name')
                    ->label('الفصل'),
                TextColumn::make('marks')
                    ->label('الدرجة الافتراضية'),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('نوع السؤال')
                    ->options([
                        'mcq' => __('labels.options.mcq'),
                        'true_false' => __('labels.options.true_false'),
                        'essay' => __('labels.options.essay'),
                        'fill_blank' => __('labels.options.fill_blank'),
                    ]),
                SelectFilter::make('difficulty')
                    ->label('مستوى الصعوبة')
                    ->options([
                        'easy' => __('labels.options.easy'),
                        'medium' => __('labels.options.medium'),
                        'hard' => __('labels.options.hard'),
                    ]),
            ])
            ->recordActions([
                \Filament\Actions\Action::make('add')
                    ->label('إضافة للامتحان')
                    ->icon('heroicon-o-plus-circle')
                    ->color('success')
                    ->form([
                        TextInput::make('marks')
                            ->label('الدرجة')
                            ->numeric()
                            ->default(5)
                            ->required(),
                    ])
                    ->action(function (Question $record, array $data): void {
                        $this->exam->questions()->attach($record->id, [
                            'marks' => $data['marks'],
                        ]);
                        Notification::make()
                            ->title('تمت إضافة السؤال بنجاح')
                            ->success()
                            ->send();
                    }),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('العودة للامتحان')
                ->url(ExamResource::getUrl('edit', ['record' => $this->exam]))
                ->icon('heroicon-o-arrow-right')
                ->color('gray'),
        ];
    }
}

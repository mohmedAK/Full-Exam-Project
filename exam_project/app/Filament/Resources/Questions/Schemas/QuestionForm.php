<?php

namespace App\Filament\Resources\Questions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use App\Models\Subject;
use App\Models\Chapter;

class QuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('subject_id')
                    ->label(__('labels.subject'))
                    ->options(function () {
                        $user = auth()->user();
                        if ($user->isAdmin()) {
                            return Subject::pluck('name', 'id');
                        }
                        return $user->subjects()->pluck('subjects.name', 'subjects.id');
                    })
                    ->required()
                    ->live()
                    ->searchable()
                    ->afterStateUpdated(fn ($set) => $set('chapter_id', null)),
                Select::make('chapter_id')
                    ->label(__('labels.chapter'))
                    ->options(function (Get $get) {
                        $subjectId = $get('subject_id');
                        if (!$subjectId) return [];
                        return Chapter::where('subject_id', $subjectId)->pluck('name', 'id');
                    })
                    ->searchable()
                    ->default(null),
                Hidden::make('created_by')->default(fn () => auth()->id()),
                Select::make('type')
                    ->label(__('labels.fields.type'))
                    ->options([
                        'mcq' => __('labels.options.mcq'),
                        'true_false' => __('labels.options.true_false'),
                        'essay' => __('labels.options.essay'),
                        'fill_blank' => __('labels.options.fill_blank'),
                    ])
                    ->required()
                    ->live(),
                Select::make('difficulty')
                    ->label(__('labels.fields.difficulty'))
                    ->options([
                        'easy' => __('labels.options.easy'),
                        'medium' => __('labels.options.medium'),
                        'hard' => __('labels.options.hard'),
                    ])
                    ->default('medium')
                    ->required(),
                Textarea::make('text')
                    ->label(__('labels.fields.text'))
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('model_answer')
                    ->label(__('labels.fields.model_answer'))
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('marks')
                    ->label(__('labels.fields.marks'))
                    ->required()
                    ->numeric()
                    ->default(1.0),
                Repeater::make('options')
                    ->relationship()
                    ->schema([
                        TextInput::make('text')->required()->label(__('labels.fields.text')),
                        Toggle::make('is_correct')->label(__('labels.fields.is_correct'))->inline(false),
                    ])
                    ->visible(fn ($get) => in_array($get('type'), ['mcq', 'true_false']))
                    ->columnSpanFull()
                    ->grid(2),
            ]);
    }
}

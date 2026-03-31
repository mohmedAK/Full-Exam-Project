<?php

namespace App\Filament\Resources\Exams\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use App\Models\Subject;

class ExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('labels.exam_info'))
                    ->schema([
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
                            ->searchable(),
                        Hidden::make('generated_by')->default(fn () => auth()->id()),
                        TextInput::make('title')
                            ->label(__('labels.fields.title'))
                            ->required(),
                        TextInput::make('academic_year')
                            ->label(__('labels.fields.academic_year'))
                            ->default(null),
                        TextInput::make('semester')
                            ->label(__('labels.fields.semester'))
                            ->numeric()
                            ->default(null),
                    ])->columns(2),
                Section::make(__('labels.exam_details'))
                    ->schema([
                        TextInput::make('total_marks')
                            ->label(__('labels.fields.total_marks'))
                            ->numeric()
                            ->default(100),
                        TextInput::make('duration_minutes')
                            ->label(__('labels.fields.duration_minutes'))
                            ->numeric()
                            ->default(60),
                        Textarea::make('instructions')
                            ->label(__('labels.fields.instructions'))
                            ->default(null)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}

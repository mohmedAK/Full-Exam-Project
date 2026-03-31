<?php

namespace App\Filament\Resources\ExamTemplates\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ExamTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('labels.fields.name'))
                    ->required(),
                \Filament\Forms\Components\Select::make('subject_id')
                    ->label(__('labels.subject'))
                    ->relationship('subject', 'name')
                    ->required(),
                \Filament\Forms\Components\Hidden::make('created_by')->default(fn () => auth()->id()),
                TextInput::make('total_marks')
                    ->label(__('labels.fields.marks'))
                    ->required()
                    ->numeric()
                    ->default(100),
                TextInput::make('duration_minutes')
                    ->label(__('labels.fields.duration_minutes'))
                    ->required()
                    ->numeric()
                    ->default(60),
                Textarea::make('instructions')
                    ->label(__('labels.fields.instructions'))
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}

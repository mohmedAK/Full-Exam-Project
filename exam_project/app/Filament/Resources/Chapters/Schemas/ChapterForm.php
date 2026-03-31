<?php

namespace App\Filament\Resources\Chapters\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ChapterForm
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
                TextInput::make('order')
                    ->label(__('labels.fields.order'))
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}

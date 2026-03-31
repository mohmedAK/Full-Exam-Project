<?php

namespace App\Filament\Resources\Subjects\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('labels.fields.name'))
                    ->required(),
                TextInput::make('code')
                    ->label(__('labels.fields.code'))
                    ->default(null),
                \Filament\Forms\Components\Select::make('department_id')
                    ->label(__('labels.fields.department'))
                    ->relationship('department', 'name')
                    ->required(),
                TextInput::make('semester')
                    ->label(__('labels.fields.semester'))
                    ->required()
                    ->numeric(),
                TextInput::make('academic_year')
                    ->label(__('labels.fields.academic_year'))
                    ->required(),
            ]);
    }
}

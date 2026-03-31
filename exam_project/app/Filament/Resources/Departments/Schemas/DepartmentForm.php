<?php

namespace App\Filament\Resources\Departments\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('labels.fields.name'))
                    ->required(),
                Textarea::make('description')
                    ->label(__('labels.fields.description'))
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}

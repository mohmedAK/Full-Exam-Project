<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('labels.fields.name'))
                    ->required(),
                TextInput::make('email')
                    ->label(__('labels.fields.email'))
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->label(__('labels.fields.password'))
                    ->password()
                    ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord)
                    ->dehydrated(fn ($state) => filled($state)),
                Select::make('role')
                    ->label(__('labels.fields.role'))
                    ->options([
                        'admin' => __('labels.options.admin'),
                        'teacher' => __('labels.options.teacher'),
                    ])
                    ->default('teacher')
                    ->required(),
                \Filament\Forms\Components\Select::make('department_id')
                    ->label(__('labels.department'))
                    ->relationship('department', 'name')
                    ->default(null),
                Select::make('subjects')
                    ->label(__('labels.fields.subjects_assigned'))
                    ->relationship('subjects', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable(),
            ]);
    }
}

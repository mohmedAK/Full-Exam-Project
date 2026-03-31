<?php

namespace App\Filament\Resources\Subjects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SubjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('labels.fields.name'))
                    ->searchable(),
                TextColumn::make('code')
                    ->label(__('labels.fields.code'))
                    ->searchable(),
                TextColumn::make('department.name')
                    ->label(__('labels.department'))
                    ->sortable(),
                TextColumn::make('semester')
                    ->label(__('labels.fields.semester'))
                    ->sortable(),
                TextColumn::make('academic_year')
                    ->label(__('labels.fields.academic_year'))
                    ->searchable(),
                TextColumn::make('created_at')
                    ->label(__('labels.fields.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('labels.fields.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

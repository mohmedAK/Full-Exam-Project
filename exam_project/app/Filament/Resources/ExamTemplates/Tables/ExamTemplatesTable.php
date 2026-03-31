<?php

namespace App\Filament\Resources\ExamTemplates\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExamTemplatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('labels.fields.name'))
                    ->searchable(),
                TextColumn::make('subject.name')
                    ->label(__('labels.subject'))
                    ->sortable(),
                TextColumn::make('creator.name')
                    ->label(__('labels.fields.created_by'))
                    ->sortable(),
                TextColumn::make('total_marks')
                    ->label(__('labels.fields.marks'))
                    ->sortable(),
                TextColumn::make('duration_minutes')
                    ->label(__('labels.fields.duration_minutes'))
                    ->sortable(),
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

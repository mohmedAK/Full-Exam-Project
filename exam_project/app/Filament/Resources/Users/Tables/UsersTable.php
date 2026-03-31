<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('labels.fields.name'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(__('labels.fields.email'))
                    ->searchable(),
                TextColumn::make('role')
                    ->label(__('labels.fields.role'))
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'admin' => __('labels.options.admin'),
                        'teacher' => __('labels.options.teacher'),
                        'exam_supervisor' => __('labels.options.exam_supervisor'),
                        'department_head' => __('labels.options.department_head'),
                        default => $state,
                    })
                    ->badge(),
                TextColumn::make('department.name')
                    ->label(__('labels.department'))
                    ->sortable(),
                TextColumn::make('subjects.name')
                    ->label(__('labels.fields.subjects_assigned'))
                    ->badge()
                    ->separator(','),
                TextColumn::make('created_at')
                    ->label(__('labels.fields.created_at'))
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

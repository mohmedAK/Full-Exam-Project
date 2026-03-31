<?php

namespace App\Filament\Resources\Questions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class QuestionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $user = auth()->user();
                if (!$user->isAdmin()) {
                    $subjectIds = $user->subjects()->pluck('subjects.id');
                    $query->whereIn('subject_id', $subjectIds);
                }
            })
            ->columns([
                TextColumn::make('subject.name')
                    ->label(__('labels.subject'))
                    ->sortable(),
                TextColumn::make('chapter.name')
                    ->label(__('labels.chapter'))
                    ->sortable(),
                TextColumn::make('creator.name')
                    ->label(__('labels.fields.created_by'))
                    ->sortable(),
                TextColumn::make('type')
                    ->label(__('labels.fields.type'))
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'mcq' => __('labels.options.mcq'),
                        'true_false' => __('labels.options.true_false'),
                        'essay' => __('labels.options.essay'),
                        'fill_blank' => __('labels.options.fill_blank'),
                        default => $state,
                    })
                    ->badge(),
                TextColumn::make('difficulty')
                    ->label(__('labels.fields.difficulty'))
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'easy' => __('labels.options.easy'),
                        'medium' => __('labels.options.medium'),
                        'hard' => __('labels.options.hard'),
                        default => $state,
                    })
                    ->badge(),
                TextColumn::make('marks')
                    ->label(__('labels.fields.marks'))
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

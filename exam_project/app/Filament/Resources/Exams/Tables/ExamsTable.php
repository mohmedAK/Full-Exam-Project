<?php

namespace App\Filament\Resources\Exams\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use App\Models\Exam;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ExamsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $user = auth()->user();
                if (!$user->isAdmin()) {
                    $query->where('generated_by', $user->id);
                }
            })
            ->columns([
                TextColumn::make('subject.name')
                    ->label(__('labels.subject'))
                    ->sortable(),
                TextColumn::make('title')
                    ->label(__('labels.fields.title'))
                    ->searchable(),
                TextColumn::make('generator.name')
                    ->label(__('labels.fields.created_by'))
                    ->sortable(),
                TextColumn::make('questions_count')
                    ->label(__('labels.questions_count'))
                    ->counts('questions')
                    ->sortable(),
                TextColumn::make('total_marks')
                    ->label(__('labels.fields.total_marks'))
                    ->sortable(),
                TextColumn::make('duration_minutes')
                    ->label(__('labels.fields.duration_minutes'))
                    ->suffix(' ' . __('labels.fields.minutes_suffix'))
                    ->sortable(),
                TextColumn::make('academic_year')
                    ->label(__('labels.fields.academic_year'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('semester')
                    ->label(__('labels.fields.semester'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                Action::make('pdf')
                    ->label(__('labels.pdf_download'))
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn (Exam $record) => route('exams.pdf-download', $record->id))
                    ->openUrlInNewTab(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

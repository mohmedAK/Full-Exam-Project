<?php

namespace App\Filament\Widgets;

use App\Models\Exam;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestExamsWidget extends BaseWidget
{
    protected static ?int $sort = 4;
    protected int | string | array $columnSpan = 'full';

    public function getHeading(): string
    {
        return __('labels.reports.recent_exams_title');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Exam::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label(__('labels.fields.title')),
                Tables\Columns\TextColumn::make('subject.name')
                    ->label(__('labels.subject')),
                Tables\Columns\TextColumn::make('generator.name')
                    ->label(__('labels.fields.created_by')),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('labels.fields.created_at'))
                    ->dateTime()
                    ->sortable(),
            ]);
    }
}

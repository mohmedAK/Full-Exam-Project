<?php

namespace App\Filament\Resources\Exams\RelationManagers;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Action;
use App\Filament\Resources\Exams\ExamResource;

class QuestionsRelationManager extends RelationManager
{
    protected static string $relationship = 'questions';

    protected static ?string $title = 'الأسئلة المختارة';
    protected static ?string $modelLabel = 'سؤال';
    protected static ?string $pluralModelLabel = 'أسئلة';

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Forms\Components\TextInput::make('text')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('text')
            ->columns([
                Tables\Columns\TextColumn::make('text')
                    ->label('نص السؤال')
                    ->limit(60)
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('النوع')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'mcq' => __('labels.options.mcq'),
                        'true_false' => __('labels.options.true_false'),
                        'essay' => __('labels.options.essay'),
                        'fill_blank' => __('labels.options.fill_blank'),
                        default => $state,
                    })
                    ->badge(),
                Tables\Columns\TextColumn::make('difficulty')
                    ->label('الصعوبة')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'easy' => __('labels.options.easy'),
                        'medium' => __('labels.options.medium'),
                        'hard' => __('labels.options.hard'),
                        default => $state,
                    })
                    ->badge(),
                Tables\Columns\TextColumn::make('chapter.name')
                    ->label('الفصل'),
                Tables\Columns\TextColumn::make('pivot.marks')
                    ->label('الدرجة'),
            ])
            ->headerActions([
                Action::make('select_questions')
                    ->label('اختيار أسئلة من البنك')
                    ->icon('heroicon-o-plus-circle')
                    ->color('primary')
                    ->url(fn () => ExamResource::getUrl('select-questions', ['record' => $this->getOwnerRecord()])),
            ])
            ->actions([
                DetachAction::make()->label('إزالة'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DetachBulkAction::make(),
                ]),
            ]);
    }
}

<?php

namespace App\Filament\Resources\ExamTemplates;

use App\Filament\Resources\ExamTemplates\Pages\CreateExamTemplate;
use App\Filament\Resources\ExamTemplates\Pages\EditExamTemplate;
use App\Filament\Resources\ExamTemplates\Pages\ListExamTemplates;
use App\Filament\Resources\ExamTemplates\Schemas\ExamTemplateForm;
use App\Filament\Resources\ExamTemplates\Tables\ExamTemplatesTable;
use App\Models\ExamTemplate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ExamTemplateResource extends Resource
{
    protected static ?string $model = ExamTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationLabel(): string
    {
        return __('labels.exam_templates');
    }

    public static function getPluralModelLabel(): string
    {
        return __('labels.exam_templates');
    }

    public static function getModelLabel(): string
    {
        return __('labels.exam_template');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false; // Hidden - replaced by manual question selection
    }

    public static function form(Schema $schema): Schema
    {
        return ExamTemplateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExamTemplatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExamTemplates::route('/'),
            'create' => CreateExamTemplate::route('/create'),
            'edit' => EditExamTemplate::route('/{record}/edit'),
        ];
    }
}

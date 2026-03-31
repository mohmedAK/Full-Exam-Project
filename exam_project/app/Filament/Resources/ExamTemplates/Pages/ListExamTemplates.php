<?php

namespace App\Filament\Resources\ExamTemplates\Pages;

use App\Filament\Resources\ExamTemplates\ExamTemplateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExamTemplates extends ListRecords
{
    protected static string $resource = ExamTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

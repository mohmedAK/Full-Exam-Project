<?php

namespace App\Filament\Resources\ExamTemplates\Pages;

use App\Filament\Resources\ExamTemplates\ExamTemplateResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditExamTemplate extends EditRecord
{
    protected static string $resource = ExamTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

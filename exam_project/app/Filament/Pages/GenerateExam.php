<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\ExamTemplate;
use App\Services\ExamGeneratorService;
use Filament\Notifications\Notification;

class GenerateExam extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'filament.pages.generate-exam';
    
    protected static ?string $navigationLabel = 'توليد اختبار';
    protected static ?string $title = 'توليد اختبار جديد من بنك الأسئلة';
    protected static ?int $navigationSort = 10;

    public static function shouldRegisterNavigation(): bool
    {
        return false; // Hidden - replaced by manual question selection
    }

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Select::make('exam_template_id')
                    ->label('نموذج الاختبار الأساسي')
                    ->options(ExamTemplate::all()->pluck('name', 'id'))
                    ->required()
                    ->searchable(),
                TextInput::make('title')
                    ->label('عنوان الاختبار (اختياري)')
                    ->placeholder('مثال: اختبار منتصف الفصل الدراسي الأول'),
                TextInput::make('academic_year')
                    ->label('العام الدراسي')
                    ->placeholder('مثال: 2025-2026'),
                TextInput::make('semester')
                    ->label('الفصل الدراسي')
                    ->numeric()
                    ->placeholder('1, 2, 3...'),
            ])
            ->statePath('data');
    }

    public function generate()
    {
        $data = $this->form->getState();
        $template = ExamTemplate::with('sections')->findOrFail($data['exam_template_id']);
        
        try {
            $service = app(ExamGeneratorService::class);
            $exam = $service->generate($template, $data, auth()->id());
            
            Notification::make()
                ->title('تم توليد الاختبار بنجاح')
                ->success()
                ->send();
                
            return redirect(\App\Filament\Resources\Exams\ExamResource::getUrl('index'));
        } catch (\Exception $e) {
            Notification::make()
                ->title('حدث خطأ')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
}

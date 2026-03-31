<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(__('labels.departments'), \App\Models\Department::count())
                ->icon('heroicon-o-building-office-2')
                ->color('primary'),
            Stat::make(__('labels.subjects'), \App\Models\Subject::count())
                ->icon('heroicon-o-book-open')
                ->color('success'),
            Stat::make(__('labels.questions'), \App\Models\Question::count())
                ->icon('heroicon-o-question-mark-circle')
                ->color('warning'),
            Stat::make(__('labels.exams'), \App\Models\Exam::count())
                ->icon('heroicon-o-document-text')
                ->color('danger'),
        ];
    }
}

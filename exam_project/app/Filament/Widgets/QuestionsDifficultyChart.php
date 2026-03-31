<?php

namespace App\Filament\Widgets;

use App\Models\Question;
use Filament\Widgets\ChartWidget;

class QuestionsDifficultyChart extends ChartWidget
{
    protected static ?int $sort = 2;

    public function getHeading(): string
    {
        return __('labels.reports.difficulty_title');
    }

    protected function getData(): array
    {
        $data = Question::query()
            ->select('difficulty', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->groupBy('difficulty')
            ->pluck('count', 'difficulty')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => __('labels.questions'),
                    'data' => [
                        $data['easy'] ?? 0,
                        $data['medium'] ?? 0,
                        $data['hard'] ?? 0,
                    ],
                    'backgroundColor' => [
                        '#4ade80', // Green for easy
                        '#fbbf24', // Yellow for medium
                        '#f87171', // Red for hard
                    ],
                ],
            ],
            'labels' => [
                __('labels.options.easy'),
                __('labels.options.medium'),
                __('labels.options.hard'),
            ],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}

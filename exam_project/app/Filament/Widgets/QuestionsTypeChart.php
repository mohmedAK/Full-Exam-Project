<?php

namespace App\Filament\Widgets;

use App\Models\Question;
use Filament\Widgets\ChartWidget;

class QuestionsTypeChart extends ChartWidget
{
    protected static ?int $sort = 3;

    public function getHeading(): string
    {
        return __('labels.reports.type_title');
    }

    protected function getData(): array
    {
        $data = Question::query()
            ->select('type', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => __('labels.questions'),
                    'data' => [
                        $data['mcq'] ?? 0,
                        $data['true_false'] ?? 0,
                        $data['essay'] ?? 0,
                        $data['fill_blank'] ?? 0,
                    ],
                    'backgroundColor' => [
                        '#3b82f6', // blue
                        '#10b981', // emerald
                        '#8b5cf6', // violet
                        '#f59e0b', // amber
                    ],
                ],
            ],
            'labels' => [
                __('labels.options.mcq'),
                __('labels.options.true_false'),
                __('labels.options.essay'),
                __('labels.options.fill_blank'),
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

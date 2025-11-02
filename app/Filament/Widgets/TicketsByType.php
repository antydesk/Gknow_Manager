<?php

namespace App\Filament\Widgets;

use App\Models\TicketType;
use Filament\Widgets\DoughnutChartWidget;

class TicketsByType extends DoughnutChartWidget
{
    protected static ?int $sort = 2;
    protected static ?string $heading = 'Chart';
    protected static ?string $maxHeight = '300px';
    protected int|string|array $columnSpan = [
        'sm' => 1,
        'md' => 6,
        'lg' => 3
    ];

    public static function canView(): bool
    {
        return auth()->user()->can('List tickets');
    }

    public function getHeading(): string
    {
        return __('translate.tickets_by_types');
    }

    protected function getData(): array
    {
        // Получаем все приоритеты и подсчитываем количество тикетов
        $data = TicketType::withCount('tickets')->get();

        // Создаем динамический массив цветов
        $backgroundColors = $data->pluck('color')->toArray(); // Получаем цвета из базы данных

        return [
            'datasets' => [
                [
                    'label' => __('translate.tickets_by_types'),
                    'data' => $data->pluck('tickets_count')->toArray(), // Подсчитанные тикеты
                    'backgroundColor' => $backgroundColors, // Динамические цвета из базы данных
                    'borderColor' => $backgroundColors, // Границы будут такими же, как и фоновый цвет
                    'hoverOffset' => 4,
                ]
            ],
            'labels' => $data->pluck('name')->toArray(), // Метки из имен приоритетов
        ];
    }
}

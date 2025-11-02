<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use App\Models\User;
use Filament\Widgets\BarChartWidget;

class UserTimeLogged extends BarChartWidget
{
    protected static ?string $heading = 'Chart';
    protected static ?int $sort = 5;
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
        return __('translate.time_logged_by_users');
    }

    protected function getData(): array
    {
        // Получаем все нужные данные одним запросом
        $data = User::query()
            ->has('hours') // Убедитесь, что это отношение определено в модели User
            ->limit(10)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => __('translate.total_time_logged'),
                    'data' => $data->pluck('totalLoggedInHours')->toArray(),
                    'backgroundColor' => 'rgba(54, 162, 235, .6)',
                    'borderColor' => 'rgba(54, 162, 235, .8)',
                ],
            ],
            'labels' => $data->pluck('name')->toArray(),
        ];
    }
}

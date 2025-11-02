<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ProjectResource;
use App\Models\Board;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use Illuminate\Support\HtmlString;

class FavoriteProjects extends BaseWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = [
        'sm' => 1,
        'md' => 6,
        'lg' => 6
    ];

    protected function getColumns(): int
    {
        return 4;
    }

    public static function canView(): bool
    {
        return auth()->user()->can('List projects');
    }

    protected function getCards(): array
    {
        $favoriteProjects = auth()->user()->favoriteProjects;
        $cards = [];
        $baseUrl = config('app.url');
        foreach ($favoriteProjects as $project) {
            $boardName = Board::query()->where('project_id', $project->id)->first()?->name;

            if(is_null($boardName)){
                continue;
            }
            $boardName = lcfirst($boardName);

            $board = "$baseUrl/admin/$boardName";
            $ticketsCount = $project->tickets()->count();
            $contributorsCount = $project->contributors->count();
            $cards[] = Card::make('', new HtmlString('
                    <div class="flex items-center gap-2 -mt-2 text-lg">
                        <div style=\'background-image: url("' . $project->cover . '")\'
                             class="w-8 h-8 bg-cover bg-center bg-no-repeat"></div>
                        <span>' . $project->name . '</span>
                    </div>
                '))
                ->color('success')
                ->extraAttributes([
                    'class' => 'hover:shadow-lg'
                ])
                ->description(new HtmlString('
                        <div class="w-full flex items-center gap-2 mt-2 text-gray-500 font-normal">'
                            . $ticketsCount
                            . ' '
                            . __($ticketsCount > 1 ? __('translate.tickets') : __('translate.ticket_single'))
                            . ' '
                            . __('translate.and')
                            . ' '
                            . $contributorsCount
                            . ' '
                            . __($contributorsCount > 1 ? __('translate.contributors') : __('translate.contributor'))
                        . '</div>
                        <div class="text-xs w-full flex items-center gap-2 mt-2">
                            <a class="text-primary-400 hover:text-primary-500 hover:cursor-pointer"
                               href="' . ProjectResource::getUrl('view', ['record' => $project->id]) . '">
                                ' . __('translate.view_details') . '
                            </a>
                            <span class="text-gray-300">|</span>
                            <a class="text-primary-400 hover:text-primary-500 hover:cursor-pointer"
                               href="' . $board . '">
                                ' . __('translate.tickets') . '
                            </a>
                        </div>
                    '));
        }
        return $cards;
    }
}

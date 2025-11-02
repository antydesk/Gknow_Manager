<?php

namespace App\Filament\Filters;

use Exception;
use Filament\Actions\Action;
use Filament\Support\Facades\FilamentIcon;
use Livewire\Component;

class BoardFilterAction extends Action
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('filament-panels::pages/dashboard.actions.filter.label'));

        $this->modalHeading(fn (): string => __('filament-panels::pages/dashboard.actions.filter.modal.heading'));

        $this->modalSubmitActionLabel(__('filament-panels::pages/dashboard.actions.filter.modal.actions.apply.label'));

        $this->icon(FilamentIcon::resolve('panels::pages.dashboard.actions.filter') ?? 'heroicon-m-funnel');

        $this->color('gray');

        $this->fillForm(function (Component $livewire): ?array {
            if (! property_exists($livewire, 'filters')) {
                throw new Exception('Error 999');
            }

            // Уникальный ключ для фильтров этой страницы
            $pageKey = get_class($livewire); // Или другой уникальный идентификатор страницы

            // Получаем фильтры из сессии
            return session()->get("filters_{$pageKey}", $livewire->filters);
        });

        $this->action(function (array $data, Component $livewire) {
            if (! property_exists($livewire, 'filters')) {
                return;
            }

            // Уникальный ключ для фильтров этой страницы
            $pageKey = get_class($livewire); // Или другой уникальный идентификатор страницы

            // Сохраняем фильтры в сессии
            $livewire->filters = $data;
            session()->put("filters_{$pageKey}", $data);

            $this->success();
        });

        $this->slideOver();

        $this->modalWidth('md');

        // Adding the badge for active filter count
        $this->badge(function (Component $livewire): ?string {
            if (! property_exists($livewire, 'filters')) {
                return null;
            }

            // Count active filters (non-null or non-default values)
            $activeFilterCount = collect($livewire->filters)->filter()->count();

            return $activeFilterCount > 0 ? (string) $activeFilterCount : null;
        });
    }
}

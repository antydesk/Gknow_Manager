<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\ViewAction::make()
                ->color('primary'),
            Actions\ViewAction::make()
                ->label(__('Back')) // Текст кнопки
                ->url(fn($record) => url()->previous()) // URL для возврата на предыдущую страницу
                ->color('primary'),
        ];
    }

    public function form(\Filament\Forms\Form $form): \Filament\Forms\Form
    {
        // Получаем схему родительского метода
        $schema = parent::form($form)->getComponents();

        // Исключаем только ненужный компонент
        $filteredSchema = array_filter($schema, function ($component) {
            // Исключаем компонент, который называется `media`
            return !($component instanceof SpatieMediaLibraryFileUpload && $component->getName() === 'media');
        });

        return $form->schema(array_values($filteredSchema));
    }
}

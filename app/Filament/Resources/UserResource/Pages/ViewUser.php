<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\EditAction::make(),

            //TODO back page logic
//            Actions\ViewAction::make()
//                ->label(__('Back')) // Текст кнопки
//                ->url(fn($record) => url()->previous()) // URL для возврата на предыдущую страницу
//                ->color('primary'),
        ];
    }

}

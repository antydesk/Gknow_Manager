<?php

namespace App\Observers;


use App\Models\Telegram\TelegramTask;
use App\Models\User;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;

class TelegramTaskObserver
{
    /**
     * Handle the TelegramTask "created" event.
     */
    public function created(TelegramTask $telegramTask): void
    {
        // Найти ответственного пользователя
        $responsibleUser = User::query()->find($telegramTask->responsible_id);

        if ($responsibleUser) {
            // Уведомление для ответственного пользователя
            Notification::make()
                ->title(__('translate.you_have_a_new_ticket'))
                ->body(__("translate.you_are_responsible_for_telegram_task") . " " . $telegramTask->code)
                ->actions([
                    Action::make('view')
                        ->url(route('filament.admin.resources.telegram-tasks.view', $telegramTask->id))
                        ->openUrlInNewTab()
                        ->button()
                        ->color('primary')
                ])
                ->sendToDatabase($responsibleUser);
        }
    }

    /**
     * Handle the TelegramTask "updated" event.
     */
    public function updated(TelegramTask $telegramTask): void
    {
        // Найти ответственного пользователя
        $responsibleUser = User::query()->find($telegramTask->responsible_id);

        if ($responsibleUser) {
            // Уведомление для ответственного пользователя
            Notification::make()
                ->title(__('You have a new telegram task'))
                ->body(__("You are responsible for telegram task") . $telegramTask->code)
                ->actions([
                    Action::make('view')
                        ->label(__('View'))
                        ->url(route('filament.admin.resources.telegram-tasks.view', $telegramTask->id))
                        ->openUrlInNewTab()
                        ->button()
                        ->color('primary')
                ])
                ->sendToDatabase($responsibleUser);
        }
    }

    /**
     * Handle the TelegramTask "deleted" event.
     */
    public function deleted(TelegramTask $telegramTask): void
    {
        //
    }

    /**
     * Handle the TelegramTask "restored" event.
     */
    public function restored(TelegramTask $telegramTask): void
    {
        //
    }

    /**
     * Handle the TelegramTask "force deleted" event.
     */
    public function forceDeleted(TelegramTask $telegramTask): void
    {
        //
    }
}

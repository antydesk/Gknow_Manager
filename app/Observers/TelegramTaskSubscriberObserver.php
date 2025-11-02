<?php

namespace App\Observers;

use App\Models\Telegram\TelegramTask;
use App\Models\Telegram\TelegramTaskSubscriber;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;

class TelegramTaskSubscriberObserver
{
    /**
     * Handle the TelegramTaskSubscriber "created" event.
     */
    public function created(TelegramTaskSubscriber $telegramTaskSubscriber): void
    {
        $ticket = TelegramTask::query()->find($telegramTaskSubscriber->telegram_task_id);
        $user = $telegramTaskSubscriber->user;

        // Уведомление для подписчиков
        Notification::make()
            ->title(__('translate.new_ticket_update'))
            ->body(__("translate.you_are_a_participant_in_telegram_task") . " " . $ticket->code)
            ->actions([
                Action::make('view')
                    ->url(route('filament.admin.resources.telegram-tasks.view',$ticket->id))
                    ->openUrlInNewTab()
                    ->button()
                    ->color('primary')
            ])
            ->sendToDatabase($user);

    }

    /**
     * Handle the TelegramTaskSubscriber "updated" event.
     */
    public function updated(TelegramTaskSubscriber $telegramTaskSubscriber): void
    {
        $ticket = TelegramTask::query()->find($telegramTaskSubscriber->telegram_task_id);
        $user = $telegramTaskSubscriber->user;

        // Уведомление для подписчиков
        Notification::make()
            ->title(__('New ticket update'))
            ->body(__("You are a participant in telegram task") . $ticket->code)
            ->actions([
                Action::make('view')
                    ->label(__('View'))
                    ->url(route('filament.admin.resources.telegram-tasks.vie',$ticket->id))
                    ->openUrlInNewTab()
                    ->button()
                    ->color('primary')
            ])
            ->sendToDatabase($user);
    }

    /**
     * Handle the TelegramTaskSubscriber "deleted" event.
     */
    public function deleted(TelegramTaskSubscriber $telegramTaskSubscriber): void
    {
        //
    }

    /**
     * Handle the TelegramTaskSubscriber "restored" event.
     */
    public function restored(TelegramTaskSubscriber $telegramTaskSubscriber): void
    {
        //
    }

    /**
     * Handle the TelegramTaskSubscriber "force deleted" event.
     */
    public function forceDeleted(TelegramTaskSubscriber $telegramTaskSubscriber): void
    {
        //
    }
}

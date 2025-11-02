<?php

namespace App\Observers;

use App\Models\EventUser;
use App\Models\User;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;

class EventUserObserver
{
    /**
     * Handle the EventUser "created" event.
     */
    public function created(EventUser $eventUser): void
    {
        // Найти ответственного пользователя
        $user = User::query()->where('id',$eventUser->user_id)->first();

        if($user){
            // Уведомление для ответственного пользователя
            Notification::make()
                ->title(__('translate.you_have_a_new_event'))
                ->body(__("translate.you_are_affected_for_event") . " " . $eventUser->event->title)
                ->actions([
                    Action::make('view')
                        ->url(route('filament.admin.resources.events.view', $eventUser->event->id))
                        ->openUrlInNewTab()
                        ->button()
                        ->color('primary')
                ])
                ->sendToDatabase($user);
        }

    }

    /**
     * Handle the EventUser "updated" event.
     */
    public function updated(EventUser $eventUser): void
    {
        //
    }

    /**
     * Handle the EventUser "deleted" event.
     */
    public function deleted(EventUser $eventUser): void
    {
        //
    }

    /**
     * Handle the EventUser "restored" event.
     */
    public function restored(EventUser $eventUser): void
    {
        //
    }

    /**
     * Handle the EventUser "force deleted" event.
     */
    public function forceDeleted(EventUser $eventUser): void
    {
        //
    }
}

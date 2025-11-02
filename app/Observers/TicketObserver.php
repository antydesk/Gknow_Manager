<?php

namespace App\Observers;

use App\Models\Ticket;
use App\Models\User;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;

class TicketObserver
{
    /**
     * Handle the Ticket "created" event.
     */
    public function created(Ticket $ticket): void
    {
            // Найти ответственного пользователя
            $responsibleUser = User::query()->find($ticket->responsible_id);

            if ($responsibleUser) {
                // Уведомление для ответственного пользователя
                Notification::make()
                    ->title(__('translate.you_have_a_new_ticket'))
                    ->body(__("translate.you_are_responsible_for_ticket")   . " " . $ticket->code)
                    ->actions([
                        Action::make('view')
                            ->label(__('View'))
                            ->url(route('filament.admin.resources.tickets.view', $ticket->id))
                            ->openUrlInNewTab()
                            ->button()
                            ->color('primary')
                    ])
                    ->sendToDatabase($responsibleUser);
            }

    }

    /**
     * Handle the Ticket "updated" event.
     */
    public function updated(Ticket $ticket): void
    {
        //
    }

    /**
     * Handle the Ticket "deleted" event.
     */
    public function deleted(Ticket $ticket): void
    {
        //
    }

    /**
     * Handle the Ticket "restored" event.
     */
    public function restored(Ticket $ticket): void
    {
        //
    }

    /**
     * Handle the Ticket "force deleted" event.
     */
    public function forceDeleted(Ticket $ticket): void
    {
        //
    }

    public  function saved(Ticket $ticket): void
    {


    }
}

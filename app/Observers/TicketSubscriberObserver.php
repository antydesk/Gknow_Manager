<?php

namespace App\Observers;

use App\Models\Ticket;
use App\Models\TicketSubscriber;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;

class TicketSubscriberObserver
{
    /**
     * Handle the TicketSubscriber "created" event.
     */
    public function created(TicketSubscriber $ticketSubscriber): void
    {
        $ticket = Ticket::query()->find($ticketSubscriber->ticket_id);
        $user = $ticketSubscriber->user;

        // Уведомление для подписчиков
        Notification::make()
            ->title(__('translate.new_ticket_update'))
            ->body(__("translate.you_are_a_participant_in_ticket") . " " . $ticket->code)
            ->actions([
                Action::make('view')
                    ->url(route('filament.admin.resources.tickets.view',$ticket->id))
                    ->openUrlInNewTab()
                    ->button()
                    ->color('primary')
            ])
            ->sendToDatabase($user);

    }

    /**
     * Handle the TicketSubscriber "updated" event.
     */
    public function updated(TicketSubscriber $ticketSubscriber): void
    {
        //
    }

    /**
     * Handle the TicketSubscriber "deleted" event.
     */
    public function deleted(TicketSubscriber $ticketSubscriber): void
    {
        //
    }

    /**
     * Handle the TicketSubscriber "restored" event.
     */
    public function restored(TicketSubscriber $ticketSubscriber): void
    {
        //
    }

    /**
     * Handle the TicketSubscriber "force deleted" event.
     */
    public function forceDeleted(TicketSubscriber $ticketSubscriber): void
    {
        //
    }
}

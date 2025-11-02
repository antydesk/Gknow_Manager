<?php

namespace App\Console\Commands;

use App\Models\Event;
use Carbon\Carbon;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;

class SendEventReminders extends Command
{
    protected $signature = 'events:send-reminders';
    protected $description = 'Уведомления пользователям о встречах';

    public function handle()
    {
        $now = now()->addHours(4); // TODO add users timezone table and use it
        $events = Event::query()
            ->whereBetween('start_date', [$now, $now->copy()->addMinute()])
            ->get();

        foreach ($events as $event) {
            Notification::make()
                ->title(__("translate.event_started"))
                ->body(__('translate.event_body', [
                    'title' => $event->title,
                    'time' => $event->start_date->format('H:i'),
                ]))
                ->actions([
                    Action::make('view')
                        ->url(route('filament.admin.resources.events.view', $event->id))
                        ->openUrlInNewTab()
                        ->button()
                        ->color('primary')
                ])
                ->icon('heroicon-o-calendar')
                ->sendToDatabase($event->users);
        }

        $this->info('Напоминания отправлены: ' . $events->count());
    }
}


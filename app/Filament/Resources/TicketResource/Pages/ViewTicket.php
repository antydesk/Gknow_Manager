<?php

namespace App\Filament\Resources\TicketResource\Pages;

use App\Filament\Resources\TicketResource;
use App\Models\Activity;
use App\Models\Board;
use App\Models\TicketHour;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\Tabs;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\View;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Redirect;
use Parallax\FilamentComments\Infolists\Components\CommentsEntry;

class ViewTicket extends ViewRecord
{
    protected static string $resource = TicketResource::class;

    public string $tab = 'comments';

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            // Основная информация о тикете
            View::make('filament.forms.components.ticket.ticket-content-info')
                ->viewData([
                    'record' => $this->record, // Передача текущей записи в шаблон
                ]),

            View::make('filament.forms.components.ticket.ticket-second-info')
                ->viewData([
                    'record' => $this->record, // Передача текущей записи в шаблон
                ]),


            // Вкладки для комментариев, активности и времени
            Tabs::make('Details')
                ->tabs([
                    Tabs\Tab::make('Comments')
                        ->label(__('translate.comments'))
                        ->schema([
                            // Добавляем логику отображения комментариев
                            CommentsEntry::make('filament_comments'),
                        ]),
                    Tabs\Tab::make('Activities')
                        ->label(__('translate.activities'))
                        ->schema([
                            View::make(
                                'filament.forms.components.ticket.ticket-activities-info'
                            ) // Подключаем отдельное View для отображения активности
                            ->viewData([
                                'activities' => $this->record->activities,
                                'record' => $this->record,
                            ]),
                        ]),
                    Tabs\Tab::make('Time logged')
                        ->label(__('translate.time_logged'))
                        ->schema([
                            // Добавляем логику для отображения залогированных часов
                            View::make(
                                'filament.forms.components.ticket.ticket-time-log'
                            ) // Подключаем отдельное View для отображения активности
                            ->viewData([
                                'record' => $this->record,
                            ]),
                        ]),
                ]),
        ]);
    }

//    protected function getFormSchema(): array
//    {
//        return [
//            RichEditor::make('comment')
//                ->disableLabel()
//                ->placeholder(__('Type a new comment'))
//                ->required()
//        ];
//    }

    protected function getActions(): array
    {
        return [
//           Action::make('toggleSubscribe')
//                ->label(
//                    fn() => $this->record->subscribers()->where('users.id', auth()->user()->id)->count() ?
//                        __('Unsubscribe')
//                        : __('Subscribe')
//                )
//                ->color(
//                    fn() => $this->record->subscribers()->where('users.id', auth()->user()->id)->count() ?
//                        'danger'
//                        : 'success'
//                )
//                ->icon('heroicon-o-bell')
//                ->button()
//                ->action(function () {
//                    if (
//                        $sub = TicketSubscriber::where('user_id', auth()->user()->id)
//                            ->where('ticket_id', $this->record->id)
//                            ->first()
//                    ) {
//                        $sub->delete();
//                        $this->notify('success', __('You unsubscribed from the ticket'));
//                    } else {
//                        TicketSubscriber::create([
//                            'user_id' => auth()->user()->id,
//                            'ticket_id' => $this->record->id
//                        ]);
//                        $this->notify('success', __('You subscribed to the ticket'));
//                    }
//                    $this->record->refresh();
//                }),
            // Добавляем действие в Filament
            // Определение действия "Share"
            ViewAction::make('share')
                ->label(__('translate.share'))
                ->button()
                ->icon('heroicon-o-share')
                ->form([
                    TextInput::make('shareLink') // Используйте TextInput вместо TextEntry
                    ->label(__('translate.shared_use_link'))
                        ->formatStateUsing(function () {
                            // Генерируем URL для совместного использования
                            $ticketCode = $this->record->code;
                            return route('tickets.share', ['ticket' => $ticketCode]);
                        })
                ])
                ->action(function () {
                    Notification::make()
                        ->title(__('translate.sharing_link_created'))
                        ->success()
                        ->send();
                }),
            EditAction::make()
            ->label(__('translate.edit')),
            Action::make('logHours')
                ->label(__('translate.log_time'))
                ->icon('heroicon-o-clock')
                ->color('warning')
                ->modalWidth('sm')
                ->modalHeading(__('translate.log_worked_time'))
                ->modalSubheading(__('translate.add_worked_time_form'))
                ->modalButton(__('translate.Log'))
                ->visible(fn() => in_array(
                    auth()->user()->id,
                    [$this->record->owner_id, $this->record->responsible_id]
                ))
                ->form([
                    TextInput::make('time')
                        ->label(__('translate.time_to_log'))
                        ->numeric()
                        ->required(),
                    Select::make('activity_id')
                        ->label(__('translate.activity'))
                        ->searchable()
                        ->reactive()
                        ->options(function ($get, $set) {
                            return Activity::all()->pluck('name', 'id')->toArray();
                        }),
                    Textarea::make('comment')
                        ->label(__('translate.comment'))
                        ->rows(3),
                ])
                ->action(function (Collection $records, array $data): void {
                    $value = $data['time'];
                    $comment = $data['comment'];
                    TicketHour::create([
                        'ticket_id' => $this->record->id,
                        'activity_id' => $data['activity_id'],
                        'user_id' => auth()->user()->id,
                        'value' => $value,
                        'comment' => $comment
                    ]);
                    $this->record->refresh();
//                    $this->notify('success', __('translate.time_logged_into_ticket'));
                }),
            Action::make('kanban')
                ->label(__('translate.kanban_board'))
                ->action(function ($record) {
                    $baseUrl = config('app.url');
                    $boardName = Board::query()->where('project_id', $record->project->id)->first()->name;
                    $boardName = lcfirst($boardName);
                    return Redirect::to("$baseUrl/admin/$boardName");
                })
                ->icon('heroicon-o-briefcase'),
//                ->disabled(function ($record): bool {
//                    return !Board::query()->where('project_id', $record->id)->exists();
//                })
//                ->color(function ($record) {
//                    return !Board::query()->where('project_id', $record->id)->exists() ? 'gray' : 'success';
//                }),
//            ActionGroup::make([
//                Action::make('exportLogHours')
//                    ->label(__('translate.export_time_logged'))
//                    ->icon('heroicon-o-document-download')
//                    ->color('warning')
//                    ->visible(
//                        fn() => $this->record->watchers->where('id', auth()->user()->id)->count()
//                            && $this->record->hours()->count()
//                    )
//                    ->action(fn() => Excel::download(
//                        new TicketHoursExport($this->record),
//                        'time_' . str_replace('-', '_', $this->record->code) . '.csv',
//                        \Maatwebsite\Excel\Excel::CSV,
//                        ['Content-Type' => 'text/csv']
//                    )),
//            ])
//                ->visible(fn() => (in_array(
//                        auth()->user()->id,
//                        [$this->record->owner_id, $this->record->responsible_id]
//                    )) || (
//                        $this->record->watchers->where('id', auth()->user()->id)->count()
//                        && $this->record->hours()->count()
//                    ))
//                ->color('secondary'),
        ];
    }
}

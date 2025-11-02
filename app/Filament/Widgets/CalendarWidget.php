<?php

namespace App\Filament\Widgets;


use App\Http\Enum\PageNames\PageName;
use App\Models\Event;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Illuminate\Database\Eloquent\Model;
use Saade\FilamentFullCalendar\Actions\CreateAction;
use Saade\FilamentFullCalendar\Actions\DeleteAction;
use Saade\FilamentFullCalendar\Actions\EditAction;
use Saade\FilamentFullCalendar\Actions\ViewAction;
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;

class CalendarWidget extends FullCalendarWidget
{

    public string|null|Model $model = Event::class;


    public static function canView(): bool
    {
        $routeName = request()->route()?->getName();


        if ($routeName === PageName::CALENDAR_PAGE->value) {
            return true;
        }

        // Скрываем виджет на всех остальных страницах, включая dashboard
        return false;
    }

    /**
     * FullCalendar will call this function whenever it needs new event data.
     * This is triggered when the user clicks prev/next or switches views on the calendar.
     */
    public function fetchEvents(array $fetchInfo): array
    {
        return Event::query()
            ->where('start_date', '>=', $fetchInfo['start'])
            ->where('end_date', '<=', $fetchInfo['end'])
            ->get()
            ->map(
                fn(Event $event) => [
                    'id' => $event->id,
                    'title' => $event->title,
                    'start' => $event->start_date,
                    'end' => $event->end_date,
                    'color' => $event->color,
                ]
            )
            ->all();
    }

    public function getFormSchema(): array
    {
        return [
            Section::make('Event Details')
                ->label(__('translate.event_details'))
                ->schema([
                    TextInput::make('title')
                        ->label(__('translate.title'))
                        ->required(),
                    Grid::make(2)
                    ->schema([
                        ColorPicker::make('color')
                            ->label(__('translate.color'))
                            ->required(),

                        TextInput::make('location')
                            ->label(__('translate.location')),
                    ]),

                    Textarea::make('description')
                        ->label(__('translate.description'))
                        ->rows(3),

                    Select::make('users')
                        ->label(__('translate.affected_users'))
                        ->relationship(
                            'users',
                            'name'
                        ) // Используйте отношение users и поле name для отображения
                        ->searchable()
                        ->preload()
                        ->multiple() // Включаем возможность выбора нескольких пользователей
                        ->required()
                ]),

            Section::make('Date and Time')
                ->label(__('translate.data_and_time'))
                ->schema([
                    DateTimePicker::make('start_date')
                        ->label(__('translate.start_date'))
                        ->required(),
                    DateTimePicker::make('end_date')
                        ->label(__('translate.end_date')),
                ])->columns(2),
        ];
    }

    protected function headerActions(): array
    {
        return [
           CreateAction::make()
            ->label(__('translate.create_event'))
               ->authorize(fn () => auth()->user()->can('create', Event::class))
//           CreateAction::make(),
        ];
    }

    protected function viewAction(): Action
    {
        return ViewAction::make()
            ->modalFooterActions(fn (ViewAction $action) => [
                EditAction::make('edit'),
                DeleteAction::make('delete'),
                $action->getModalCancelAction(),
            ]);
    }


    protected function modalActions(): array
    {
        return [
            CreateAction::make()
                ->mountUsing(
                    function (Form $form, array $arguments) {
                        $form->fill([
                            'start_date' => $arguments['start'] ?? null,
                            'end_date' => $arguments['end'] ?? null,
                        ]);
                    }
                ),
            EditAction::make()
                ->mountUsing(
                    function (Event $record,Form $form, array $arguments) {
                        $form->fill([
                            'title' => $record->title,
                            'color' => $record->color,
                            'description' => $record->description,
                            'location' => $record->location,
                            'start_date' => $arguments['event']['start'] ?? $record->start_date,
                            'end_date' => $arguments['event']['end'] ?? $record->end_date
                        ]);
                    }
                ),
            DeleteAction::make(),
        ];
    }

    public function eventDidMount(): string
    {
        return <<<JS
            function({ event, timeText, isStart, isEnd, isMirror, isPast, isFuture, isToday, el, view }){
                el.setAttribute("x-tooltip", "tooltip");
                el.setAttribute("x-data", "{ tooltip: '"+event.title+"' }");
            }
        JS;
    }

}

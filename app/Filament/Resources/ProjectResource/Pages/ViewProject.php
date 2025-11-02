<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Filament\Resources\ProjectResource;
use App\Http\Enum\BoardType;
use App\Http\Enum\ProjectTypeEnum;
use App\Models\Board;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class ViewProject extends ViewRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getActions(): array
    {
        return [
            Actions\Action::make('New Board')
                ->label(
                    fn() => ($this->record->type === 'scrum' ? __('translate.new_scrum_board') : __('translate.new_kanban_board'))
                )
                ->form([
                    TextInput::make('name')
                        ->label(__('translate.name'))
                        ->required()
                        ->rules([
                            'regex:/^[A-Z][a-z]*$/',
                            'unique:boards,name'
                        ])
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            $set('name', ucfirst(strtolower($state)));
                        })
                        ->helperText(__('translate.enter_capitalized_word'))
                        ->placeholder(__('translate.example')),
                    Select::make('type')
                        ->label(__('translate.type'))
                        ->options(BoardType::valueValuePairs())
                        ->required(),
                ])
                ->disabled(function ($record): bool {
                    return Board::query()->where('project_id', $record->id)->exists();
                })
                ->color(function ($record) {
                    return Board::query()->where('project_id', $record->id)->exists() ? 'gray': 'success';
                })
                ->action(function ($data, $record) {
                    $board = Board::query()->create([
                        'name' => $data['name'],
                        'type' => $data['type'],
                        'project_id' => $record->id,
                    ]);
                    if($record->type === ProjectTypeEnum::SIMPLE->value) {
                        // Вызов консольной команды make:kanban-board
                        Artisan::call('make:kanban-board', [
                            'name' => $board->name,
                            'model' => 'Ticket',
                            'statusModel' => 'TicketStatus',
                            'projectId' => $record->id, // Передаем ID проекта
                        ]);

                        Artisan::call('optimize:clear');
                    }


                    if ($board) {
                        Notification::make()
                            ->title(__('translate.success_notification'))
                            ->body(
                                __('translate.board_created_successfully')
                            )
                            ->success()
                            ->send();
                    } else{
                        Notification::make()
                            ->title(__('translate.failure'))
                            ->body(
                                __('translate.board_created_failed')
                            )
                            ->danger()
                            ->send();
                    }
                }),
            Actions\Action::make('kanban')
                ->label(__('translate.kanban_board'))
                ->action(function ($record) {
                    $baseUrl = config('app.url');
                    $boardName = Board::query()->where('project_id', $record->id)->first()->name;

                    $boardName = lcfirst($boardName);

                    return redirect("$baseUrl/admin/$boardName");

                })
                ->icon('heroicon-o-briefcase')
                ->disabled(function ($record): bool {
                    return !Board::query()->where('project_id', $record->id)->exists();
                })
                ->color(function ($record) {
                    return !Board::query()->where('project_id', $record->id)->exists() ? 'gray': 'success';
                }),

            Actions\EditAction::make(),
        ];
    }
}

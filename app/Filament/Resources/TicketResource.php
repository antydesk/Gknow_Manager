<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Filament\Resources\TicketResource\RelationManagers;
use App\Http\Enum\MediaCollectionEnum;
use App\Models\Epic;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\Models\TicketSubscriber;
use App\Models\TicketType;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationLabel(): string
    {
        return __('translate.tickets');
    }

    public static function getPluralLabel(): ?string
    {
        return static::getNavigationLabel();
    }

    public static function getNavigationGroup(): ?string
    {
        return __('translate.management');
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make([
                    Forms\Components\Select::make('project_id')
                        ->label(__('translate.project'))
                        ->searchable()
                        ->reactive()
                        ->afterStateUpdated(function ($get, $set) {
                            $project = Project::where('id', $get('project_id'))->first();
                            if ($project?->status_type === 'custom') {
                                $set(
                                    'status_id',
                                    TicketStatus::where('project_id', $project->id)
                                        ->where('is_default', true)
                                        ->first()
                                        ?->id
                                );
                            } else {
                                $set(
                                    'status_id',
                                    TicketStatus::whereNull('project_id')
                                        ->where('is_default', true)
                                        ->first()
                                        ?->id
                                );
                            }
                        })
                        ->options(fn() => Project::where('owner_id', auth()->user()->id)
                            ->orWhereHas('users', function ($query) {
                                return $query->where('users.id', auth()->user()->id);
                            })->pluck('name', 'id')->toArray()
                        )
                        ->default(fn() => request()->get('project'))
                        ->required(),

//                    // Добавляем Fieldset для управления эпиком
//                    Fieldset::make(__('translate.epic_management'))
//                        ->schema([
//                            Forms\Components\Select::make('epic_id')
//                                ->label(__('translate.epic'))
//                                ->searchable()
//                                ->reactive()
//                                ->options(function ($get, $set) {
//                                    return Epic::where('project_id', $get('project_id'))->pluck('name', 'id')->toArray();
//                                }),
//                        ]),

                    // Группа для кода и имени тикета
                    Forms\Components\Grid::make()
                        ->columns(12)
                        ->columnSpan(2)
                        ->schema([

                            Forms\Components\TextInput::make('name')
                                ->label(__('translate.ticket_name'))
                                ->required()
                                ->columnSpan(
                                    fn($livewire) => !($livewire instanceof CreateRecord) ? 8 : 10
                                )
                                ->maxLength(255),

                            Forms\Components\TextInput::make('code')
                                ->label(__('translate.ticket_code'))
                                ->visible(fn($livewire) => !($livewire instanceof CreateRecord))
                                ->columnSpan(2)
                                ->disabled(),

                            Forms\Components\TextInput::make('estimation')
                                ->label(__('translate.estimation_time'))
                                ->numeric()
                                ->columnSpan(2),

                        ]),

                    // Раздел для владельца и ответственного
                    Fieldset::make(__('translate.ownership'))
                        ->schema([
                            Forms\Components\Select::make('owner_id')
                                ->label(__('translate.ticket_owner'))
                                ->searchable()
                                ->options(fn() => User::all()->pluck('name', 'id')->toArray())
                                ->default(fn() => auth()->user()->id)
                                ->required(),

                            Forms\Components\Select::make('responsible_id')
                                ->label(__('translate.ticket_responsible'))
                                ->searchable()
                                ->options(fn() => User::all()->pluck('name', 'id')->toArray()),

                            Forms\Components\Select::make('subscribers')
                                ->label(__('translate.subscribers'))
                                ->relationship('subscribers', 'id') // Указываем связь
                                ->options(function () {
                                    return User::all()->pluck('name', 'id')->toArray();
                                })
                                ->multiple()
                                ->searchable()
                                ->saveRelationshipsUsing(function ($component, $state) {
                                    $record = $component->getRecord();

                                    // Удаляем текущие связи
                                    $record->subscribers()->detach();

                                    // Добавляем новых подписчиков с временными метками
                                    foreach ($state as $id) {
                                        TicketSubscriber::create([
                                            'ticket_id' => $record->id, // ID тикета
                                            'user_id' => $id,           // ID подписчика
                                            'created_at' => now(),
                                            'updated_at' => now(),
                                        ]);
                                    }
                                })

                        ])->columns(3),

                    // Группа для статуса, типа и приоритета тикета
                    Fieldset::make(__('translate.ticket_details'))
                        ->columns(3)
                        ->schema([
                            Forms\Components\Select::make('status_id')
                                ->label(__('translate.ticket_status'))
                                ->searchable()
                                ->options(function ($get) {
                                    $project = Project::where('id', $get('project_id'))->first();
                                    if ($project?->status_type === 'custom') {
                                        return TicketStatus::where('project_id', $project->id)
                                            ->get()
                                            ->pluck('name', 'id')
                                            ->toArray();
                                    } else {
                                        return TicketStatus::whereNull('project_id')
                                            ->get()
                                            ->pluck('name', 'id')
                                            ->toArray();
                                    }
                                })
                                ->default(function ($get) {
                                    $project = Project::where('id', $get('project_id'))->first();
                                    if ($project?->status_type === 'custom') {
                                        return TicketStatus::where('project_id', $project->id)
                                            ->where('is_default', true)
                                            ->first()
                                            ?->id;
                                    } else {
                                        return TicketStatus::whereNull('project_id')
                                            ->where('is_default', true)
                                            ->first()
                                            ?->id;
                                    }
                                })
                                ->required(),

                            Forms\Components\Select::make('type_id')
                                ->label(__('translate.ticket_type'))
                                ->searchable()
                                ->options(fn() => TicketType::all()->pluck('name', 'id')->toArray())
                                ->default(fn() => TicketType::where('is_default', true)->first()?->id)
                                ->required(),

                            Forms\Components\Select::make('priority_id')
                                ->label(__('translate.ticket_priority'))
                                ->searchable()
                                ->options(fn() => TicketPriority::all()->pluck('name', 'id')->toArray())
                                ->default(fn() => TicketPriority::where('is_default', true)->first()?->id)
                                ->required(),
                        ]),

                    // Добавляем карточку для содержимого тикета и загрузки медиа
                    Card::make([
                        Textarea::make('content')
                            ->label(__('translate.content'))
                            ->required(),

                        SpatieMediaLibraryFileUpload::make('media')
                            ->label(__('translate.media'))
                            ->multiple()
                            ->collection(MediaCollectionEnum::TICKET->value) // Укажите коллекцию для медиафайлов
                            ->multiple()
                            ->imageEditor()
                            ->downloadable()
                            ->openable()
                            ->reorderable()
                            ->appendFiles()
                            ->panelLayout('grid')
                            ->previewable(),
                    ])->columnSpan(2),

                ]),
            ]);
    }

    public static function tableColumns(bool $withProject = true): array
    {
        $columns = [];
        if ($withProject) {
            $columns[] = Tables\Columns\TextColumn::make('project.name')
                ->label(__('translate.project'))
                ->sortable()
                ->searchable();
        }
        $columns = array_merge($columns, [

            Tables\Columns\TextColumn::make('code')
                ->label(__('translate.ticket_code'))
                ->icon('heroicon-o-clipboard-document')
                ->iconColor('primary')
                ->copyable()
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('name')
                ->label(__('translate.ticket_name'))
                ->sortable()
                ->limit(20)
                ->searchable(),

            Tables\Columns\TextColumn::make('owner.name')
                ->label(__('translate.owner'))
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('responsible.name')
                ->label(__('translate.responsible'))
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('status.name')
                ->label(__('translate.status'))
                ->formatStateUsing(fn($record) => new HtmlString(
                    '
                            <div class="flex items-center gap-2 mt-1">
                                <span class="filament-tables-color-column relative flex h-6 w-6 rounded-md"
                                    style="background-color: ' . $record->status->color . '"></span>
                                <span>' . $record->status->name . '</span>
                            </div>
                        '
                ))
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('type.name')
                ->label(__('translate.type'))
                ->formatStateUsing(
                    fn($record) => view('partials.ticket-type', ['state' => $record->type])
                )
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('priority.name')
                ->label(__('translate.priority'))
                ->formatStateUsing(fn($record) => new HtmlString(
                    '
                            <div class="flex items-center gap-2 mt-1">
                                <span class="filament-tables-color-column relative flex h-6 w-6 rounded-md"
                                    style="background-color: ' . $record->priority->color . '"></span>
                                <span>' . $record->priority->name . '</span>
                            </div>
                        '
                ))
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('created_at')
                ->label(__('translate.created_at'))
                ->dateTime()
                ->sortable()
                ->searchable(),
        ]);
        return $columns;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns(self::tableColumns())
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->label(__('translate.project'))
                    ->multiple()
                    ->options(fn() => Project::where('owner_id', auth()->user()->id)
                        ->orWhereHas('users', function ($query) {
                            return $query->where('users.id', auth()->user()->id);
                        })->pluck('name', 'id')->toArray()),

                Tables\Filters\SelectFilter::make('owner_id')
                    ->label(__('translate.owner'))
                    ->multiple()
                    ->options(fn() => User::all()->pluck('name', 'id')->toArray()),

                Tables\Filters\SelectFilter::make('responsible_id')
                    ->label(__('translate.responsible'))
                    ->multiple()
                    ->options(fn() => User::all()->pluck('name', 'id')->toArray()),

                Tables\Filters\SelectFilter::make('status_id')
                    ->label(__('translate.status'))
                    ->multiple()
                    ->options(fn() => TicketStatus::all()->pluck('name', 'id')->toArray()),

                Tables\Filters\SelectFilter::make('type_id')
                    ->label(__('translate.type'))
                    ->multiple()
                    ->options(fn() => TicketType::all()->pluck('name', 'id')->toArray()),

                Tables\Filters\SelectFilter::make('priority_id')
                    ->label(__('translate.priority'))
                    ->multiple()
                    ->options(fn() => TicketPriority::all()->pluck('name', 'id')->toArray()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->label(__('translate.project'))
                    ->multiple()
                    ->options(fn() => Project::where('owner_id', auth()->user()->id)
                        ->orWhereHas('users', function ($query) {
                            return $query->where('users.id', auth()->user()->id);
                        })->pluck('name', 'id')->toArray()),

                Tables\Filters\SelectFilter::make('owner_id')
                    ->label(__('translate.owner'))
                    ->multiple()
                    ->options(fn() => User::all()->pluck('name', 'id')->toArray()),

                Tables\Filters\SelectFilter::make('responsible_id')
                    ->label(__('translate.responsible'))
                    ->multiple()
                    ->options(fn() => User::all()->pluck('name', 'id')->toArray()),

                Tables\Filters\SelectFilter::make('status_id')
                    ->label(__('translate.status'))
                    ->multiple()
                    ->options(fn() => TicketStatus::all()->pluck('name', 'id')->toArray()),

                Tables\Filters\SelectFilter::make('type_id')
                    ->label(__('translate.type'))
                    ->multiple()
                    ->options(fn() => TicketType::all()->pluck('name', 'id')->toArray()),

                Tables\Filters\SelectFilter::make('priority_id')
                    ->label(__('translate.priority'))
                    ->multiple()
                    ->options(fn() => TicketPriority::all()->pluck('name', 'id')->toArray()),
                Tables\Filters\TrashedFilter::make()
                    ->label(__('translate.trashed')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
            'view' => Pages\ViewTicket::route('/{record}/view'),
        ];
    }
}

<?php
namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use App\Models\EventUser;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TagsColumn;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class   EventResource extends Resource
{
    protected static ?string $model = Event::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    public static function getNavigationLabel(): string
    {
        return __('translate.events');
    }

    public static function getPluralLabel(): ?string
    {
        return static::getNavigationLabel();
    }

    public static function getNavigationGroup(): ?string
    {
        return __('translate.organization');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('translate.event_details'))
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label(__('translate.title'))
                            ->required(),
                        Forms\Components\ColorPicker::make('color')
                            ->label(__('translate.color'))
                            ->required(),
                        Forms\Components\TextInput::make('location')
                            ->label(__('translate.location')),
                        Forms\Components\Textarea::make('description')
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
                            ->options(function () {
                                return User::all()->pluck('name', 'id')->toArray();
                            })
                            ->multiple() // Включаем возможность выбора нескольких пользователей
                            ->required()
                            ->saveRelationshipsUsing(function ($component, $state) {

                                $record = $component->getRecord();

                                // Удаляем текущие связи
                                $record->users()->detach();

                                // Добавляем новых подписчиков с временными метками
                                foreach ($state as $id) {
                                    EventUser::create([
                                        'event_id' => $record->id, // ID тикета
                                        'user_id' => $id,           // ID подписчика
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ]);
                                }
                                // Проверяем, что $state содержит данные
                                if (empty($state)) {
                                    // Если $state пустой, удаляем все связи
                                    $component->getRecord()->users()->detach();
                                    return;
                                }

                                // Формируем данные для синхронизации
                                $syncData = collect($state)->mapWithKeys(function ($id) {
                                    return [
                                        $id => [
                                            'created_at' => now(),
                                            'updated_at' => now(),
                                        ],
                                    ];
                                })->toArray();

                                // Выполняем синхронизацию с временными метками
                                $component->getRecord()->users()->sync($syncData);
                            }),
                    ]),

                Forms\Components\Section::make(__('translate.date_time'))
                    ->schema([
                        Forms\Components\DateTimePicker::make('start_date')
                            ->label(__('translate.start_date'))
                            ->required(),
                        Forms\Components\DateTimePicker::make('end_date')
                            ->label(__('translate.end_date')),
                    ]),
            ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label(__('translate.title'))->lineClamp(2)->wrap()->sortable()->searchable(),
                ColorColumn::make('color')->label(__('translate.color'))->sortable()->searchable(),
                TextColumn::make('start_date')->label(__('translate.start_date'))->dateTime()->sortable(),
                TextColumn::make('end_date')->label(__('translate.end_date'))->dateTime(),
                TagsColumn::make('users.name')->label(__('translate.affected_users'))->limit(2),
                TextColumn::make('location')->label(__('translate.location'))->lineClamp(2)->wrap(),
                TextColumn::make('created_at')->label(__('translate.created_at'))->dateTime()->sortable(),
            ])
            ->filters([

            ])
            ->actions([
               ViewAction::make(),
               EditAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),
            ])
            ->defaultSort('start_date');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
            'view' => Pages\ViewEvent::route('/{record}/view'),
        ];
    }
}

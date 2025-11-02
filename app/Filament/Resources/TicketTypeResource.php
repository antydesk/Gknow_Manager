<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketTypeResource\Pages;
use App\Filament\Resources\TicketTypeResource\RelationManagers;
use App\Models\Ticket;
use App\Models\TicketType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Guava\FilamentIconPicker\Forms\IconPicker;
use Guava\FilamentIconPicker\Tables\IconColumn;

class TicketTypeResource extends Resource
{
    protected static ?string $model = TicketType::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('translate.ticket_types');
    }

    public static function getPluralLabel(): ?string
    {
        return static::getNavigationLabel();
    }

    public static function getNavigationGroup(): ?string
    {
        return __('translate.referential');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label(__('translate.type_name'))
                    ->required()
                    ->maxLength(255),

                Forms\Components\ColorPicker::make('color')
                    ->label(__('translate.type_color'))
                    ->required(),

                IconPicker::make('icon')
                    ->label(__('translate.type_icon'))
                    ->required(),

                Forms\Components\Checkbox::make('is_default')
                    ->label(__('translate.default_type'))
                    ->helperText(
                        __('translate.auto_affect_to_new_tickets')
                    ),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ColorColumn::make('color')
                    ->label(__('translate.type_color'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label(__('translate.type_name'))
                    ->sortable()
                    ->searchable(),

                IconColumn::make('icon')
                    ->label(__('translate.type_icon'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\ToggleColumn::make('is_default')
                    ->label(__('translate.default_type'))
                    ->sortable()
                    ->offColor(function ($record) {
                        // Проверка на soft-delete (если deleted_at не пустое)
                        return $record->deleted_at ? 'warning' : 'gray'; // синий, если удалено, серый, если нет
                    })
                    ->onColor('success')
                    ->disabled(function ($record) {
                        // Check if the record is deleted (either soft-deleted or force-deleted)
                        if ($record->trashed()) {
                            return true;  // Disable toggle for deleted records
                        }

                        // Get the current default status
                        $ticketType= TicketType::where('is_default', true)->first();

                        // If the current record is the default status, disable toggling it
                        return $ticketType && $ticketType->id === $record->id;
                    })
                    ->afterStateUpdated(function ($state, $record) {
                        // If the new status is set to default (state === true)
                        if ($state) {
                            // Update the record to be default and reset others
                            TicketType::where('is_default', true)
                                ->where('id', '!=', $record->id)
                                ->update(['is_default' => false]);

                            // Set the current record as the default
                            $record->update(['is_default' => true]);
                        } else {
                            // If the default is being removed, just update the record
                            $record->update(['is_default' => false]);
                        }
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('translate.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading('Delete type')
                    ->modalSubheading('If you delete this type, all tasks with this type will be moved to the first default type.')
                    ->before(function ($record) {
                        // Здесь можно добавить дополнительную логику, если требуется
                    })
                    ->action(function ($record) {
                        // Выполните удаление и изменение статуса задач
                        $newStatus = TicketType::where('is_default', true)->first();
                        if ($newStatus) {
                            Ticket::where('type_id', $record->id)
                                ->update(['type_id' => $newStatus->id]);
                        }

                        $record->delete();
                    }),
                Tables\Actions\ForceDeleteAction::make()
                    ->label(__('translate.force_delete_action'))
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListTicketTypes::route('/'),
            'create' => Pages\CreateTicketType::route('/create'),
            'edit' => Pages\EditTicketType::route('/{record}/edit'),
            'view' => Pages\ViewTicketType::route('/{record}/view'),
        ];
    }
}

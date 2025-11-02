<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketPriorityResource\Pages;
use App\Filament\Resources\TicketPriorityResource\RelationManagers;
use App\Models\Ticket;
use App\Models\TicketPriority;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TicketPriorityResource extends Resource
{
    protected static ?string $model = TicketPriority::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 4;

    public static function getNavigationLabel(): string
    {
        return __('translate.ticket_priorities');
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
                    ->label(__('translate.priority_name'))
                    ->required()
                    ->maxLength(255),

                Forms\Components\ColorPicker::make('color')
                    ->label(__('translate.priority_color'))
                    ->required(),

                Forms\Components\Checkbox::make('is_default')
                    ->label(__('translate.default_priority'))
                    ->helperText(
                        __('translate.auto_affect_priority_to_new_tickets')
                    ),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\ColorColumn::make('color')
                    ->label(__('translate.priority_color'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label(__('translate.priority_name'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\ToggleColumn::make('is_default')
                    ->label(__('translate.default_priority'))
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
                        $ticketPriority = TicketPriority::where('is_default', true)->first();

                        // If the current record is the default status, disable toggling it
                        return $ticketPriority && $ticketPriority->id === $record->id;
                    })
                    ->afterStateUpdated(function ($state, $record) {
                        // If the new status is set to default (state === true)
                        if ($state) {
                            // Update the record to be default and reset others
                            TicketPriority::where('is_default', true)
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
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading('Delete priority')
                    ->modalSubheading('If you delete this priority, all tasks with this priority will be moved to the first default priority.')
                    ->before(function ($record) {
                        // Здесь можно добавить дополнительную логику, если требуется
                    })
                    ->action(function ($record) {
                        // Выполните удаление и изменение статуса задач
                        $newStatus = TicketPriority::where('is_default', true)->first();
                        if ($newStatus) {
                            Ticket::where('priority_id', $record->id)
                                ->update(['priority_id' => $newStatus->id]);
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
            'index' => Pages\ListTicketPriorities::route('/'),
            'create' => Pages\CreateTicketPriority::route('/create'),
            'edit' => Pages\EditTicketPriority::route('/{record}/edit'),
            'view' => Pages\ViewTicketPriority::route('/{record}/view'),
        ];
    }
}

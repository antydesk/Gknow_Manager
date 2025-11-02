<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketStatusResource\Pages;
use App\Filament\Resources\TicketStatusResource\RelationManagers;
use App\Models\Ticket;
use App\Models\TicketStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TicketStatusResource extends Resource
{
    protected static ?string $model = TicketStatus::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

//    protected static ?string $navigationIcon = 'heroicon-o-clipboard';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('translate.ticket_statuses');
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
                    ->label(__('translate.status_name'))
                    ->required()
                    ->maxLength(255),

                Forms\Components\ColorPicker::make('color')
                    ->label(__('translate.status_color'))
                    ->required(),

                Forms\Components\Checkbox::make('is_default')
                    ->label(__('translate.default_status'))
                    ->helperText(
                        __('translate.auto_affect_to_new_projects')
                    ),

                Forms\Components\TextInput::make('order')
                    ->label(__('translate.status_order'))
                    ->integer()
                    ->default(fn() => TicketStatus::whereNull('project_id')->count() + 1)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextInputColumn::make('order')
                    ->label(__('translate.status_order'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\ColorColumn::make('color')
                    ->label(__('translate.status_color'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label(__('translate.status_name'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\ToggleColumn::make('is_default')
                    ->label(__('translate.default_status'))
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
                        $ticketStatus = TicketStatus::where('is_default', true)->first();

                        // If the current record is the default status, disable toggling it
                        return $ticketStatus && $ticketStatus->id === $record->id;
                    })
                    ->afterStateUpdated(function ($state, $record) {
                        // If the new status is set to default (state === true)
                        if ($state) {
                            // Update the record to be default and reset others
                            TicketStatus::where('is_default', true)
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
                Tables\Filters\TrashedFilter::make()
                    ->label(__('translate.trashed')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading(__('translate.delete_status'))
                    ->modalSubheading(__('translate.delete_status_warning'))
                    ->before(function ($record) {
                        // Здесь можно добавить дополнительную логику, если требуется
                    })
                    ->action(function ($record) {
                        // Выполните удаление и изменение статуса задач
                        $newStatus = TicketStatus::where('is_default', true)->first();
                        if ($newStatus) {
                            Ticket::where('status_id', $record->id)
                                ->update(['status_id' => $newStatus->id]);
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
            'index' => Pages\ListTicketStatuses::route('/'),
            'create' => Pages\CreateTicketStatus::route('/create'),
            'edit' => Pages\EditTicketStatus::route('/{record}/edit'),
            'view' => Pages\ViewTicketStatus::route('/{record}'),
        ];
    }
}

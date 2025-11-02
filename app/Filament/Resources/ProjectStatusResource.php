<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectStatusResource\Pages;
use App\Filament\Resources\ProjectStatusResource\RelationManagers;
use App\Models\ProjectStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectStatusResource extends Resource
{
    protected static ?string $model = ProjectStatus::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('translate.project_statuses');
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
                Forms\Components\Grid::make()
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
                                __('translate.auto_affect_status_to_new_projects')
                            ),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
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
                        $projectStatus = ProjectStatus::where('is_default', true)->first();

                        // If the current record is the default status, disable toggling it
                        return $projectStatus && $projectStatus->id === $record->id;
                    })
                    ->afterStateUpdated(function ($state, $record) {
                        // If the new status is set to default (state === true)
                        if ($state) {
                            // Update the record to be default and reset others
                            ProjectStatus::where('is_default', true)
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
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListProjectStatuses::route('/'),
            'create' => Pages\CreateProjectStatus::route('/create'),
            'edit' => Pages\EditProjectStatus::route('/{record}/edit'),
            'view' => Pages\ViewProjectStatus::route('/{record}/view'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('translate.permissions');
    }

    public static function getNavigationLabel(): string
    {
        return __('translate.users');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Card::make()
                    ->schema([
                        Forms\Components\Grid::make()
                            ->schema([
                                Grid::make(3) // Количество колонок в строке
                                ->schema([
                                    TextInput::make('name')
                                        ->label(__('translate.full_name'))
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('email')
                                        ->label(__('translate.email'))
                                        ->email()
                                        ->required()
                                        ->rule(
                                            fn($record) => 'unique:users,email,'
                                                . ($record ? $record->id : 'NULL')
                                                . ',id,deleted_at,NULL'
                                        )
                                        ->maxLength(255),

                                    TextInput::make('password')
                                        ->label(__('translate.password'))
                                        ->password()
                                        ->required()
                                        ->hidden(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\EditRecord),

                                ]),

                                Forms\Components\CheckboxList::make('roles')
                                    ->label(__('translate.permission_role'))
                                    ->required()
                                    ->columns(3)
                                    ->relationship('roles', 'name'),
                            ]),
                    ]),
                FileUpload::make('avatar_url')
                    ->label(__('translate.avatar'))
                    ->downloadable()
                    ->openable()
                    ->previewable()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('translate.full_name'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->label(__('translate.email'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TagsColumn::make('roles.name')
                    ->label(__('translate.roles'))
                    ->limit(2),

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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
            'view' => Pages\ViewUser::route('/{record}/view'),
        ];
    }
}

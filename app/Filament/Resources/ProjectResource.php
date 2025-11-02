<?php

namespace App\Filament\Resources;

use App\Enum\MediaTypeEnum\ImageTypeEnum;
use App\Exports\ProjectHoursExport;
use App\Filament\Actions\Project\ProjectDeleteAction;
use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Resources\ProjectResource\RelationManagers;
use App\Http\Enum\BoardType;
use App\Http\Enum\ProjectTypeEnum;
use App\Models\Board;
use App\Models\Project;
use App\Models\ProjectFavorite;
use App\Models\ProjectStatus;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Components\Tab;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\HtmlString;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('translate.projects');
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
                Forms\Components\Grid::make()
                    ->columns(3)
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('cover')
                            ->image()
                            ->imageEditor()
                            ->label(__('translate.cover_image'))
                            ->collection('cover')
                            ->helperText(
                                __('translate.generate_image_based_on_project_name')
                            )
                            ->columnSpan(1),
                        Forms\Components\Grid::make()
                            ->columnSpan(2)
                            ->schema([
                                Forms\Components\Grid::make()
                                    ->columnSpan(2)
                                    ->columns(12)
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->label(__('translate.project_name'))
                                            ->required()
                                            ->columnSpan(10)
                                            ->maxLength(255),

                                        Forms\Components\TextInput::make('ticket_prefix')
                                            ->label(__('translate.ticket_prefix'))
                                            ->maxLength(3)
                                            ->columnSpan(2)
                                            ->unique(Project::class, column: 'ticket_prefix', ignoreRecord: true)
//                                            ->disabled(
//                                                fn($record) => $record && $record->tickets()->count() != 0
//                                            )
                                            ->required()
                                    ]),

                                Forms\Components\Select::make('owner_id')
                                    ->label(__('translate.project_owner'))
                                    ->searchable()
                                    ->options(fn() => User::all()->pluck('name', 'id')->toArray())
                                    ->default(fn() => auth()->user()->id)
                                    ->required(),

                                Forms\Components\Select::make('status_id')
                                    ->label(__('translate.project_status'))
                                    ->searchable()
                                    ->options(fn() => ProjectStatus::all()->pluck('name', 'id')->toArray())
                                    ->default(fn() => ProjectStatus::where('is_default', true)->first()?->id)
                                    ->required(),

                                Forms\Components\Select::make('users')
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

                        Forms\Components\RichEditor::make('description')
                            ->label(__('translate.project_description'))
                            ->columnSpan(3),

                        Forms\Components\Select::make('type')
                            ->label(__('translate.project_type'))
                            ->searchable()
                            ->options([
                                'simple' => ProjectTypeEnum::SIMPLE->value,
//                                'scrum' => __('translate.Scrum')
                            ])
                            ->reactive()
                            ->helperText(function ($record,$state) {

                                if($record?->tickets?->first()?->exists() || $record?->board?->first()?->exists() ){
                                    if($record->type === ProjectTypeEnum::SIMPLE->value){
                                        return __('translate.delete_board_and_tickets_to_change');
                                    }
                                }
                                if ($state === 'simple') {
                                    return __('translate.organize_and_manage_project');
                                }
                                return '';
                            })
                            ->disabled(fn ($record) => $record?->tickets?->first()?->exists() || $record?->board?->first()?->exists())
                            ->required(),

                        Forms\Components\Select::make('status_type')
                            ->label(__('translate.statuses_configuration'))
                            ->helperText(
                                __('translate.configure_project_specific_statuses')
                            )
                            ->searchable()
                            ->options([
                                'default' => 'Default',
                                'custom' => 'Custom configuration'
                            ])
                            ->default(fn() => 'default')
//                            ->disabled(fn($record) => $record && $record->tickets()->count())
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover')
                    ->label(__('translate.cover_image'))
                    ->size('50px')
                    ->square(),

//
                Tables\Columns\TextColumn::make('name')
                    ->label(__('translate.project_name'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->label(__('translate.type'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('owner.name')
                    ->label(__('translate.project_owner'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('status.name')
                    ->label(__('translate.project_status'))
                    ->formatStateUsing(fn($record) => new HtmlString(
                        '
                            <div class="flex items-center gap-2">
                                <span class="filament-tables-color-column relative flex h-6 w-6 rounded-md"
                                    style="background-color: ' . $record->status->color . '"></span>
                                <span>' . $record->status->name . '</span>
                            </div>
                        '
                    ))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TagsColumn::make('users.name')
                    ->label(__('translate.affected_users'))
                    ->limit(2),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('translate.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('owner_id')
                    ->label(__('translate.owner'))
                    ->multiple()
                    ->options(fn() => User::all()->pluck('name', 'id')->toArray()),

                Tables\Filters\SelectFilter::make('status_id')
                    ->label(__('translate.status'))
                    ->multiple()
                    ->options(fn() => ProjectStatus::all()->pluck('name', 'id')->toArray()),
            ])
            ->actions([
                Tables\Actions\Action::make('favorite')
                    ->label('')
                    ->icon('heroicon-o-star')
                    ->color(fn($record) => auth()->user()->favoriteProjects()
                        ->where('projects.id', $record->id)->count() ? 'success' : 'default')
                    ->action(function ($record) {
                        $projectId = $record->id;
                        $projectFavorite = ProjectFavorite::where('project_id', $projectId)
                            ->where('user_id', auth()->user()->id)
                            ->first();
                        if ($projectFavorite) {
                            $projectFavorite->delete();
                        } else {
                            ProjectFavorite::create([
                                'project_id' => $projectId,
                                'user_id' => auth()->user()->id
                            ]);
                        }
//                        Filament::notify('success', __('translate.project_updated')); //TODO добавить суда логику нотификации
                    }),

                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->modalHeading(__('translate.permanent_deletion'))
                    ->modalDescription(__('translate.delete_record_confirmation'))
                    ->action(function ($record) {
                        try {
                            $deleteProject = new ProjectDeleteAction();
                            $deleteProject->run($record);
                            Notification::make()
                                ->title(__('translate.success_notification'))
                                ->body(__('translate.record_deleted_confirmation'))
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title(__('translate.error_notification'))
                                ->body(__('translate.delete_record_failed')/*. ' Reason: ' . $e->getMessage()*/)
                                ->danger()
                                ->send();
                        }
                    }),
                Tables\Actions\Action::make('kanban')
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

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->modalHeading(__('translate.permanent_deletion'))// Заголовок модального окна
                        ->modalDescription(__('translate.delete_selected_records_confirmation')) // Описание модального окна
                        ->action(function ($records) {
                            try {
                                $deleteProject = new ProjectDeleteAction();
                                foreach ($records as $record) {
                                    $deleteProject->run($record);
                                }
                                Notification::make()
                                    ->title(__('translate.success_notification'))
                                    ->body(__('translate.records_deleted_confirmation'))
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title(__('translate.error_notification'))
                                    ->body(__('translate.delete_record_failed'))
                                    ->danger()
                                    ->send();
                            }
                        })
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
            'view' => Pages\ViewProject::route('/{record}/view'),
        ];
    }
}

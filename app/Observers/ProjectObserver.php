<?php

namespace App\Observers;

use App\Models\Project;
use App\Models\User;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;

class ProjectObserver
{
    /**
     * Handle the Project "created" event.
     */
    public function created(Project $project): void
    {
        // Найти ответственного пользователя
        $responsibleUser = User::query()->find($project->owner_id);


        if ($responsibleUser) {
            // Уведомление для ответственного пользователя
            Notification::make()
                ->title(__('translate.you_have_a_new_project'))
                ->body(__("translate.you_are_responsible_for_project") . " " . $project->name)
                ->actions([
                    Action::make('view')
                        ->url(route('filament.admin.resources.projects.view', $project->id))
                        ->openUrlInNewTab()
                        ->button()
                        ->color('primary')
                ])
                ->sendToDatabase($responsibleUser);
        }
    }

    /**
     * Handle the Project "updated" event.
     */
    public function updated(Project $project): void
    {
        //
    }

    /**
     * Handle the Project "deleted" event.
     */
    public function deleted(Project $project): void
    {
        //
    }

    /**
     * Handle the Project "restored" event.
     */
    public function restored(Project $project): void
    {
        //
    }

    /**
     * Handle the Project "force deleted" event.
     */
    public function forceDeleted(Project $project): void
    {
        //
    }
}

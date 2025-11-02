<?php

namespace App\Observers;

use App\Models\Project;
use App\Models\ProjectUser;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;
class ProjectUserObserver
{
    /**
     * Handle the ProjectUser "created" event.
     */
    public function created(ProjectUser $projectUser): void
    {
        // Найти ответственного пользователя
        $project = Project::query()->find($projectUser->project_id);

        if ($project) {
            // Уведомление для ответственного пользователя
            Notification::make()
                ->title(__('translate.you_have_a_new_project'))
                ->body(__("translate.you_are_a_participant_in_project") . " " . $project->name)
                ->actions([
                    Action::make('view')
                        ->url(route('filament.admin.resources.projects.view', $project->id))
                        ->openUrlInNewTab()
                        ->button()
                        ->color('primary')
                ])
                ->sendToDatabase($projectUser);
        }
    }

    /**
     * Handle the ProjectUser "updated" event.
     */
    public function updated(ProjectUser $projectUser): void
    {
        //
    }

    /**
     * Handle the ProjectUser "deleted" event.
     */
    public function deleted(ProjectUser $projectUser): void
    {
        //
    }

    /**
     * Handle the ProjectUser "restored" event.
     */
    public function restored(ProjectUser $projectUser): void
    {
        //
    }

    /**
     * Handle the ProjectUser "force deleted" event.
     */
    public function forceDeleted(ProjectUser $projectUser): void
    {
        //
    }
}

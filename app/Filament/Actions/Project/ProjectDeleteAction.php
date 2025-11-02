<?php

namespace App\Filament\Actions\Project;

use App\Models\Project;
use Illuminate\Support\Facades\DB;

class ProjectDeleteAction
{
    public function run(Project $project): void
    {
        DB::transaction(function () use ($project) {
            $project->tickets()?->forceDelete();

            if ($board = $project->board) {
                $boardName = $board->name;

                $filePath = app_path("Filament/Pages/{$boardName}.php");

                if (file_exists($filePath)) {
                    unlink($filePath);
                }

                $board->delete();
            }

            $project->forceDelete();

        });
    }
}

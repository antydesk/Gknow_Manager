<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        //
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }


    public function updating(User $user): void
    {
        // Проверяем, изменилось ли поле avatar_url
        if ($user->isDirty('avatar_url')) {
            // Получаем старый URL аватара
            $oldAvatarUrl = $user->getOriginal('avatar_url');

            // Получаем название диска из конфигурации
            $disk = Config::get('filesystems.default', 'public'); // 'public' будет значением по умолчанию, если default не настроен

            // Удаляем старый аватар, если он существует
            if ($oldAvatarUrl && Storage::disk($disk)->exists($oldAvatarUrl)) {
                Storage::disk($disk)->delete($oldAvatarUrl);
            }
        }
    }
}

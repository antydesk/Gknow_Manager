<?php

namespace App\Services;

class MediaService
{
    public static function getIconOrPreview($media)
    {
        $mimeType = $media->mime_type;

        if (str_starts_with($mimeType, 'image/')) {
            // Вернуть миниатюру для изображения
            return [
                'type' => 'image',
                'url' => $media->getUrl('thumb'),
                'preview' => $media->getUrl(),
            ];
        }

        if (str_starts_with($mimeType, 'video/')) {
            // Вернуть URL для видео
            return [
                'type' => 'video',
                'url' => $media->getUrl(),
            ];
        }

        // Иконки для специфичных типов файлов
        $icons = [
            'application/pdf' => 'pdf-icon.svg',
            'application/msword' => 'word-icon.svg',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'word-icon.svg',
            'application/vnd.ms-excel' => 'excel-icon.svg',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'excel-icon.svg',
            'application/vnd.ms-powerpoint' => 'ppt-icon.svg',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'ppt-icon.svg',
            'text/plain' => 'txt-icon.svg',
            'audio/mpeg' => 'audio-icon.svg',
            'audio/wav' => 'audio-icon.svg',
        ];

        $icon = $icons[$mimeType] ?? 'default-file-icon.svg';

        return [
            'type' => 'file',
            'icon' => asset("storage/icons/$icon"),
            'url' => $media->getUrl(),
            'name' => $media->name,
        ];
    }
}

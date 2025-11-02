<style>
    .lb-close {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 30px;
        color: white;
        text-decoration: none;
        z-index: 1000;
        background: rgba(0, 0, 0, 0.7);
        padding: 5px 10px;
        border-radius: 50%;
        cursor: pointer;
    }

    .lb-close:hover {
        color: #ff4d4d;
        background: rgba(0, 0, 0, 0.9);
    }
</style>

<div class="w-full flex flex-col gap-5 p-4">
    <!-- Заголовок и основные метки -->
    <div class="flex items-center gap-2">
        <!-- Код задачи и проект -->
        <span class="flex items-center gap-1 text-sm text-primary-500 font-medium">
            <x-heroicon-o-ticket class="w-4 h-4"/>
            {{ $record->code }}
        </span>
        <span class="text-sm text-gray-400 font-light">|</span>
        <span class="flex items-center gap-1 text-sm text-gray-500">
            {{ $record->project->name }}
        </span>
    </div>

    <!-- Название задачи -->
    <span class="text-xl text-gray-700 font-bold">
        {{ $record->name }}
    </span>

    <!-- Метки статуса, приоритета и типа задачи -->
    <div class="flex items-center gap-2">
        <div class="px-2 py-1 rounded text-xs text-white" style="background-color: {{ $record->status->color }};">
            {{ $record->status->name }}
        </div>
        <div class="px-2 py-1 rounded text-xs text-white" style="background-color: {{ $record->priority->color }};">
            {{ $record->priority->name }}
        </div>
        <div class="flex items-center px-2 py-1 rounded text-xs text-white"
             style="background-color: {{ $record->type->color }};">
            <x-icon class="h-3 text-white" name="{{ $record->type->icon }}"/>
            <span class="ml-2">{{ $record->type->name }}</span>
        </div>
    </div>

    <!-- Раздел "Content" -->
    <div class="w-full flex flex-col gap-3 pt-4">
        <span class="text-gray-500 text-sm font-medium">{{ __('translate.Content') }}</span>
        <div class="text-gray-700 prose">
            {!! $record->content !!}
        </div>
    </div>

    <div class="w-full flex flex-col gap-5 p-4">
        <!-- Медиафайлы -->
        <div class="media-gallery grid grid-cols-3 gap-4">
            @if ($record->getMedia('ticket')->isNotEmpty())
                @foreach ($record->getMedia('ticket') as $media)
                    @php
                        $mediaData = \App\Services\MediaService::getIconOrPreview($media);
                    @endphp

                    @if ($mediaData['type'] === 'image')
                        <a href="{{ $mediaData['preview'] }}" target="_blank" data-lightbox="gallery" data-title="{{ $media->name }}">
                            <img src="{{ $mediaData['url'] }}" alt="{{ $media->name }}" class="rounded shadow hover:scale-105 transition-transform duration-300" />
                        </a>
                    @elseif ($mediaData['type'] === 'video')
                        <!-- Видео -->
                        <video controls class="rounded shadow">
                            <source src="{{ $mediaData['url'] }}" type="{{ $media->mime_type }}">
                            Ваш браузер не поддерживает воспроизведение видео.
                        </video>
                    @else
                        <!-- Другие файлы -->
                        <div class="flex flex-col items-center gap-2 p-4 bg-gray-100 rounded shadow">
                            <img src="{{ $mediaData['icon'] }}" alt="icon" class="h-8 w-8"/>
                            <a href="{{ $mediaData['url'] }}" target="_blank"
                               class="text-sm text-blue-500 underline hover:text-blue-700">
                                {{ $mediaData['name'] }}
                            </a>
                        </div>
                    @endif
                @endforeach
            @else
                <p>{{ __('translate.no_media') }}</p>
            @endif
        </div>
    </div>

</div>


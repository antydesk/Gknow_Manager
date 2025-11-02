<link rel="stylesheet" href="{{ asset('css/filament/custom.css') }}">
@php
    use Illuminate\Support\Str;
@endphp
<div
    id="{{ $record->getKey() }}"
    wire:click="recordClicked('{{ $record->getKey() }}', {{ @json_encode($record) }})"
    style="border-left: 8px solid {{ $record->priority->color }}; {{ $record->deleted_at ? 'background-color: #d3d3d3;' : '' }}"
    class="record rounded-lg px-4 py-2 cursor-grab font-medium text-gray-600 dark:text-gray-200 {{ $record->deleted_at ? 'bg-gray-300 dark:bg-gray-600' : 'bg-white dark:bg-gray-700' }}"
    @if($record->timestamps && now()->diffInSeconds($record->{$record::UPDATED_AT}) < 3)
        x-data
    x-init="
            $el.classList.add('animate-pulse-twice', 'bg-primary-100', 'dark:bg-primary-800')
            $el.classList.remove('bg-white', 'dark:bg-gray-700')
            setTimeout(() => {
                $el.classList.remove('bg-primary-100', 'dark:bg-primary-800')
                $el.classList.add('bg-white', 'dark:bg-gray-700')
            }, 3000)
        "
    @endif
>

    <div class="flex justify-between items-center" style="margin-bottom: 10px">

        <div style="display: flex; align-items: center;">
            <div class="text-xs font-semibold px-2 py-1 rounded-md">
                <x-dynamic-component :component="$record->type()->first()->icon" class="w-4 h-4 text-gray-500"/>
            </div>

            <span class="text-xs font-semibold px-2 py-1 rounded-md relative"
                  style="color: black; background-color: #F5F5F5; letter-spacing: 1px; font-family: monospace; margin-left: 5px;"
                  @click.stop="copyToClipboard('{{ $record->code }}')">
                {{ $record->code }}
                {{--                <!-- Tooltip -->--}}
                {{--                <span id="copyTooltip" class="hidden absolute mt-1 bg-gray-200  text-xs bg-black text-white rounded px-2 py-1 ">--}}
                {{--                    Copied!--}}
                {{--                </span>--}}
            </span>

            <!-- Priority -->
            <span class="text-xs font-semibold px-2 py-1 rounded-md"
                  style="color: {{ $record->priority->color }}; margin-left: 5px;">
        {{ $record->priority->name }}
    </span>
            @if ($record->deleted_at)
                <div class="text-xs font-semibold text-red-500 bg-red-100 rounded-md px-2 py-1 ">
                    Удалено
                </div>
            @endif
        </div>

        <div class="relative group w-8 h-8 rounded-full transition-all bg-gray-200 border-2 border-white">
            <img src="{{ $record->owner->getFilamentAvatarUrl() }}" alt="Avatar"
                 class="w-full h-full object-cover rounded-full">
            <!-- Тултип с именем пользователя -->
            <div
                class="absolute bottom-full mb-2 hidden group-hover:flex items-center justify-center bg-black text-white text-xs rounded px-2 py-1">
                {{ $record->owner->name ?? $record->owner->username}}
            </div>
        </div>

    </div>

    <!-- Ticket Code and Status -->
    <div class="flex justify-between items-center">


        <div class="flex items-center space-x-2">

            <!-- Ticket Code -->
            <div class="text-xs font-semibold text-gray-700">

                 <span class="text-xs font-semibold px-2 py-1 rounded-md"
                       style="font-weight: bold;color: #333; font-size: 1.2em; ">
              {{ $record->{static::$recordTitleAttribute} }}
            </span>
            </div>
        </div>

    </div>

    <p class="ellipsis text-xs text-gray-500 border-l-2 pl-2 mt-2 mb-2">
        {{ Str::limit($record->content, 300) }}
    </p>

    <div class="flex hover:-space-x-1 -space-x-3">
        @foreach($record['subscribers'] as $member)
            <div class="relative group w-8 h-8 rounded-full transition-all bg-gray-200 border-2 border-white">
                @if($member->getFilamentAvatarUrl())
                    <img src="{{ $member->getFilamentAvatarUrl() }}" alt="Avatar"
                         class="w-full h-full object-cover rounded-full">
                @else
                    <!-- Если аватар отсутствует, показать изображение по умолчанию -->
                    <img src="{{ asset('path/to/default-avatar.png') }}" alt="Default Avatar"
                         class="w-full h-full object-cover rounded-full">
                @endif
                <!-- Тултип с именем пользователя -->
                <div
                    class="absolute bottom-full mb-2 hidden group-hover:flex items-center justify-center bg-black text-white text-xs rounded px-2 py-1 whitespace-nowrap">
                    {{ $member->name }}
                </div>
            </div>
        @endforeach
    </div>

    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                const tooltip = document.getElementById('copyTooltip');
                tooltip.classList.remove('hidden'); // Show tooltip
                // setTimeout(() => {
                //     tooltip.classList.add('hidden'); // Hide tooltip after 2 seconds
                // }, 2000);
            }).catch(err => {
                console.error('Failed to copy: ', err);
            });
        }
    </script>

</div>

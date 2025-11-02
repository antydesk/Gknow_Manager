<div>
    <div class="mb-4">
        <strong>{{ __('translate.owner') }}</strong>
        <div class="flex items-center mt-2">
            @if($record->owner && $record->owner->getFilamentAvatarUrl())
                <img src="{{ $record->owner->getFilamentAvatarUrl() }}" alt="Owner Avatar" class="w-12 h-12 rounded-full mr-2">
            @endif
            <p>{{ $record->owner->name ?? 'N/A' }}</p>
        </div>
    </div>

    <div class="mb-4">
        <strong>{{__("translate.responsible")}}</strong>
        <div class="flex items-center mt-2">
            @if($record->responsible && $record->responsible->getFilamentAvatarUrl())
                <img src="{{ $record->responsible->getFilamentAvatarUrl() }}" alt="Responsible Avatar" class="w-12 h-12 rounded-full mr-2">
            @endif
            <p>{{ $record->responsible->name ?? 'N/A' }}</p>
        </div>
    </div>

    <div class="w-full flex flex-col gap-1 pt-3">
                <span class="text-gray-500 text-sm font-medium">
                    {{ __('translate.estimation_time') }}
                </span>
        <div class="w-full flex items-center gap-1 text-gray-500">
            @if($record->estimation)
                {{ $record->estimationForHumans }}
            @else
                -
            @endif
        </div>
    </div>

    <div class="w-full flex flex-col gap-1 pt-3">
                <span class="text-gray-500 text-sm font-medium">
                    {{ __('translate.total_time_logged') }}
                </span>
        @if($record->hours()->count())
            @if($record->estimation)
                <div class="flex justify-between mb-1">
                            <span class="text-base font-medium
                                         text-{{ $record->estimationProgress > 100 ? 'danger' : 'primary' }}-700
                                         dark:text-white">
                                {{ $record->totalLoggedHours }}
                            </span>
                    <span class="text-sm font-medium
                                         text-{{ $record->estimationProgress > 100 ? 'danger' : 'primary' }}-700
                                         dark:text-white">
                            {{ round($record->estimationProgress) }}%
                        </span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                    <div class="bg-{{ $record->estimationProgress > 100 ? 'danger' : 'primary' }}-600 h-2.5 rounded-full"
                         style="width: {{ $record->estimationProgress > 100 ? 100 : $record->estimationProgress }}%">
                    </div>
                </div>
            @else
                <div class="w-full flex items-center gap-1 text-gray-500">
                    {{ $record->totalLoggedHours }}
                </div>
            @endif
        @else
            -
        @endif
    </div>

    <div class="mt-4">
        <strong>{{__("translate.subscribers")}}</strong>
        <div class="flex -space-x-3 hover:space-x-1 transition-all duration-200 ease-in-out">
            @foreach($record->subscribers as $member)
                <div class="w-12 h-12 rounded-full transition-transform duration-200 ease-in-out transform hover:scale-110 bg-gray-200 border-2 border-white relative group">
                    @if($member->getFilamentAvatarUrl())
                        <img src="{{ $member->getFilamentAvatarUrl() }}" alt="Avatar"
                             class="w-12 h-12 object-cover rounded-full">
                    @else
                        <!-- Default avatar image if none exists -->
                        <img src="{{ asset('path/to/default-avatar.png') }}" alt="Default Avatar"
                             class="w-full h-full object-cover rounded-full">
                    @endif

                    <!-- Tooltip with subscriber name -->
                    <div class="absolute bottom-full mb-2 hidden group-hover:flex items-center justify-center bg-black text-white text-xs rounded px-2 py-1">
                        {{ $member->name }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-4">
        <strong>{{__("translate.created_at")}}</strong>
        <p>{{ $record->created_at->format('Y-m-d h:i A') ?? 'N/A' }}</p>
    </div>

    <div class="mt-4">
        <strong>{{__("translate.last_update")}}</strong>
        <p>{{ $record->updated_at->format('Y-m-d h:i A') ?? 'N/A' }}</p>
    </div>
</div>

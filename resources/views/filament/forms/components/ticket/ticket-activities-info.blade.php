<div class="w-full flex flex-col pt-5 max-h-96 overflow-y-auto">
    @if($activities->count())
        @foreach($activities->sortByDesc('created_at') as $activity)
            <div class="w-full flex flex-col gap-2
                 @if(!$loop->last) pb-5 mb-5 border-b border-gray-200 @endif">
                <span class="flex items-center gap-1 text-gray-500 text-sm">
                    <span class="font-medium flex items-center gap-1">
                       <img src="{{ $activity->user->getFilamentAvatarUrl() }}" alt="Owner Avatar" class="w-10 h-10 rounded-full mr-2">
                        {{ $activity->user->name }}
                    </span>
                    <span class="text-gray-400 px-2">|</span>
                    {{ $activity->created_at->format('Y-m-d g:i A') }}
                    ({{ $activity->created_at->diffForHumans() }})
                </span>
                <div class="w-full flex items-center gap-10">
                    <span class="text-gray-400">{{ $activity->oldStatus->name }}</span>
                    <x-heroicon-o-arrow-right class="w-6 h-6"/>
                    <span style="color: {{ $activity->newStatus->color }}">
                        {{ $activity->newStatus->name }}
                    </span>
                </div>
            </div>
        @endforeach
    @else
        <span class="text-gray-400 text-sm font-medium">
            {{ __('No activities yet!') }}
        </span>
    @endif
</div>

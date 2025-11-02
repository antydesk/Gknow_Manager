{{-- resources/views/filament/forms/components/ticket/ticket-time-log.blade.php --}}
<link rel="stylesheet" href="{{ asset('storage/style/ticket/time_log.css') }}">
<div class="time-log-container">
    <h3 class="time-log-title">Залогированное время</h3>
    <p class="time-log-total">Всего: {{ $record->totalLoggedHours }}</p>

    {{-- Если количество записей больше 10, добавляем класс для прокрутки --}}
    <ul class="time-log-list {{ $record->hours->count() > 10 ? 'scrollable' : '' }}">
        @foreach ($record->hours as $hour)
            <li class="time-log-item">
                <span class="time-log-duration">{{ $hour->forHumans }}</span>
                <span class="time-log-comment">{{ $hour->comment ?? 'Комментарий отсутствует' }}</span>
                <span class="time-log-user">(Пользователь: {{ $hour->user->name }})</span>
            </li>
        @endforeach
    </ul>
</div>

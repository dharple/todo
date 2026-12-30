<select name="{{ $selectName ?? 'priority' }}">
    @for ($priority = $priorityLevels['high']; $priority <= $priorityLevels['low']; $priority++)
        <option value="{{ $priority }}" @selected($priority == ($selectedPriority ?? $priorityLevels['normal']))>{{ $priority }}</option>
    @endfor
</select>

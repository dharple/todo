@php
    $selectedPriority = $selectedPriority ?? $priorityLevels['normal'];
    $selectedUrgency = \App\Renderer\DisplayHelper::getUrgencyLabel($selectedPriority);
@endphp
<select name="{{ $selectName ?? 'priority' }}" @isset($selectId) id="{{ $selectId }}" class="list-item" @endisset>
    @foreach (['high', 'normal', 'low'] as $level)
        @php
            $priority = $priorityLevels[$level];
            $label = \App\Renderer\DisplayHelper::getUrgencyLabel($priority);
            $selected = $label === $selectedUrgency;
        @endphp
        <option value="{{ $selected ? $selectedPriority : $priority }}" @selected($selected)>{{ $label }}</option>
    @endforeach
</select>

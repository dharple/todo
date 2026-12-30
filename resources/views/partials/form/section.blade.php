<select name="{{ $selectName ?? 'section' }}" autofocus>
    @foreach ($sections as $section)
        <option value="{{ $section->getId() }}" @selected($section->getId() == ($selectedSection ?? 0))>{{ $section->getName() }}@if ($section->getStatus() === 'Inactive') (Inactive)@endif</option>
    @endforeach
</select>

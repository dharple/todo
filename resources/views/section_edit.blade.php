@extends('layouts.app')

@section('title', 'Section Edit')

@section('body')
@include('partials.page.head', ['title' => 'Section Edit'])

<form method="POST">
    @csrf

    Add New:<br />
    <input type="text" name="add_name" value="{{ old('add_name') }}" />
    <input type="submit" name="submitButton" value="Add" />

    <br />
    <br />
    <hr />
    <br />

    Rename:<br />
    <select name="edit_section_id">
        <option value="">Choose...</option>
        @foreach ($sections as $section)
            <option value="{{ $section->getId() }}" @selected(old('edit_section_id') == $section->getId())>{{ $section->getName() }}</option>
        @endforeach
    </select>
    to
    <input type="text" name="edit_name" value="{{ old('edit_name') }}" />
    <input type="submit" name="submitButton" value="Rename" />

    <br />
    <br />
    <hr />
    <br />

    Change Status:<br />
    <select name="toggle_section_id">
        <option value="">Choose...</option>
        <option value="all" @selected(old('toggle_section_id') === 'all')>All</option>
        @foreach ($sections as $section)
            <option value="{{ $section->getId() }}" @selected(old('toggle_section_id') == $section->getId())>{{ $section->getName() }}@if ($section->getStatus() === 'Inactive') (Inactive)@endif</option>
        @endforeach
    </select>
    to
    <input type="submit" name="submitButton" value="Deactivate" />
    <input type="submit" name="submitButton" value="Activate" />

    <br />
    <br />
    <hr />
    <br />

</form>

@endsection

@extends('layouts.app')

@section('title', 'Item Bulk Add')

@section('body')
@include('partials.page.head', ['title' => 'Item Bulk Add'])

<form method="POST" action="{{ route('item_bulk_add') }}">
    @csrf

    Bulk Adding...<br /><br />

    Section:
    @include('partials.form.section', ['selectedSection' => old('section', $selectedSection)])
    <br />

    Priority:
    @include('partials.form.priority', ['selectedPriority' => old('priority', $selectedPriority)])
    <br />

    <table>
        <tr>
            <td>
                Tasks (newline separated):<br />
                <textarea name="tasks" cols=60 rows=15>{{ old('tasks') }}</textarea><br />
            </td>
        </tr>
    </table>

    <hr />

    <input type="submit" name="submitButton" value="Do It">
    <input type="submit" name="submitButton" value="Do It, Then Add Another">

</form>

@endsection

@extends('layouts.app')

@section('title', 'Urgency Editor')

@section('body')
@include('partials.page.head', ['title' => 'Urgency Editor'])

<form method="POST" action="{{ route('item_prioritize') }}">
    @csrf
    {!! $list !!}
    <br />
    <input type="submit" name="submitButton" value="Update" @if (!$hasItems) disabled @endif />
</form>
@endsection

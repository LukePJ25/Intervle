@extends('layouts.app')

@section('title', 'Intervle')

@section('content')

<div class="page-section">
    <p>Implement Game</p>
    @foreach ($events as $event)
        <p>{{ $event->description }}</p>
    @endforeach
</div>

@endsection

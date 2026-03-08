@extends('layouts.app')

@section('title', 'Intervle')

@section('content')

<div class="page-section">
    <hr>
    <div id="game-section">
        <span class="events-info">Earliest...</span>
        <div id="events-container">
            @foreach ($events as $event)
                <div  data-event="{{ $event->id }}" class="event-container">
                    <span>{{ $event->description }}</span>
                </div>
            @endforeach
        </div>
        <span class="events-info">Most recent...</span>
        <br>
        <button id="submit-order-button">Submit</button>
    </div>
    <hr>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Intervle')

@section('content')

<div class="page-section">
    <div id="events-container">
        @foreach ($events as $event)
            <div  data-event="{{ $event->id }}" class="event-container">
                <span>{{ $event->description }}</span>
            </div>
        @endforeach
    </div>
    <button id="submit-order-button">Submit</button>
</div>

@endsection

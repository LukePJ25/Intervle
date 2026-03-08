@extends('layouts.app')

@section('title', 'Intervle')

@section('content')

<div class="page-section">

    <select id="difficulty-selector">
        <option value="easy">Easy</option>
        <option value="medium">Medium</option>
        <option value="hard">Hard</option>
    </select>

    <div id="game-section">
        <span class="events-info">Earliest...</span>
        <div id="events-container">
            @foreach ($events as $event)
                <div  data-event="{{ $event->id }}" class="event-container">
                    <span class="event-description">{{ $event->description }}</span>
                    <div class="reorder-controls">
                        <span class="reorder-control reorder-up-btn">
                            <span class="control-text">/\</span>
                        </span>
                        <span class="reorder-control reorder-down-btn">
                            <span class="control-text">\/</span>
                        </span>
                    </div>
                </div>
            @endforeach
        </div>
        <span class="events-info">Most recent...</span>
        <br>
        <button id="submit-order-button">Submit</button>
        <span id="score-display" class="hidden"></span>
    </div>

</div>

@endsection

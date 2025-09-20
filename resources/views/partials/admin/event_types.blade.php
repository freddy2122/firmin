@extends('layouts.dashboard')

@section('title', 'Types d\'événements Calendly')

@section('content')
    <div class="p-6 bg-white rounded shadow">
        <h2 class="text-2xl font-semibold mb-4">Types d'événements Calendly</h2>

        @if($errors->any())
            <div class="mb-4 text-red-600">
                {{ $errors->first() }}
            </div>
        @endif

        @if(!empty($eventTypes))
            <ul>
                @foreach($eventTypes as $event)
                    <li class="mb-3 border-b pb-2">
                        <strong>{{ $event['name'] ?? 'Sans nom' }}</strong><br>
                        @php
                            // Extraire l'UUID depuis l'URI
                            $uuid = isset($event['uri']) ? basename($event['uri']) : 'Inconnu';
                        @endphp
                        
                        UUID : <code>{{ $uuid }}</code><br>

                        Durée : {{ $event['duration'] ?? 'N/A' }} minutes
                    </li>
                @endforeach
            </ul>
        @else
            <p>Aucun type d'événement trouvé.</p>
        @endif
    </div>
@endsection

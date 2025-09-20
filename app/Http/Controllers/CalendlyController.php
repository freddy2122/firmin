<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CalendlyController extends Controller
{
    protected $token;

    public function __construct()
    {
        // ⚠️ Remplace ici par TON VRAI TOKEN (à copier tel quel avec "Bearer ")
        $this->token = 'Bearer eyJraWQiOiIxY2UxZTEzNjE3ZGNmNzY2YjNjZWJjY2Y4ZGM1YmFmYThhNjVlNjg0MDIzZjdjMzJiZTgzNDliMjM4MDEzNWI0IiwidHlwIjoiUEFUIiwiYWxnIjoiRVMyNTYifQ.eyJpc3MiOiJodHRwczovL2F1dGguY2FsZW5kbHkuY29tIiwiaWF0IjoxNzU4MjcxNDM0LCJqdGkiOiI3N2ZjNWJiOC0xNDMwLTQxNjItYWFlYS05NmJlZGYyMzIwODMiLCJ1c2VyX3V1aWQiOiIwZTA5MTM1Yi0yYjFlLTQwNjYtYTViNS05ZjNhNmE0NWMyYWYifQ.8mhevUsO6ovPUWSCvo_epQIKM1lAqYrsBluZvELOJVusZSN76AlE5FO8L7Lj8G7s2iaTXRwuFwFTkPL4O8-eDA'; 
    }

    public function index()
    {
        if (!$this->token) {
            abort(500, 'Le token Calendly est manquant.');
        }

        // 1. Récupérer l'utilisateur
        $userResponse = Http::withHeaders([
            'Authorization' => $this->token
        ])->get('https://api.calendly.com/users/me');

        if ($userResponse->failed()) {
            Log::error('Erreur Calendly user:', $userResponse->json());
            abort(500, 'Impossible de récupérer l\'utilisateur Calendly.');
        }

        $userUri = $userResponse->json('resource.uri');

        if (!$userUri) {
            abort(500, 'URI utilisateur introuvable.');
        }

        // 2. Récupérer les types d'événements
        $eventTypesResponse = Http::withHeaders([
            'Authorization' => $this->token
        ])->get('https://api.calendly.com/event_types', [
            'user' => $userUri,
        ]);

        if ($eventTypesResponse->failed()) {
            Log::error('Erreur Calendly event_types:', $eventTypesResponse->json());
            abort(500, 'Impossible de récupérer les types d\'événements Calendly.');
        }

        $eventTypes = $eventTypesResponse->json('collection');

        return view('partials.admin.event_types', compact('eventTypes'));
    }
}

<?php

namespace App\Http\Controllers;
use App\Models\CoachingOffer;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class CoachingOfferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     
     
   public function index()
{
    $offers = CoachingOffer::all();

    $token = config('services.calendly.token'); // Assure-toi que le token est bien dans config/services.php

    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Content-Type' => 'application/json',
    ])->get('https://api.calendly.com/users/me');

    if (!$response->successful()) {
        abort(500, 'Erreur lors de la récupération de l\'utilisateur Calendly');
    }

    $userUri = $response->json('resource.uri');

    $eventTypesResponse = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Content-Type' => 'application/json',
    ])->get('https://api.calendly.com/event_types', [
        'user' => $userUri
    ]);

    $uuids = [];

    if ($eventTypesResponse->successful()) {
        $uuids = collect($eventTypesResponse->json('collection'))->map(function ($eventType) {
            return [
                'name' => $eventType['name'] ?? 'Sans nom',
                'uuid' => basename($eventType['uri']),
            ];
        })->toArray();
    }

    return view('partials.admin.types_coaching', compact('offers', 'uuids'));
}

    


    
    
    
    

public function getCalendlyEventTypes()
{
    $token = config('services.calendly.token');

    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $token,
        'Content-Type' => 'application/json',
    ])->get('https://api.calendly.com/event_types');

    if ($response->successful()) {
        $data = $response->json();

        $uuids = collect($data['collection'])->map(function ($eventType) {
            // L'UUID est dans la dernière partie de l'URL
            return [
                'name' => $eventType['name'] ?? 'Sans nom',
                'uuid' => basename($eventType['uri']),
            ];
        });

        return $uuids; // Tableau de ['name' => ..., 'uuid' => ...]
    } else {
        // En cas d'erreur, retourne null ou un message
        return null;
    }
}


public function store(Request $request)
{
    // Validation des données
    $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'required|string',
        'prix' => 'required|integer|min:0',
        'event_type_uuid' => 'required|string|max:255',
    ]);

    // Création de l'offre
    CoachingOffer::create([
        'titre' => $request->titre,
        'description' => $request->description,
        'prix' => $request->prix,
        'event_type_uuid' => $request->event_type_uuid,
    ]);

    return redirect()
        ->back()
        ->with('success', 'Offre de coaching ajoutée avec succès.');
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

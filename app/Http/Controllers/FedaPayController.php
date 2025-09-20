<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use FedaPay\FedaPay;
use FedaPay\Transaction;
use App\Models\CoachingOffer;
use App\Models\CoachingReservation;
use Exception;

class FedaPayController extends Controller
{
    // ... la fonction checkout() reste la même, pas besoin de la copier à nouveau ...
    public function checkout(Request $request)
    {
        // Validation des données du formulaire
        $data = $request->validate([
            'offre_id' => 'required|exists:coaching_offers,id',
            'prix' => 'required|numeric',
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'objectif' => 'required|string',
        ]);

        try {
            // Configuration de l'API FedaPay
            FedaPay::setApiKey(config('services.fedapay.secret_key'));
            FedaPay::setEnvironment(config('services.fedapay.mode'));

            // On retrouve l'offre pour obtenir le titre
            $offre = CoachingOffer::findOrFail($data['offre_id']);

            // Création de la transaction FedaPay
            $transaction = Transaction::create([
                'description' => 'Réservation coaching : ' . $offre->titre,
                'amount' => (int) $data['prix'],
                'currency' => ['iso' => 'XOF'],
                'customer' => [
                    'firstname' => $data['nom'],
                    'email' => $data['email'],
                ],
                'callback_url' => route('callback'),
                'metadata' => [
                    'db_coaching_offer_id' => $data['offre_id'],
                    'db_nom' => $data['nom'],
                    'db_email' => $data['email'],
                    'db_objectif' => $data['objectif'],
                    'reference' => Str::uuid()->toString(),
                ],
            ]);

            $paymentUrl = $transaction->generateToken()->url;
            return redirect($paymentUrl);

        } catch (Exception $e) {
            Log::error('Erreur lors de la création de la transaction FedaPay : ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors([
                'fedapay' => 'Une erreur est survenue lors de la création du paiement. Veuillez réessayer.'
            ])->withInput();
        }
    }


    public function callback(Request $request)
    {
        Log::info('--- Callback FedaPay ---', ['url' => $request->fullUrl()]);

        try {
            // *** LA NOUVELLE CORRECTION EST ICI ***
            // On utilise une méthode robuste pour trouver le chemin de base du projet.
            $caBundlePath = base_path('vendor/fedapay/fedapay-php/data/ca-certificates.crt');
            Log::info('Chemin du certificat CA trouvé : ' . $caBundlePath);
            \FedaPay\FedaPay::setCaBundlePath($caBundlePath);

            FedaPay::setApiKey(config('services.fedapay.secret_key'));
            FedaPay::setEnvironment(config('services.fedapay.mode'));

            $transactionId = $request->get('id');
            if (!$transactionId) {
                return redirect('/')->with('error', 'Transaction introuvable.');
            }

            $transaction = Transaction::retrieve($transactionId);

            if ($transaction && $transaction->status === 'approved') {
                $metadata = $transaction->metadata;
                Log::info('Metadata reçues de FedaPay: ', (array) $metadata);

                $exists = CoachingReservation::where('transaction_id', $transaction->id)->exists();
                if (!$exists) {
                    CoachingReservation::create([
                        'coaching_offer_id' => $metadata['db_coaching_offer_id'],
                        'nom' => $metadata['db_nom'],
                        'email' => $metadata['db_email'],
                        'objectif' => $metadata['db_objectif'],
                        'status' => 'payé',
                        'transaction_id' => $transaction->id,
                    ]);
                }

                return redirect('https://calendly.com/firmintovodounnon' );

            } else {
                return redirect('/')->with('error', 'Paiement non confirmé.');
            }

        } catch (Exception $e) {
            Log::error('!!! ERREUR CALLBACK FEDAPAY !!!', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect('/')->with('error', 'Une erreur technique est survenue lors de la vérification de votre paiement.');
        }
    }
    
    public function success($offreId)
    {
        return redirect('https://calendly.com/firmintovodounnon' );
    }
}

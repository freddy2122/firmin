<?php

namespace App\Http\Controllers;
use App\Models\Livre;
use FedaPay\FedaPay;
use FedaPay\Charge;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use FedaPay\Transaction;
use Illuminate\Support\Str;


class LivreController extends Controller
{
    public function index()
    {
        $livres = Livre::orderBy('created_at', 'desc')->get();
        return view('partials.admin.livres_index', compact('livres'));
    }
    
   public function store(Request $request)
{
    // Validation
    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'auteur' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'image' => 'nullable|image|max:5120',
        'is_gratuit' => 'required|boolean',
        'prix' => 'nullable|numeric|min:0',
        'prix_promo' => 'nullable|numeric|min:0',
        'pdf_gratuit' => 'nullable|file|mimes:pdf|max:5120',
        'pdf_payant' => 'nullable|file|mimes:pdf|max:5120',
    ]);

    // Upload image
    if ($request->hasFile('image')) {
        $filename = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('upload'), $filename);
        $validated['image'] = 'upload/' . $filename;
    }

    // Upload PDF gratuit si livre gratuit
    if ($request->is_gratuit && $request->hasFile('pdf_gratuit')) {
        $pdfName = time() . '_gratuit_' . $request->file('pdf_gratuit')->getClientOriginalName();
        $request->file('pdf_gratuit')->move(public_path('pdfs'), $pdfName);
        $validated['pdf_gratuit'] = 'pdfs/' . $pdfName;
    }

    // Upload PDF payant si non gratuit
    if (!$request->is_gratuit && $request->hasFile('pdf_payant')) {
        $pdfName = time() . '_payant_' . $request->file('pdf_payant')->getClientOriginalName();
        $request->file('pdf_payant')->move(public_path('pdfs'), $pdfName);
        $validated['pdf_payant'] = 'pdfs/' . $pdfName;
    }

    // Assurez-vous que si gratuit, le prix est 0
     if ($validated['is_gratuit']) {
        $validated['prix'] = 0;
        $validated['prix_promo'] = null;
    }

    Livre::create($validated);

    return redirect()->back()->with('success', 'Livre ajouté avec succès.');
}








public function acheter(Request $request, $id)
    {
        try {
            FedaPay::setApiKey(config('services.fedapay.secret_key'));
            FedaPay::setEnvironment(config('services.fedapay.mode'));

            $livre = Livre::findOrFail($id);

            
            Log::info('Création paiement FedaPay', ['amount' => $livre->prix]);
           
            $transaction = Transaction::create([
                'description' => 'Acheter  ' . $livre->titre,
                'amount' => intval($livre->prix_promo ?? $livre->prix),
                'currency' => ['iso' => 'XOF'],
                'callback_url' => route('fedapay.callback'),
                'return_url' => route('fedapay.success', $livre->id),
                'metadata' => [
                    'livre_id' => $livre->id,
                    'reference' => Str::uuid()->toString(),
                ],
            ]);

            $livre->update([
                'payment_reference' => $transaction->reference,
                'payment_id' => $transaction->id,
            ]);


            return redirect($transaction->payment_url);
        } catch (Exception $e) {
            Log::error('Erreur création paiement FedaPay: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withErrors(['fedapay' => 'Erreur lors de la création du paiement : ' . $e->getMessage()]);
        }
    }




 public function fedapayCallback(Request $request)
    {
        // IMPORTANT : Pour les webhooks, FedaPay envoie des requêtes POST avec des données spécifiques.
        // Vous devrez vérifier la signature pour vous assurer que la requête provient bien de FedaPay.
        // Ce code est simplifié, consultez la documentation FedaPay pour une gestion robuste des webhooks.

        $event = json_decode($request->getContent(), true);

        if ($event && isset($event['event']) && $event['event'] === 'transaction_state_changed') {
            $transactionId = $event['resource']['id'];
            $status = $event['resource']['status'];
            $reference = $event['resource']['reference']; // Référence de la transaction

            // Récupérer la transaction depuis FedaPay pour obtenir plus de détails
            FedaPay::setApiKey(config('services.fedapay.secret_key'));
            FedaPay::setEnvironment(config('services.fedapay.mode'));

            try {
                $transaction = \FedaPay\Transaction::retrieve($transactionId);

                if ($transaction->status === 'approved') {
                    // Le paiement a réussi
                    // Mettre à jour votre base de données : marquer le livre comme acheté pour l'utilisateur,
                    // donner accès au PDF, envoyer une confirmation par email, etc.
                    // Vous pouvez stocker l'ID de la transaction FedaPay dans votre DB pour le suivi.
                    // Par exemple :
                    // $user = auth()->user(); // Récupérer l'utilisateur actuel
                    // $livreId = $transaction->metadata['livre_id'] ?? null; // Si vous avez mis un metadata
                    // Si vous aviez associé l'ID du livre lors de la création de la transaction
                    // $achat = new Achat(['user_id' => $user->id, 'livre_id' => $livreId, 'fedapay_transaction_id' => $transactionId]);
                    // $achat->save();

                    // Logique pour débloquer le livre ou confirmer l'achat
                    \Log::info("Transaction FedaPay approuvée pour la référence: {$reference}");

                } elseif ($transaction->status === 'declined') {
                    // Le paiement a échoué
                    \Log::warning("Transaction FedaPay déclinée pour la référence: {$reference}");
                } elseif ($transaction->status === 'pending') {
                    // La transaction est toujours en attente
                    \Log::info("Transaction FedaPay en attente pour la référence: {$reference}");
                }
            } catch (\FedaPay\Exception\FedaPayException $e) {
                \Log::error("Erreur lors de la récupération de la transaction FedaPay: " . $e->getMessage());
            }
        }

        // FedaPay attend une réponse 200 OK pour confirmer la réception du webhook
        return response()->json(['status' => 'success']);
    }
    
    
    
    
     public function fedapaySuccess(Request $request)
    {
        // Vous pouvez récupérer l'ID de la transaction depuis l'URL si FedaPay l'ajoute
        // Exemple: /fedapay/success?transaction_id=...
        $transactionId = $request->get('transaction_id');

        // Normalement, la logique de mise à jour de votre DB doit être faite dans le `callback` (webhook)
        // car l'utilisateur peut fermer la page avant d'atteindre la page de succès.
        // Cette page est principalement pour informer l'utilisateur.

        // Si vous avez besoin de récupérer la transaction ici, assurez-vous de le faire
        // de manière sécurisée (vérifier le statut, ne pas juste faire confiance à l'URL).

        return view('partials.payment_success', [
            'message' => 'Votre achat a été effectué avec succès ! Merci pour votre confiance.',
            // Vous pouvez passer d'autres données comme le titre du livre acheté, etc.
        ]);
    }

    /**
     * Page affichée à l'utilisateur après une annulation de paiement.
     */
    public function fedapayCancel()
    {
        return view('partials.payment_cancel', [
            'message' => 'Le paiement a été annulé. Vous pouvez réessayer à tout moment.',
        ]);
    }
    







}

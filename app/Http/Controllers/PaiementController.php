<?php

namespace App\Http\Controllers;
use FedaPay\FedaPay;
use FedaPay\Transaction;
use Illuminate\Support\Facades\Mail;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
class PaiementController extends Controller
{

public function payer(Request $request, Livre $livre)
{
    \Log::info('Début du paiement pour livre ID : ' . $livre->id);

    try {
        FedaPay::setApiKey('sk_live_g_1tKurFk_SCLlSpgOzLaHv-');
        FedaPay::setEnvironment('live');

        $amount = $livre->prix_promo ?? $livre->prix;
        \Log::info('Montant calculé : ' . $amount);

        if (!$amount || $amount <= 0) {
            \Log::error('Montant invalide');
            return redirect()->back()->with('error', 'Montant invalide.');
        }

        $transaction = Transaction::create([
            'description' => 'Achat du livre : ' . $livre->titre,
            'amount' => (int) $amount,
            'currency' => ['iso' => 'XOF'],
            'callback_url' => route('fedapay.callback'),
            'customer' => [
                'firstname' => $request->input('firstname'),
                'lastname' => $request->input('lastname'),
                'email' => $request->input('email'),
                'phone_number' => [
                    'number' => $request->input('telephone'),
                    'country' => 'BJ',
                ],
            ],
            'metadata' => [
                'livre_id' => $livre->id,
            ],
        ]);

        \Log::info('Transaction créée : ' . json_encode($transaction));

        $redirectUrl = $transaction->payment_url;

        return redirect()->away($redirectUrl);

    } catch (\Exception $e) {
        \Log::error('Erreur lors du paiement : ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        return redirect()->back()->with('error', 'Erreur lors du paiement : ' . $e->getMessage());
    }
}




    public function success(Request $request)
    {
        \Log::info('Méthode success appelée : ' . json_encode($request->all()));
        $livre = Livre::findOrFail($request->livre_id);
        $email = $request->email;

        Mail::to($email)->send(new \App\Mail\LivreAchatMail($livre));

        return redirect()->back()->with('success', 'Paiement réussi. Le livre a été envoyé à votre email.');
    }

    public function handleCallback(Request $request)
{
    \Log::info('Callback reçu : ' . json_encode($request->all()));

    $data = $request->all();
    $metadata = $data['transaction']['metadata'] ?? null;

    if ($metadata && isset($metadata['livre_id'])) {
        $livre = Livre::find($metadata['livre_id']);
        if ($livre) {
            $email = $data['transaction']['customer']['email'] ?? null;
            if ($email) {
                Mail::to($email)->send(new \App\Mail\LivreAchatMail($livre));
            }
        }
    }

    return response()->json(['status' => 'ok']);
}

}
<?php

namespace App\Http\Controllers;
use App\Models\Livre;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function contact()
    {
        return view('partials.contact');
    }

    public function conference()
    {
        return view('partials.conference');
    }

    public function coaching()
    {
        $offres = \App\Models\CoachingOffer::all();
        return view('partials.coaching',compact('offres'));
    }



    public function formations()
    {
        return view('partials.formations');
    }

    public function livres()
    {
        $livres = Livre::orderBy('created_at', 'desc')->get();
        return view('partials.livres',compact('livres'));
    }

    public function poadcast()
    {
        return view('partials.poadcast');
    }

     public function detail_livres()
    {
        return view('partials.detail-livre');
    }
}

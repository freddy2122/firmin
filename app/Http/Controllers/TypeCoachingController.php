<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TypeCoachingController extends Controller
{
    public function index()
    {
        
        return view('partials.admin.types_coaching');
    }
}

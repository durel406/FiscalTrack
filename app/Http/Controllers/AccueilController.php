<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class AccueilController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'contribuable') {
            return view('accueil-role', [
                'isContribuable' => true,
                'destination' => route('contribuable.portal'),
            ]);
        }

        return view('accueil-role', [
            'isContribuable' => false,
            'destination' => route('dashboard'),
        ]);
    }
}
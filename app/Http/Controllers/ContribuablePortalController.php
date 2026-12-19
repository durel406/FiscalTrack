<?php

namespace App\Http\Controllers;

use App\AppNotification;
use App\Contribuable;
use App\Document;
use Illuminate\Support\Facades\Auth;

/**
 * Contrôleur du portail personnel réservé au rôle contribuable.
 */
class ContribuablePortalController extends Controller
{
    /** Charge les obligations, justificatifs actifs et alertes propres au contribuable connecté. */
    public function index()
    {
        $user = Auth::user();
        $contribuable = Contribuable::findOrFail($user->contribuable_id);

        return view('contribuables.portal', [
            'contribuable' => $contribuable,
            'obligations' => $contribuable->obligations()
                ->with(['trackedDocType', 'documents'])
                ->orderBy('date_limite')
                ->get()
                ->map(function ($obligation) {
                    return $obligation->toFront();
                }),
            'documents' => Document::with('contribuable')
                ->actifs()
                ->where('contribuable_id', $contribuable->id)
                ->latest()
                ->get()
                ->map(function ($document) {
                    return $document->toFront();
                }),
            'notifications' => AppNotification::where('user_id', $user->id)
                ->latest()
                ->limit(20)
                ->get(),
        ]);
    }
}

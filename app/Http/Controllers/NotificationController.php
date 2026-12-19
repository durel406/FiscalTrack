<?php

namespace App\Http\Controllers;

use App\AppNotification;
use App\Services\FiscalSuiviService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/**
 * Contrôleur des notifications in-app d'échéances et d'activité.
 */
class NotificationController extends Controller
{
    protected $suivi;

    /** Injecte le service de suivi fiscal. */
    public function __construct(FiscalSuiviService $suivi)
    {
        $this->middleware('auth');
        $this->suivi = $suivi;
    }

    /** Affiche la page des notifications. */
    public function index()
    {
        $data = DeclarationController::donneesSuivi();

        return view('notifications.index', $data);
    }

    /** Retourne les notifications accessibles en JSON. */
    public function listJson()
    {
        return response()->json([
            'notifications' => $this->suivi->listNotificationsForFront(),
        ]);
    }

    /** Marque une notification spécifique comme lue. */
    public function markRead($id)
    {
        $n = $this->accessibleNotifications()->findOrFail($id);
        $n->read_at = now();
        $n->save();

        return response()->json(['notification' => $n->toFront()]);
    }

    /** Marque toutes les notifications accessibles comme lues. */
    public function markAllRead()
    {
        $this->accessibleNotifications()->unread()->update(['read_at' => now()]);

        return response()->json([
            'notifications' => $this->suivi->listNotificationsForFront(),
        ]);
    }

    /** Restreint la requête aux notifications appartenant à l'utilisateur courant. */
    private function accessibleNotifications()
    {
        $user = Auth::user();

        return AppNotification::where(function ($query) use ($user) {
            $query->where('user_id', $user->id);
            if ($user->role !== 'contribuable') {
                $query->orWhereNull('user_id');
            }
        });
    }
}

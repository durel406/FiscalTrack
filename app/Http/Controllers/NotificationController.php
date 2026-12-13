<?php

namespace App\Http\Controllers;

use App\AppNotification;
use App\Services\FiscalSuiviService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    protected $suivi;

    public function __construct(FiscalSuiviService $suivi)
    {
        $this->middleware('auth');
        $this->suivi = $suivi;
    }

    public function index()
    {
        $data = DeclarationController::donneesSuivi();

        return view('notifications.index', $data);
    }

    public function listJson()
    {
        return response()->json([
            'notifications' => $this->suivi->listNotificationsForFront(),
        ]);
    }

    public function markRead($id)
    {
        $n = $this->accessibleNotifications()->findOrFail($id);
        $n->read_at = now();
        $n->save();

        return response()->json(['notification' => $n->toFront()]);
    }

    public function markAllRead()
    {
        $this->accessibleNotifications()->unread()->update(['read_at' => now()]);

        return response()->json([
            'notifications' => $this->suivi->listNotificationsForFront(),
        ]);
    }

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

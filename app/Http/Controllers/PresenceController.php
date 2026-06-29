<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presence;
use Illuminate\Support\Facades\Auth;

class PresenceController extends Controller
{
    // 🟢 ARRIVÉE (AUTO LOGIN)
    public function arrivee()
    {
        $user = Auth::user();

        $employe = $user->employe;

        if (!$employe) {
            return;
        }

        Presence::updateOrCreate(
            [
                'employe_id' => $employe->id,
                'date' => now()->toDateString()
            ],
            [
                'heure_arrivee' => now()
            ]
        );
    }

    // 🔴 DÉPART (BOUTON)
    public function depart()
    {
        $user = Auth::user();
        $employe = $user->employe;

        if (!$employe) {
            return back()->with('error', "Employé introuvable");
        }

        $presence = Presence::where('employe_id', $employe->id)
            ->where('date', now()->toDateString())
            ->first();

        if (!$presence) {
            return back()->with('error', "Aucune arrivée trouvée");
        }

        if ($presence->heure_depart) {
            return back()->with('error', "Déjà pointé");
        }

        $presence->update([
            'heure_depart' => now()
        ]);

        return back()->with('success', 'Départ enregistré');
    }

    // 📊 ADMIN
    public function index()
    {
        $presences = Presence::with('employe')
            ->orderBy('date', 'desc')
            ->get();

        return view('admin.presences', compact('presences'));
    }
}
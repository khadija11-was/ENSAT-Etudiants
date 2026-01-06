<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display dashboard for admin or student.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        if (($user->role ?? null) === 'admin') {
            $etudiants = Etudiant::all();
            return view('dashboard.admin', compact('user', 'etudiants'));
        }

        if (($user->role ?? null) === 'etudiant') {
            $user->loadMissing('etudiant');
            $etudiant = $user->etudiant;
            return view('dashboard.etudiant', compact('user', 'etudiant'));
        }

        abort(403);
    }
}

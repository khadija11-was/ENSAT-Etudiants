<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EtudiantController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $etudiants = Etudiant::all();
        return view('etudiants.index', compact('etudiants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('etudiants.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cne' => 'required|string|unique:etudiants,cne',
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'filiere' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
        ]);

        $etudiant = Etudiant::create($validated);

        return redirect()->route('etudiants.index')->with('success', 'Étudiant créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Etudiant $etudiant)
    {
        return view('etudiants.show', compact('etudiant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Etudiant $etudiant)
    {
        $users = User::all();
        return view('etudiants.edit', compact('etudiant', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Etudiant $etudiant)
    {
        $validated = $request->validate([
            'cne' => 'required|string|unique:etudiants,cne,' . $etudiant->id,
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'filiere' => 'nullable|string',
            'user_id' => 'required|exists:users,id',
        ]);

        $etudiant->update($validated);

        return redirect()->route('etudiants.index')->with('success', 'Étudiant mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Etudiant $etudiant)
    {
        $etudiant->delete();

        return redirect()->route('etudiants.index')->with('success', 'Étudiant supprimé.');
    }
}

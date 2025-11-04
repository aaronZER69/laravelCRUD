<?php
namespace App\Http\Controllers;

use App\Models\Partenaire;
use Illuminate\Http\Request;

class PartenaireController extends Controller
{
    public function index() {
        $partenaires = Partenaire::paginate(10);
        return view('partenaires.index', compact('partenaires'));
    }

    public function create() {
        return view('partenaires.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'nom_institution' => 'required|unique:partenaires|max:255',
            'type' => 'required',
            'convention_signee' => 'required|date',
            'partenariat_actif' => 'required|boolean',
            'city' => 'nullable|string|max:255',
        ]);

        Partenaire::create($validated);
        return redirect()->route('partenaires.index')->with('success', 'Partenaire ajouté avec succès.');
    }

    public function edit(Partenaire $partenaire) {
        return view('partenaires.edit', compact('partenaire'));
    }

    public function update(Request $request, Partenaire $partenaire) {
        $validated = $request->validate([
            'nom_institution' => 'required|max:255|unique:partenaires,nom_institution,' . $partenaire->id,
            'type' => 'required',
            'convention_signee' => 'required|date',
            'partenariat_actif' => 'required|boolean',
            'city' => 'nullable|string|max:255',
        ]);

        $partenaire->update($validated);
        return redirect()->route('partenaires.index')->with('success', 'Partenaire modifié avec succès.');
    }

    public function destroy(Partenaire $partenaire) {
        $partenaire->delete();
        return redirect()->route('partenaires.index')->with('success', 'Partenaire supprimé avec succès.');
    }
}

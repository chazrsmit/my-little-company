<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employe;

class GeneralController extends Controller
{
    public function home() {
        return view('home');
    }

    public function contact() {
        return view('contact');
    }

    public function equipe() {
        $equipe = Employe::all();
        return view('equipe', compact('equipe'));
    }

    public function produits() {
        return view('produits');
    }

    public function backend() {
        $equipe = Employe::all();
        $posteOptions = Employe::getPosteOptions();
        $roleOptions = Employe::getRoleOptions();
        return view('backend', compact('equipe', 'posteOptions', 'roleOptions'));
    }

    public function form() {
        $posteOptions = Employe::getPosteOptions();
        $roleOptions = Employe::getRoleOptions();
        return view('form', compact('posteOptions', 'roleOptions'));
    }

    public function backproduits() {
        return view('backproduits');
    }

    public function messages() {
        return view('messages');
    }

    public function store(Request $request) {
        $employe = new Employe();
        $employe->nom = $request->nom;
        $employe->prenom = $request->prenom;
        $employe->email = $request->email;
        $employe->phone = $request->phone;
        $employe->role = $request->role;
        $employe->poste = $request->poste;
        $employe->salaire = $request->salaire;
        $employe->save();
        return redirect()->route('backend')->with('success', 'employé ajouté avec succès!');
    }

    public function destroy($id) {
        $employe = Employe::where('id', $id)->delete();
        return redirect()->route('backend')->with('success', 'employé supprimé avec succès!');
    }

}

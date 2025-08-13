<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employe;
use App\Models\Produit;
use App\Models\Message;

class GeneralController extends Controller
{
    public function home() {
        $equipe = Employe::all();
        $produits = Produit::all();
        return view('home', compact('equipe', 'produits'));
    }

    public function contact() {
        return view('contact');
    }

    public function equipe() {
        $equipe = Employe::all();
        return view('equipe', compact('equipe'));
    }

    public function produits() {
        $produits = Produit::all();
        return view('produits', compact('produits'));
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
        $produits = Produit::all();
        return view('backproduits', compact('produits'));
    }

    public function messages() {
        $messages = Message::all();
        return view('messages', compact('messages'));
    }

    public function produitform() {
        return view('produitform');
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
    
    public function storeProduit(Request $request) {
        $produit = new Produit();
        $produit->nom = $request->nom;
        $produit->type = $request->type;
        $produit->descriptif = $request->descriptif;
        $produit->img = $request->img;
        $produit->prix = $request->prix;
        $produit->save();
        return redirect()->route('backproduits')->with('success', 'produit ajouté avec succès!');
    }
    
    public function storeMessage(Request $request) {
        $message = new Message();
        $message->nom = $request->nom;
        $message->prenom = $request->prenom;
        $message->phone = $request->phone;
        $message->email = $request->email;
        $message->sujet = $request->sujet;
        $message->message = $request->message;
        $message->save();
        return redirect()->route('contact')->with('success', 'message envoyé avec succès!');
    }

    public function destroy($id) {
        $employe = Employe::where('id', $id)->delete();
        return redirect()->route('backend')->with('success', 'employé supprimé avec succès!');
    }

    public function destroyProduit($id) {
        $produit = Produit::where('id', $id)->delete();
        return redirect()->route('backproduits')->with('success', 'Produit supprimé avec succès!');
    }

    public function destroyMessage($id) {
        $message = Message::where('id', $id)->delete();
        return redirect()->route('messages')->with('success', 'Message supprimé avec succès!');
    }

}

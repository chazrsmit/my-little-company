<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GeneralController extends Controller
{
    public function home() {
        return view('home');
    }

    public function contact() {
        return view('contact');
    }

    public function equipe() {
        return view('equipe');
    }

    public function produits() {
        return view('produits');
    }

    public function backend() {
        return view('backend');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Magasinpartenaire;
use Illuminate\Http\Request;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;

class MagasinPartenaireController extends Controller
{
    public function livraisonRevendeur(){
        $revendeurs = Magasinpartenaire::get();
        return view('commande-livraison-revendeur', [
            'revendeurs'=> $revendeurs 
        ]);
    }

    public function selectRevendeur(Request $request){
        $idMagasin = $request->input('idRevendeur');
        session(['idnommagasin' => $idMagasin]);
        session(['idmodelivraison' => 3]);
        $idClient = Auth::id();
        $client = Client::with('adresses')->findOrFail($idClient);
        return view("commande-adresse-facturation", ['client' => $client]);
    }
}

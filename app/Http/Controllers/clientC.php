<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chambre;
use App\Models\ChambreReservation;
use App\Models\Client;
use App\Models\Equipement;
use App\Models\EquipementHotel;
use App\Models\Hotel;
use App\Models\Photo;
use App\Models\Reservation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class clientC extends Controller
{
    public function connexionSaisir()
    {
        return view('connexionV');
    }

    public function connexionExecuter(REQUEST $request)
    {
        $client = Client::where('mail', $request->email)->first(); // Récupérer le client avec son email
        //var_dump($client); // Débuggage : Connaitre le contenu de la variable client
        // echo(Hash::check($request->password, $client->motpasse));
        // echo($request->password . " " . $client->motpasse);
        if ($client && Hash::check($request->password, $client->motpasse)) 
        {
            session(['client'=>$client]); // on ouvre un session client
            return view('indexV');
        }
        return view('connexionV')
        ->with('erreur', 'E-mail ou mot de passe incorrect')
        ->withInput($request->only('mail'));
    }

    public function deconnexion()
    {
        session(['client' => null]);
        return redirect('/');
    }

    public function voirReservations(Request $request)
    {
        // 1. On récupère l'objet client qu'on a stocké à la connexion
        $client = session('client');

        // 2. Si pas de client en session, on renvoie vers la page de connexion
        if (!$client) {
            return redirect('/connexion');
        }

        // 3. On récupère ses réservations en utilisant l'ID de l'objet
        $lesReservations = Reservation::where('client_id', $client->id)->get();

        // 4. On envoie à la vue
        return view('lesreservationsV', compact('lesReservations'));
    }
}

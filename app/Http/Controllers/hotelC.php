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
class hotelC extends Controller
{

    // Page d'accueil
    public function index()
    {
        return view('indexV');
    }


    // Fonction pour récupérer l'hotel choisie
    public function search(Request $request) // pour afficher les hotels dans le combobox
    {
       $enregAll = Hotel::all();
       if (isset($request))
          $unhotel = Hotel::where('id',$request->cbohotel)->first();
       else
          $unhotel = null;
        
       return view ('RechercherhotelV', ['enregAll'=>$enregAll,'unhotel'=>$unhotel]);
    }

    public function equipements() // parcourir les equipements de l'hotel choisi
    {  
        return $this->belongsToMany(Equipement::class); 
    } 

     public function photos() // parcourir les photos de l'hotel choisi
    {  
        return $this->hasMany(Photo::class); 
    }


    public function hotelall()
    {
        $lesHotels = Hotel::all();
        return view("hotelsallV", compact('lesHotels'));
    }

    // Affiche le formulaire de création de compte
    public function clientSaisir()
    {
        return view('formnewcompteV');
    }

    // Enregistre un nouveau client
    public function clientCreer(Request $request)
    {
        // Crée le client avec les valeurs du formulaire
        $client = new Client();
        $client->mail = $request->mail;
        $client->motpasse = Hash::make($request->password); // mot de passe haché
        $client->nom = $request->nom;
        $client->save();

        // Connecte le client en le mémorisant dans la session
        session([
            'client_nom' => $client->nom,
            'client_email' => $client->mail,
            'is_connected' => true
        ]);

        return redirect('/')->with('success', 'Bienvenue ! Votre compte a été créé.');
    }

    // Affiche la page de réservation (GET /reservation)
    public function reservationSaisir(Request $request)
    {
        // Réservé aux clients connectés
      //  echo(session('client'));
        if (!session('client')) {
            return redirect('/connexion')->with('success', 'Connectez-vous pour réserver.');
        }

        // Hôtels pour la liste déroulante
        $lesHotels = Hotel::all();

        // Vide tant qu'aucun hôtel n'est choisi
        $lesChambresDispos = [];

        // Un hôtel et des dates ont été choisis
        if ($request->hotel_id) {
            $hotel_id = $request->hotel_id;
            $deb = $request->datedebut;
            $fin = $request->datefin;

            // Chambres de l'hôtel qui ne sont pas déjà réservées sur la période
            $lesChambresDispos = Chambre::where('hotel_id', $hotel_id)
                ->whereNotIn('id', function ($query) use ($deb, $fin, $hotel_id) {
                    // Sous-requête : chambres occupées sur la période
                    $query->select('chambre_reservation.chambre_id')
                        ->from('reservations')
                        ->join('chambre_reservation', 'reservations.id', '=', 'chambre_reservation.reservation_id')
                        ->where('reservations.hotel_id', '=', $hotel_id)
                        ->where('reservations.datedebut', '<', $fin) // commence avant ma fin
                        ->where('reservations.datefin', '>', $deb);  // finit après mon début
                })
                ->get();
        }

        return view('reservationV', compact('lesHotels', 'lesChambresDispos'));
    }

    // Enregistre la réservation (POST /reservation)
    public function reservationCreer(Request $request)
    {
        // Client connecté, retrouvé grâce à son mail en session
        $client = Client::where('mail', session('client_email'))->first();

        // Crée la réservation
        $uneReservation = new Reservation();
        $uneReservation->client_id = $client->id;
        $uneReservation->hotel_id = $request->hotel_id;
        $uneReservation->datedebut = $request->datedebut;
        $uneReservation->datefin = $request->datefin;
        $uneReservation->save();

        // Récupère l'id généré par la base
        $lastid = DB::getPdo()->lastInsertId();
        $uneReservation->id = $lastid;

        // Chambres cochées dans le formulaire
        $chambre_ids = $request->input('chambre_ids');

        // Les relie à la réservation (table chambre_reservation)
        $uneReservation->chambres()->attach($chambre_ids);

        return redirect('/')->with('success', 'Votre réservation a été effectuée avec succès.');
    }


}

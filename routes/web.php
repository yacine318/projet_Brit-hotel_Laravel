<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\hotelC;
use App\Http\Controllers\clientC;

Route::get('/', [hotelC::class, 'index']); // Route pour la page principale

Route::get('/consulter', [hotelC::class, 'hotelall']); // Route pour le user story 1

Route::get('/rechercher', [hotelC::class, 'search'])->name('rechercher'); // Route pour le user story 2 : choix de l'hotel avec un combobox 



Route::get('/connexion', [clientC::class, 'connexionSaisir'])->name('connexion'); // Saisie de la connexion (user story 4)

Route::post('/connexion', [clientC::class, 'connexionExecuter']); // Exécution de la connexion

Route::get('/deconnexion', [clientC::class, 'deconnexion']); // déconnexion






// Création de compte : GET affiche le formulaire, POST enregistre le client
Route::get('/client', [hotelC::class, 'clientSaisir'])->name('client'); // formulaire d'inscription
Route::post('/client', [hotelC::class, 'clientCreer']); // création du client dans la base de données

// Réservation : GET affiche le formulaire, POST enregistre la réservation
Route::get('/reservation', [hotelC::class, 'reservationSaisir'])->name('reservation'); // saisie de la réservation 
Route::post('/reservation', [hotelC::class, 'reservationCreer']); // création de la réservation dans la base de données

// on affiche toutes les réservations du client connecté
Route::get('/lesreservations', [clientC::class, 'voirReservations']);


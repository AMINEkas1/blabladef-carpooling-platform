<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Commune;
use App\Models\BaseMilitaire;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use App\Http\Requests\UserRequest;

class RegisteredUserController extends Controller
{
    /**
     * Affiche le formulaire d'inscription.
     */
    public function create(): View
    {
        $communes = Commune::all();
        $basesMilitaires = BaseMilitaire::all();

        return view('auth.register', compact('communes', 'basesMilitaires'));
    }

    /**
     * Traite une demande d'inscription entrante.
     */
    public function store(UserRequest $request): RedirectResponse
    {
        // 1. Récupération des données validées (via UserRequest)
        $validated = $request->validated();
        Log::info('Tentative d\'inscription pour : ' . $validated['email']);

        // 2. Récupération de la Base Militaire
        $baseMilitaire = BaseMilitaire::where('nom_de_la_base', $validated['nom_de_la_base'])->first();

        // 3. Extraction du Nom et du Code Postal (Format attendu : "NOM (75000)")
        $nomCodeCommune = $validated['nom_code_commune'];
        $posParenthese = strpos($nomCodeCommune, ' (');
        $commune = null;

        if ($posParenthese !== false) {
            $nomCommune = substr($nomCodeCommune, 0, $posParenthese);
            // On récupère les 5 caractères après " ("
            $cpCommune = substr($nomCodeCommune, $posParenthese + 2, 5);

            // Recherche dans la table communes avec les colonnes créées lors de l'import
            $commune = Commune::where('nom', $nomCommune)
                              ->where('code_postal', $cpCommune)
                              ->first();
        }

        // 4. Sécurité : Vérification que les objets existent en base avant de créer l'user
        if (!$commune) {
            return back()->withErrors(['nom_code_commune' => 'La ville sélectionnée est introuvable.'])->withInput();
        }

        if (!$baseMilitaire) {
            return back()->withErrors(['nom_de_la_base' => 'La base militaire sélectionnée est introuvable.'])->withInput();
        }

        //

        // 5. Création de l'utilisateur
        $user = User::create([
            'name'                => $validated['name'],
            'firstname'           => $validated['firstname'],
            'email'               => $validated['email'],
            'nid'                 => $validated['nid'],
            'unite'               => $validated['unite'],
            'numero_de_poste'     => $validated['numero_de_poste'],
            'numero_de_telephone' => $validated['numero_de_telephone'],
            'password'            => Hash::make($validated['password']),
            'id_commune'          => $commune->id, // Utilise 'id' (clé primaire standard)
            'id_base_militaire'   => $baseMilitaire->id_base_militaire,
        ]);

        // 6. Déclenchement de l'événement de succès et connexion automatique
        event(new Registered($user));
        Auth::login($user);

        // Redirection vers le tableau de bord
        return redirect(route('dashboard', absolute: false));
    }
}

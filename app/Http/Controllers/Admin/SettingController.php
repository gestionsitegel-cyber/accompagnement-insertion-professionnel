<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    /**
     * Affiche la page des paramètres et le token global actuel.
     */
    public function index()
    {
        // Récupère la valeur du token global depuis la table settings
        $tokenSetting = DB::table('settings')->where('key', 'global_access_token')->first();
        
        $token = $tokenSetting ? $tokenSetting->value : '';

        return view('admin.settings.index', compact('token'));
    }

    /**
     * Met à jour le token global de la plateforme.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'global_access_token' => ['required', 'string', 'max:255'],
        ]);

        DB::table('settings')->updateOrInsert(
            ['key' => 'global_access_token'],
            [
                'value' => $validated['global_access_token'],
                'updated_at' => now(),
            ]
        );

        return back()->with('success', 'Le token d’accès global a été mis à jour avec succès.');
    }

    /**
     * Action utilitaire : Génère automatiquement un token aléatoire sécurisé.
     */
    public function generate()
    {
        $newToken = 'PLAT_'.strtoupper(Str::random(10));

        DB::table('settings')->updateOrInsert(
            ['key' => 'global_access_token'],
            [
                'value' => $newToken,
                'updated_at' => now(),
            ]
        );

        return back()->with('success', "Un nouveau token aléatoire a été généré : {$newToken}");
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminSettingsController extends Controller
{
    /**
     * Affiche la page des paramètres généraux.
     */
    public function index()
    {
        $globalToken = Setting::getVal('global_access_token');
        return view('admin.settings.index', compact('globalToken'));
    }

    /**
     * Met à jour le token global de la plateforme.
     */
    public function update(Request $request)
    {
        $request->validate([
            'global_access_token' => 'required|string|min:6',
        ]);

        Setting::updateOrCreate(
            ['key' => 'global_access_token'],
            ['value' => $request->global_access_token]
        );

        return back()->with('success', 'Le token d’accès global a été mis à jour avec succès.');
    }
}




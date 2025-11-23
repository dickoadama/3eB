<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function show(): View
    {
        // Pour l'instant, nous utilisons un membre de test
        // Dans une vraie application, ce serait l'utilisateur authentifié
        $user = [
            'name' => 'Administrateur',
            'email' => 'admin@3eb-association.fr',
            'role' => 'Administrateur',
            'member_since' => '2023-01-15',
            'last_login' => '2025-11-21 10:30:00',
            'theme_help' => 'active' // Paramètre Aides Theme
        ];
        
        // Déterminer l'avatar à afficher
        $customAvatarPath = 'storage/avatars/administrateur.png';
        if (file_exists(public_path($customAvatarPath))) {
            $user['avatar'] = asset($customAvatarPath);
        } else {
            $user['avatar'] = asset('storage/avatars/default.png');
        }
        
        return view('profile.show', compact('user'));
    }
    
    public function edit(): View
    {
        // Pour l'instant, nous utilisons un membre de test
        $user = [
            'name' => 'Administrateur',
            'email' => 'admin@3eb-association.fr',
            'phone' => '+33 1 23 45 67 89',
            'address' => '123 Rue de l\'Association',
            'city' => 'Paris',
            'postal_code' => '75001',
            'theme_help' => 'active' // Paramètre Aides Theme
        ];
        
        // Déterminer l'avatar à afficher
        $customAvatarPath = 'storage/avatars/administrateur.png';
        if (file_exists(public_path($customAvatarPath))) {
            $user['avatar'] = asset($customAvatarPath);
        } else {
            $user['avatar'] = asset('storage/avatars/default.png');
        }
        
        return view('profile.edit', compact('user'));
    }
    
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
            'theme_help' => 'nullable|string|in:active,inactive', // Validation du paramètre Aides Theme
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // Validation de l'image (max 2Mo)
        ]);
        
        // Gérer le téléchargement de la photo de profil
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $filename = 'administrateur.' . $avatar->getClientOriginalExtension();
            $avatar->storeAs('public/avatars', $filename);
        }
        
        // Dans une vraie application, nous mettrions à jour l'utilisateur authentifié
        
        return redirect()->route('profile.show')
            ->with('success', 'Profil mis à jour avec succès.');
    }
}
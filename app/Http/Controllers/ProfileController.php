<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profil.edit', ['user' => Auth::user()->load('etudiant')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user()->load('etudiant');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
                Rule::unique('etudiants', 'email')->ignore($user->etudiant?->id),
            ],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        if ($user->etudiant) {
            $user->etudiant->update(['email' => $validated['email']]);
        }

        return back()->with('success', 'Profil mis à jour.');
    }
}

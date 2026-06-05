<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategorieController extends Controller
{
    public function index(): View
    {
        $this->ensureAdmin();

        $categories = Categorie::withCount('livres')
            ->orderBy('libelle')
            ->paginate(15);

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'libelle' => ['required', 'string', 'max:100', 'unique:categories,libelle'],
        ]);

        Categorie::create($validated);

        return back()->with('success', 'Catégorie ajoutée.');
    }

    public function update(Request $request, Categorie $category): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'libelle' => ['required', 'string', 'max:100', Rule::unique('categories', 'libelle')->ignore($category)],
        ]);

        $category->update($validated);

        return back()->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Categorie $category): RedirectResponse
    {
        $this->ensureAdmin();

        if ($category->livres()->exists()) {
            return back()->with('error', 'Cette catégorie contient des livres et ne peut pas être supprimée.');
        }

        $category->delete();

        return back()->with('success', 'Catégorie supprimée.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
    }
}

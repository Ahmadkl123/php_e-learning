<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->string('role')->trim()->value()) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'role'));
    }

    public function updateRole(User $user, Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:admin,formateur,apprenant'],
        ]);

        $user->update($data);

        return back()->with('success', "Rôle de {$user->name} mis à jour.");
    }

    public function destroy(User $user, Request $request): RedirectResponse
    {
        abort_if($user->id === $request->user()->id, 400, 'Vous ne pouvez pas vous supprimer vous-même.');

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé.');
    }
}

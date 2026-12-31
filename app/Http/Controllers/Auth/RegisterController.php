<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * The application has a single owner: registration closes once the account exists.
 */
class RegisterController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (User::query()->exists()) {
            return redirect()->route('login');
        }

        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if(User::query()->exists(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], attributes: ['name' => 'prénom', 'email' => 'adresse e-mail', 'password' => 'mot de passe']);

        Auth::login(User::query()->create($validated));
        $request->session()->regenerate();

        return redirect()->route('calendar')->with('status', 'Votre compte est créé, vous êtes connecté.');
    }
}

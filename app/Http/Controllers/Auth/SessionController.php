<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(): RedirectResponse
    {
        $validatedData = request()->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $validatedData['email'])->first();

        if(!Auth::attempt($validatedData)) {
            throw ValidationException::withMessages([
                'email' => "Invalid Credentials"
            ]);
        }

        Auth::login($user, isset(request()->remember));

        return redirect('/')
            ->with("message", [
                "type" => "success",
                "text" => "Welcome back, {$user->name}"
            ]);

    }

    public function destroy(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    }
}

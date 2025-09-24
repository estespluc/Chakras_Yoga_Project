<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UsuarioController extends Controller
{
    
    public function show()
    {
        $user = auth()->user();
        return view('usersShowProfile', compact('user'));
    }

    
    public function edit()
    {
        $user = Auth::user();
        return view('usersEditProfile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
        ];

        // Validar contraseña solo si fue enviada
        if ($request->filled('password')) {
            $rules['password'] = ['confirmed', Password::defaults()];
        }

        $validated = $request->validate($rules);

        // Si se envió una nueva contraseña, hashearla
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        try {
            $user->update($validated);
            return redirect()->route('usuario.perfil.show')->with('success', __('toast.SuccessProfileUpdateMessage'));
        
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error',  __('toast.ErrorProfileUpdateMessage'));
        }

    }
}


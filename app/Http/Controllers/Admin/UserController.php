<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\confirm;

class UserController extends Controller
{
    //
    public function create()
    {
        return view('adminDashboardUsersCreate');
    }

    public function store(Request $request)
    {
        //dd($request);
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255','unique:'.User::class],
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        try {
            // Crear el usuario
            $userCreated=User::create($validated);
            //return json_decode($userCreated);

            //Redireccionar si hay éxito
                return redirect()->route('admin.dashboard')->with('success', __('toast.SuccessUserMessage', ['username' => $validated['name']]));
           
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->with('error',  __('toast.ErrorUserMessage', ['username' => $validated['name']]));
            }
    }

    public function edit(User $user)
    {
        return view('adminDashboardUsersEdit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Definir reglas base
        $rules = [
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'user'])],
        ];
        
        // Solo validar contraseña si se ha enviado
        if ($request->filled('password')) {
            $rules['password'] = ['confirmed', Password::defaults()];
        }
        
        $validated = $request->validate($rules);
        
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        try {
            $user->update($validated);
            return redirect()->route('admin.dashboard')->with('success', __('toast.SuccessUserUpdateMessage', ['username' => $user->username]));

            } catch (\Exception $e) {
                return redirect()->back()->withInput()->with('error',  __('toast.ErrorUserUpdateMessage', ['username' => $user->username]));
            }

    }

    public function destroy(User $user)
    {
        try {
            $user->delete();
            return redirect()->route('admin.dashboard')->with('success', __('toast.SuccessUserDeleteMessage', ['username' => $user->username]));

        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error',  __('toast.ErrorUserDeleteMessage', ['username' => $user->username]));
        }

    }
}

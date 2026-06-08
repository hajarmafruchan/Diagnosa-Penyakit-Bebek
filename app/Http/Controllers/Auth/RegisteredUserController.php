<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|alpha_num|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'username' => $request->username,
                'password' => Hash::make($request->password),
            ]);

            // Assign Pengguna role by name instead of hard-coded ID
            $penggunaRole = Role::where('name', 'Pengguna')->first();
            if ($penggunaRole) {
                $user->assignRole($penggunaRole);
            } else {
                // If Pengguna role doesn't exist, create it
                $penggunaRole = Role::create(['name' => 'Pengguna']);
                $user->assignRole($penggunaRole);
            }

            event(new Registered($user));

            Auth::login($user);

            return redirect(RouteServiceProvider::DIAGNOSA);
        } catch (\Exception $e) {
            \Log::error('Registration error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat registrasi. Silakan coba lagi.']);
        }
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\model\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facedes\Auth;
use Illuminate\Support\Facedes\Validator;

class AuthController extends Controller
{
    //Registro
    public function register(Request $request){
        $validator => Validator::make($request->all() [
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:user',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), //En aca encriptamso los datos
        ]);

        return response()->json([
            'message' => 'Usuario registrdo con existo',
            'user' => $user
        ], 201);
    }


    //Login

    public function login(Request $request) {
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        $user = Auth::user();
        // Creamos un token de acceso
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Bienvenido ' . $user->name,
            'access_token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    // Socialite: Redirigir a Google
    public function redirectToGoogle() {
        return Socialite::driver('google')->redirect();
    }

    // Socialite: Callback de Google
    public function handleGoogleCallback() {
        $googleUser = Socialite::driver('google')->user();
        
        $user = User::updateOrCreate([
            'email' => $googleUser->email,
        ], [
            'name' => $googleUser->name,
            'google_id' => $googleUser->id,
            'password' => bcrypt(str_random(16)) // Password aleatorio
        ]);

        Auth::login($user);
        return redirect('/dashboard');
    }
}

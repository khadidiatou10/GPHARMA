<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function verification(){

    //si l'utilisateur est déja connecter , rediriger vers la dashboard
    if(Auth::check()){
        return redirect()->route('dashboard');
    }
    return view ('auth.login');
}
public function login (Request $request)
{
$request->validate([
    'email'     =>'required|email',
    'password'   => 'required|min:6',
   ],[
    'email.required'      =>'L\'email est obligatoire.',
    'email.email'         =>  'L\'email doit etre une adresse valide.',
    'password.required'   => 'Le mot de passe est obligatoire.',
    'password.min'        => 'Le mot de passe doit contenir au moins 6 caracteres.'
   ]);

   //récupérer les identifiants 
   $credentials= $request->only('email','password');
   $remember =$request->boolean('remember');
//tentative de connexion
   if (Auth::attempt($credentials,$remember)){
    $request->session()->regenerate();
    return redirect()->intended(route('dashboard'))
    ->with('success','Bienvenue' .Auth::user()->name .'!');
   }

   //echec de la connexion
   return back()
   ->withInput($request->only('email'))
   ->withErrors([
    'email'      => 'ces identifiants ne correspondent à aucun compte.'
   ]);
}
public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')
    ->with('success','Vous etez déconnecté avec succées.');
}
}
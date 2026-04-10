<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function signupForm()
    {
        return 'toma esse formulario';
    }
    public function signup(Request $request) 
    {
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max_digits:255',
            'sobrenome' => 'required|string|max_digits:255',
            'email' => 'required|email|max_digits:255',
            'senha' => 'required|string|max:255',
        ]);
        if ($validator->failed()) {
            $fails = $validator->failedRules();
            return '';
        }
        User::create([
            'nome' => $request->nome,
            'sobrenome' => $request->sobrenome,
            'email' => $request->email,
            'senha' => Hash::make($request->senha),
        ]);
        return 'usuario criado com sucesso';

    }
    public function signinForm()
    {
        return 'toma esse formulario';
    }
    public function signin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max_digits:255',
            'senha' => 'required|string|max_digits:255'
        ]);
        if ($validator->failed()) {
            $fails = $validator->failedRules();
            return 'login falhou';
        }
        if (Auth::attempt($validator)) {
            return 'login bem sucedido';
        }
        

    }
    public function showProfile()
    {
        $user = Auth::user();
        return $user;
    }
}

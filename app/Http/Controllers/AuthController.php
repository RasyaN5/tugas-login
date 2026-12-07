<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(){
        return view('auth.login');
    }
    public function login(LoginRequest $r){
        $r->validated();
       $data = $r->validated();

        if(Auth::attempt($data)){
            $r->session()->regenerate();
            $user = Auth::user();
            if($user->role == 'seller'){
                return view('auth.seller');
            }elseif($user->role == 'buyer'){
            return view('auth.buyer');
    }
    }}
    public function logout(){

    }

}

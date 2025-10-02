<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Authcontroller extends Controller
{
    public function signup(Request $request){
        $request->validate([
            "email"=> "required|email",
            "password"=> "required|min:6|max:30|confirmed",
            "name"=> "required|string|max:255"
        ]);

        $user = new User();
        $user->email = $request->email;
        $user->name = $request->name;
        $user->password = bcrypt($request->password);
        $user->save();

        $cart = new Cart();
        $cart->user_id = $user->id;
        $cart->save();

        return response()->json(['success'=>"Sign Up Successfully"],201);
    }

    public function login(Request $request){
        $request->validate([
            "email"=> "required|email",
            "password"=> "required|min:6|max:30"
        ]);

        $credentials = $request->only('email','password');

        if(Auth::attempt($credentials)){
            return response()->json(['success'=>'Login Successfully'],200);
        }

        return response()->json(['error'=>'Password or Email invalid'], 401);
    }
}

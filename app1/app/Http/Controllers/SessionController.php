<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\UserProcessModel;

class SessionController extends Controller
{
    function login(Request $req)
    {
        $email = $req->email;
        $password = $req->password;

        $user = UserProcessModel::where('email',$email)
                                ->where('password',$password)
                                ->get();
        if($user->isNotEmpty())
        {
            // percestance session
            $req->session()->put('user',$user[0]);
            return redirect('/userlogin');
        }
        else
        {    // flash session concept (show only one after reload goes)
            return redirect('/userlogin')->with('report','Invalid email and password');
        }
    }



    function logout(Request $request)
    {
        $request->session()->forget('user');   // remove user
        $request->session()->flush();          // clear all sessions (optional)

    return redirect('/userlogin')->with('report', 'You are successfully logged out...');
    }
}

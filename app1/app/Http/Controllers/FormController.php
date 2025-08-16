<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\UserProcessModel;

class FormController extends Controller
{
    function processData(Request $req)
    {
        $email =  $req->email;
        $name  =  $req->name;

        $tbl = new UserProcessModel;
        $tbl->name = $name;
        $tbl->email = $email;
        $tbl->save();

        return redirect('/login')->with('msg','Data Successfully Inserted....');
    }
}

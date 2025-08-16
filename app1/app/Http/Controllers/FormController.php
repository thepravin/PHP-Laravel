<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    function processData(Request $req)
    {
        echo "Email -> $req->email <br> Password -> $req->password";
    }
}

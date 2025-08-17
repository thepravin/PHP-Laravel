<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ApiModel;

class ApiController extends Controller
{
    function  getData (Request $req)
    {
            return ApiModel::all();
    }
}

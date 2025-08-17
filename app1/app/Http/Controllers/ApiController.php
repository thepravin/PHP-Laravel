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

    function setData(Request $req)
    {
        $tbl = new ApiModel;

        $tbl->name = $req->name;
        $tbl->email = $req->email;
        $tbl->password = $req->password;

        $tbl->save();

        $data = [
            'status'=>200,
            'msg'=>"Data inserted Successfully"
        ];

        return response()->json($data, 200);
    }
}

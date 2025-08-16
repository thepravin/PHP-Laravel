<?php

use Illuminate\Support\Facades\Route;

// controllers
use App\Http\Controllers\MyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


// Route::view('home','homepage'); 
// OR

Route::get('homeroute', function(){
    return view('homepage');
});


Route::get('mycontroller', [MyController::class,'print']);


Route::get('/userage/{age}', function($age){
        if($age < 30){
            echo "Welcom to Portal. Your age is $age";
        }else{
            echo "Your are not allowed.";
        }
});


//--------- optional routing (not show 404 page)
Route::get('/username/{name?}', function($name = "default"){
    echo "Your name is <b>$name</b>";
});

//------------- rugular expression validation (only letters no num) otherwise(404 show)
Route::get('/usernameonlyletters/{name}', function($name){
    echo "Your name is <b>$name</b>";
})->where('name','[A-Za-z]+'); // or '[0-9]+'

Route::get('/validation/name/{name}/age/{age}', function($name,$age){
    echo "Your name is <b>$name</b> and age is <b>$age</b>";
})->where(['name'=>'[A-Za-z]+', 'age'=>'[0-9]+'] ); 

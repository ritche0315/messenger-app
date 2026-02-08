<!-- </?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
}); -->


<?php 

use App\Http\Controllers\MessageController; // Huwag kalimutan i-import ito sa taas
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Ito ang route na tatawagin natin mamaya
Route::post('/send-message', [MessageController::class, 'sendMessage']);


?>
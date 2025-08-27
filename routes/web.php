<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view("welcome");
});

Route::get("/rayat", function(){
    return "Rj Rayat";
});

Route::get("/getusername/{name}", [UserController::class,'getUserName']);
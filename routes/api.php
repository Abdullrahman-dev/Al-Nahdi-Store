<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\Authcontroller;
use App\Http\Controllers\api\Appcontroller;

// Sign Up and Log In :

Route::post("/register", [Authcontroller::class, "signup"]);
Route::post("/login", [Authcontroller::class, "login"]);

// System : 

Route::post("/add/products", [Appcontroller::class, "addProducts"]);
Route::post("/add/review", [Appcontroller::class,"addReview"]);
Route::post("/add/location", [Appcontroller::class,"addLocation"]);
Route::post("/add/items-to-cart", [Appcontroller::class,"addCartItems"]);
Route::post("/add/payment", [Appcontroller::class,"addPayment"]);
Route::post("/add/order", [Appcontroller::class,"addOrder"]);

// Show ruslets : 

Route::get("/show/user/{id}", [Appcontroller::class,"showUserOrder"]);
Route::get("/show/all", [Appcontroller::class,"showAll"]);

// Calclaute Total Price For A Cart : 

Route::get("/cul/cart/{id}", [Appcontroller::class,"calculateTotalPrice"]);
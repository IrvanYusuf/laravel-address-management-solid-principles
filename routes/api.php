<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


// auth routes
Route::post("/auth/register", [AuthController::class, "register"]);
Route::post("/auth/login", [AuthController::class, "login"]);

Route::middleware("auth")->group(function () {
    // auth routes
    Route::get("/auth/me", [AuthController::class, "me"]);
    Route::post("/auth/logout", [AuthController::class, "logout"]);

    // user routes
    Route::patch("/users/{id}", [UserController::class, "update"]);
    Route::delete("/users/{id}", [UserController::class, "destroy"]);


    // contact routes
    Route::get("/contacts", [ContactController::class, "index"]);
    Route::post("/contacts", [ContactController::class, "store"]);
    Route::get("/contacts/{id}", [ContactController::class, "show"]);
    Route::patch("/contacts/{id}", [ContactController::class, "update"]);
    Route::delete("/contacts/{id}", [ContactController::class, "destroy"]);


    // address routes
    Route::get("/addresses/{contactId}", [AddressController::class, "index"]);
    Route::get("/addresses/{addressId}/detail", [AddressController::class, "show"]);
    Route::post("/addresses", [AddressController::class, "store"]);
    Route::patch("/addresses/{addressId}", [AddressController::class, "update"]);
    Route::delete("/addresses/{addressId}", [AddressController::class, "destroy"]);
});

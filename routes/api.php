<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

// Rota que consome a API externa do Rick and Morty
Route::get('/characters', function() {
    $response = Http::get('https://rickandmortyapi.com/api/character');
    return $response->json();
});
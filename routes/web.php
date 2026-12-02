<?php

use Illuminate\Support\Facades\Route;

/*
| Páginas web públicas (sin prefijo /api).
|
| La política de privacidad debe poder abrirse sin la app ni una sesión,
| porque Google Play exige su URL en la ficha de la aplicación.
*/

Route::view('/privacidad', 'privacy-policy');

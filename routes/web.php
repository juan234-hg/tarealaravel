<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/cursos', function () {

    $cursos = [
        'Laravel',
        'PHP',
        'MYSQL',
        'HTML',
        'CSS',
    ];

    return view('cursos', compact('cursos'));
});


Route::get('/acerca', function () {
    return view('acerca');
});

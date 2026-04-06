<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about.about', ["name" => "shishir"]);
});

Route::get('/contact', function () {
    return view('contact.contact');
});

Route::get('/name', function () {

    $names = [
        ["nam" => "shishir", "id" => 1],
        ["nam" => "mohan", "id" => 2],
        ["nam" => "shishir", "id" => 3]
    ];

    return view('name.name', ['names' => $names ]);
});

Route::get('/name/{id}', function ($id) {

    $names = [
        ["nam" => "shishir", "gender" => "male", "id" => 1],
        ["nam" => "mohan", "gender" => "male", "id" => 2],
        ["nam" => "shishir", "gender" => "male", "id" => 3]
    ];

    return view('name.namedetail', ['men' => $names[$id - 1] ]);
});



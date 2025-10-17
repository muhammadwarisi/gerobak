<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $breadcrumbs = [
        ['label' => 'Attex', 'url' => '#'],
        ['label' => 'Menu', 'url' => '#'],
        ['label' => 'Dashboard', 'url' => '#'],
    ];
    return view('pages.dashboard',['breadcrumbs' => $breadcrumbs]);
})->name('dashboard');
Route::get('/form-elements', function () {
    $breadcrumbs = [
        ['label' => 'Attex', 'url' => '#'],
        ['label' => 'Forms', 'url' => '#'],
        ['label' => 'Form Elements', 'url' => '#'],
    ];
    return view('pages.form.index',['breadcrumbs' => $breadcrumbs]);
})->name('form-elements');
Route::get('/datatables', function () {
    $breadcrumbs = [
        ['label' => 'Attex', 'url' => '#'],
        ['label' => 'Tables', 'url' => '#'],
        ['label' => 'DataTables', 'url' => '#'],
    ];
    return view('pages.datatables.index',['breadcrumbs' => $breadcrumbs]);
})->name('datatables');
Route::get('auth/login', function () {
    return view('pages.auth.login');
})->name('login');
Route::get('auth/register', function () {
    return view('pages.auth.register');
})->name('register');

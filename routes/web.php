<?php

use App\Routes\Route;
use App\Controllers\HomeController;
use App\Controllers\etudiantController;

Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index');


Route::get('/etudiant', 'EtudiantController@index');
Route::get('/formateur', 'FormateurController@index');
Route::get('/cours', 'CoursController@index');
Route::get('/inscription', 'InscriptionController@index');
Route::get('/etudiant/create', 'EtudiantController@create');
Route::post('/etudiant/store', 'EtudiantController@store');
Route::get('/etudiant/show', 'EtudiantController@show');
Route::get('/etudiant/edit', 'EtudiantController@edit');
Route::post('/etudiant/edit', 'EtudiantController@update');
Route::post('/etudiant/delete', 'EtudiantController@delete');



Route::dispatch();
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('my-portfolio.index');
});

Route::get('/introduction', function () {
    return view('my-portfolio.intro');
});

Route::get('/skills', function () {
    return view('my-portfolio.skills');
});

Route::get('/fj-ai', function () {
    return view('my-portfolio.fjai');
});

use App\Http\Controllers\FJAIController;

Route::post('/fj-ai-chat', [FJAIController::class, 'chat']);

Route::get('/projects', function () {
    return view('my-portfolio.projects');
});

Route::get('/contact', function () {
    return view('my-portfolio.contact');
});
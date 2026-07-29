<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

// Mengarahkan ke Resource Controller
Route::resource('projects', ProjectController::class);



Route::controller(ProjectController::class)->name('projects.')->prefix('projects')->group(function () {
    Route::delete('/{id}/delete', 'delete')->name('delete');
});

// Opsional: Jika ingin membuka http://127.0.0.1:8000 langsung ke daftar project
Route::get('/', function () {
    return redirect('/projects');
});

<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
Route::redirect('/', '/proyectos');
Route::get('/proyectos/pdf',[ProyectoController::class,'pdf'])->name('proyectos.pdf');
Route::resource('proyectos',ProyectoController::class)->except(['show'])->parameters(['proyectos'=>'proyecto']);

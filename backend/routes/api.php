<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PreguntaController;
use App\Http\Controllers\EnvioController;
Route::get('/preguntas',[PreguntaController::class,'index']);
Route::post('/envios',[EnvioController::class,'store']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/admin/preguntas',[PreguntaController::class,'store']);
    Route::patch('/admin/preguntas/{pregunta}',[PreguntaController::class,'update']);
    Route::delete('/admin/preguntas/{pregunta}',[PreguntaController::class,'destroy']);
});

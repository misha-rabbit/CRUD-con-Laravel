<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;
Route::get('/', function () {
    return view('welcome');
});
/*Route::get('/empleados', function () {
    return view('Empleado.index');
});
Route::get('empleado/create',[EmpleadoController::class, 'create']);
*/
Route::resource('empleado', EmpleadoController::class)->middleware('auth'); 
Auth::routes(['register'=>false, 'false'=> false]);
Route::get('/home', [EmpleadoController::class, 'index'])->name('home');
Route::group(['middleware'=>'auth'], function(){
    Route::get('/',[EmpleadoController::class, 'index'])->name('home');
});


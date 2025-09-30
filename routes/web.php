<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EtudiantController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::view('/test', 'test');

// Route::group(['prefix'=>'etudiant', 'as'=>'etudiant.'],function () {
//     Route::view('profile', 'Etudiant.profileEtudiant')->name('profile');
//     Route::view('profiles', 'Etudiant.userafterlogin')->name('profiles');
//     Route::view('profiles_grid_user', 'Etudiant.students-grid-user')->name('profiles_grid_user');
//     Route::view('voirprofile', 'Etudiant.see-student')->name('voirprofile');
    
// });
//  Route::group(['prefix'=>'admin', 'as'=>'admin.'],function () {
    
 
// //      Route::view('profileAdmin', 'Admin.profileAdmin')->name('profileAdmin');
// //      Route::view('Etudiants', 'Admin.students')->name('Etudiants');
    
    
//   });

Route::view('ajouterEtudiant', 'Admin.add-students')->name('ajouterEtudiant');
Route::view('index', 'Admin.index')->name('index');
Route::view('profileAdmin', 'Admin.profileAdmin')->name('profileAdmin');

 Route::resource('admin', AdminController::class)->except([
    'create',  'update', 'edit','destroy','show'
]);

Route::post('admin/{id}/destroy', [AdminController::class,'destroy'])->name('admin.destory');
Route::get('admin/{id}/show', [AdminController::class,'show'])->name('admin.show');
Route::put('admin/{id}', [AdminController::class,'update'])->name('admin.update');
Route::get('admin/{id}/edit', [AdminController::class,'edit'])->name('admin.edit');


Route::put('etudiant/{id}', [EtudiantController::class,'update'])->name('etudiant.update');
Route::get('etudiant/{id}/edit', [EtudiantController::class,'edit'])->name('etudiant.edit');

Route::get('etudiant/{id}/show', [EtudiantController::class,'show'])->name('etudiant.show');
Route::get('etudiant/{id}/index', [EtudiantController::class,'index'])->name('etudiant.index');








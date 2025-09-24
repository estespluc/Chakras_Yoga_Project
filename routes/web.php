<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoutesController;
use App\Http\Controllers\BBDDController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController; 
use App\Http\Controllers\Admin\PlanController as AdminPlanController; 
use App\Http\Controllers\Admin\UserController;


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

/*Route::get('/', function () {
    return view('welcome');
});
*/

Route::get('/', [RoutesController::class, 'home'])->name('home');
/*Show Create Routine landing page*/
Route::get('/createroutine', function(){return view('createroutine');})->name('showcreateroutine');

/*IDIOMAS*/
/*Seleccion de diferentes idiomas*/
Route::get('changeLang', [LanguageController::class, 'changeLang'])->name('changeLang');   



/*FORMULARIOS*/
/*Initial Selection: chackras or survey*/
Route::get('/createroutine/select', [RoutesController::class, 'creatingPlanStart'])->name('createroutine.select');   

/*CHACKRAS SELECTION*/
Route::get('/createroutine/select/chackras', function(){return view('selectChackras');})->name('createroutine.select.chackras');    //SHOW  FORM CHACKRAS
Route::post('/createroutine/select/chackras', [RoutesController::class, 'selectChackras'])->name('createroutine.select.chackras.submit');               //SEND  FORM CHACKRAS

/*SURVEY */
Route::get('/createroutine/select/survey', [SurveyController::class, 'startSurvey'])->name('createroutine.select.survey');   
Route::get('/createroutine/select/survey/edit', [SurveyController::class, 'editSurvey'])->name('createroutine.select.survey.edit'); 
Route::patch('/createroutine/select/survey/edit', [SurveyController::class, 'updateSurvey'])->name('createroutine.select.survey.edit');                             //SHOW  FORM SURVEY
Route::post('/createroutine/select/survey', [SurveyController::class, 'sendSurvey'])->name('createroutine.select.survey.submit');                   //SEND  FORM SURVEY
Route::get('/createroutine/select/survey/summary', [SurveyController::class, 'showSurveySummary'])->name('createroutine.select.survey.summary');


/*TYPE OF PLAN SELECTION*/
Route::get('/createroutine/select/plan', function(){return view('selectPlan');})->name('createroutine.select.plan');    //SHOW  FORM PLANS
Route::post('/createroutine/select/plan', [RoutesController::class, 'selectPlan'])->name('createroutine.select.plan.submit');     //SEND  FORM PLANS

/*DAYS SELECTION*/
Route::get('/createroutine/select/days', function(){return view('selectDays');})->name('createroutine.select.days');    //SHOW  FORM DAYS
Route::post('/createroutine/select/days', [RoutesController::class, 'selectDays'])->name('createroutine.select.days.submit');     //SEND  FORM DAYS

/*DURATION SELECTION*/
Route::get('/createroutine/select/duration', function(){return view('selectDuration');})->name('createroutine.select.duration');    //SHOW  FORM DURATION
Route::post('/createroutine/select/duration', [RoutesController::class, 'selectDuration'])->name('createroutine.select.duration.submit');     //SEND  FORM DURATION

/*SUMMARY SELECTION*/
Route::get('/createroutine/select/summary', function(){return view('selectSummary');})->name('createroutine.select.summary');    //SHOW  FORM SUMMARY
Route::post('/createroutine/select/summary', [PlanController::class, 'store'])->name('createroutine.select.summary.submit');     //SEND  FORM SUMMARY

/*CREATED PLAN*/
//Route::get('/createroutine/plan', function($routines_num,$plan){return view('plan',compact('routines_num','plan'));})->name('createroutine.plan');    //SHOW  FORM SUMMARY
Route::get('/createroutine/plan/{plan}/{routines_num}', action: [RoutesController::class, 'showPlan'])->name('createroutine.plan');    //SHOW  FORM SUMMARY


/*PDF de PLAN*/
Route::get('/routinePDF/{plan}', [ReportController::class, 'report'])->name('routinePDF');


/*MI PERFIL*/
Route::get('/misPlanes',[BBDDController::class,'showPlans'])->name('myPlans');
Route::post('/misPlanes/{id}/delete',[PlanController::class,'destroy'])->name('myPlans.destroy');
Route::patch('/plans/{plan}/completado', [PlanController::class, 'planCompletado'])->name('plans.planCompletado');
Route::get('/misPlanesPDF',[ReportController::class,'reportMisPlanes'])->name('misPlanesPDF');
Route::get('/miEncuesta',[SurveyController::class, 'ShowSurvey'])->name('mySurvey');

Route::middleware('auth')->group(function () {
    Route::get('/mi-perfil', [UsuarioController::class, 'show'])->name('usuario.perfil.show');
    Route::get('/mi-perfil/editar', [UsuarioController::class, 'edit'])->name('usuario.perfil.edit');
    Route::patch('/mi-perfil', [UsuarioController::class, 'update'])->name('usuario.perfil.update');
});



/*ADMIN AREA - usando Middleware*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/adminUsers', UserController::class)->except(['index'])->parameters(['adminUsers' => 'user']);
    Route::resource('/adminPlans', AdminPlanController::class);
});


/*Authentication routes */

Route::get('/login', function () {return view('login');})->name('login');
//Route::get('/logout', function () {return view('login');})->name('logout');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

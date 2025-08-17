<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\LoanController;


Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('/loan/application/view', [LoanController::class, 'view_loan_application'])
->name('loan.application.view');

Route::post('/loan/application/save', [LoanController::class, 'save_application'])
->name('loan.application.save');

Route::middleware(['auth'])->group(function () {
    
    Route::get('/applications/view', [LoanController::class, 'view_applications_table'])
        ->name('applications.view');

    Route::get('/dashboard', function () {
        return redirect()->route('applications.view');
        })
        ->name('dashboard');

    Route::get('/edit/application/{id}', [LoanController::class, 'edit_application'])
        ->name('edit.application');

    Route::put('/update/application/{id}', [LoanController::class, 'update_application'])
        ->name('application.update');

    Route::delete('/delete/application/{id}', [LoanController::class, 'delete_application'])
        ->name('delete.application');
        
});


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

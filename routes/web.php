<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnqueteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Routes d'authentification
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route d'accueil
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

    /* ============================
     |  USERS – CRUD PRINCIPAL
     |============================ */
    Route::resource('users', UserController::class)
        ->except(['show']);

    // Show utilisateur (séparé volontairement)
    Route::get('users/{user}', [UserController::class, 'show'])
        ->name('users.show');

    /* ============================
     |  ACTIONS UTILISATEUR
     |============================ */
    Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])
        ->name('users.reset-password');

    Route::post('users/{user}/update-status', [UserController::class, 'updateStatus'])
        ->name('users.update-status');

    Route::post('users/bulk-actions', [UserController::class, 'bulkActions'])
        ->name('users.bulk-actions');

    /* ============================
     |  INVITATIONS
     |============================ */
    Route::post('users/invite', [UserController::class, 'invite'])
        ->name('users.invite');

    /* ============================
     |  PERMISSIONS
     |============================ */
    Route::post('users/{user}/permissions/assign', [UserController::class, 'assignPermissions'])
        ->name('users.permissions.assign');

    Route::post('users/{user}/permissions/remove', [UserController::class, 'removePermissions'])
        ->name('users.permissions.remove');

    /* ============================
     |  EXPORTS & STATISTIQUES
     |============================ */
    Route::get('users/export', [UserController::class, 'export'])
        ->name('users.export');

    Route::get('users/export-stats', [UserController::class, 'exportStats'])
        ->name('users.export-stats');
    });

    
    // Routes pour les enquêtes
    Route::prefix('enquetes')->name('enquetes.')->group(function () {
        // Routes principales des enquêtes
        Route::get('/', [EnqueteController::class, 'index'])->name('index');
        Route::get('/create', [EnqueteController::class, 'create'])->name('create');
        Route::post('/', [EnqueteController::class, 'store'])->name('store');
        Route::get('/trash', [EnqueteController::class, 'trash'])->name('trash');
        Route::get('/{enquete}/edit', [EnqueteController::class, 'edit'])->name('edit');
        Route::get('/{enquete}', [EnqueteController::class, 'show'])->name('show');
        Route::put('/{enquete}', [EnqueteController::class, 'update'])->name('update');
        Route::delete('/{enquete}', [EnqueteController::class, 'destroy'])->name('destroy');
        
        // Routes pour les actions spécifiques des enquêtes
        Route::post('/{enquete}/submit', [EnqueteController::class, 'submit'])->name('submit');
        Route::post('/{enquete}/validate', [EnqueteController::class, 'validate'])->name('validate');
        Route::post('/{enquete}/rejeter', [EnqueteController::class, 'rejeter'])->name('rejeter')->middleware('can:validate,enquete');
        Route::get('/{enquete}/history', [EnqueteController::class, 'history'])->name('history');
        Route::get('/{enquete}/export/excel', [EnqueteController::class, 'exportExcel'])->name('export.excel');
        Route::get('/{enquete}/export/pdf', [EnqueteController::class, 'exportPDF'])->name('export.pdf');
        
        // Routes pour la corbeille (soft delete)
        Route::post('/{id}/restore', [EnqueteController::class, 'restore'])->name('restore');
        Route::delete('/{id}/force', [EnqueteController::class, 'forceDestroy'])->name('forceDestroy');
        
        // Routes pour les statistiques
        Route::get('/stats', [EnqueteController::class, 'stats'])->name('stats');
    });
    
    Route::delete('/images/{image}', [EnqueteController::class, 'deleteImage'])->name('images.destroy');
    // Routes pour les établissements (si nécessaire)
    // Route::resource('etablissements', EtablissementController::class)->except(['show']);
    
    // // Routes pour les fournisseurs (si nécessaire)
    // Route::resource('fournisseurs', FournisseurController::class)->except(['show']);
    
    // // Routes pour les rapports
    // Route::prefix('reports')->name('reports.')->group(function () {
    //     Route::get('/', [ReportController::class, 'index'])->name('index');
    //     Route::get('/global', [ReportController::class, 'global'])->name('global');
    //     Route::get('/regional', [ReportController::class, 'regional'])->name('regional');
    //     Route::get('/export', [ReportController::class, 'export'])->name('export');
    // });
    
    // // Routes pour le profil utilisateur
    // Route::prefix('profile')->name('profile.')->group(function () {
    //     Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    //     Route::put('/', [ProfileController::class, 'update'])->name('update');
    //     Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    // });
});

// Routes de fallback pour les erreurs 404
// Route::fallback(function () {
//     return response()->view('errors.404', [], 404);
// });

// // Route pour la page de maintenance
// Route::get('/maintenance', function () {
//     return view('maintenance');
// })->name('maintenance');

// // Route pour les tests (à supprimer en production)
// if (app()->environment('local')) {
//     Route::get('/test', function () {
//         return view('test');
//     });
// }
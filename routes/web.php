<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ClusteringController;
use App\Http\Controllers\OwnerReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TintaController;
use App\Http\Controllers\OwnerController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Customers
    // Import customers (define before resource to avoid route parameter conflict)
    Route::get('customers/import', [App\Http\Controllers\CustomerImportController::class, 'show'])->name('customers.import.form');
    Route::post('customers/import', [App\Http\Controllers\CustomerImportController::class, 'import'])->name('customers.import');
    Route::resource('customers', CustomerController::class);

    // Orders
    // Import orders (define before resource to avoid route parameter conflicts)
    Route::get('orders/import', function(){ return view('orders.import'); })->name('orders.import.form');
    Route::post('orders/import', [OrderController::class, 'import'])->name('orders.import');
    Route::resource('orders', OrderController::class);

    // Clustering
    Route::get('clustering', [ClusteringController::class, 'index'])->name('clustering.index');
    Route::post('clustering/analyze', [ClusteringController::class, 'analyze'])->name('clustering.analyze');
    Route::get('clustering/results/{cluster}', [ClusteringController::class, 'results'])->name('clustering.results');
    Route::get('clustering/export/{cluster}', [ClusteringController::class, 'export'])->name('clustering.export');
    Route::get('clustering/rerun/{cluster}', [ClusteringController::class, 'rerun'])->name('clustering.rerun');
    Route::get('clustering/pdf/{cluster}', [ClusteringController::class, 'exportPdf'])->name('clustering.pdf');
    Route::get('clustering/history', [ClusteringController::class, 'history'])->name('clustering.history');
    Route::post('clustering/{cluster}/update-label', [ClusteringController::class, 'updateLabel'])->name('clustering.updateLabel');
    
    // Owner report (view only, protected by gate)
    Route::get('/owner/report', [OwnerReportController::class, 'index'])->name('owner.report');

    // Users routes (Admin only)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Gudang routes
    Route::get('/gudang', [\App\Http\Controllers\GudangController::class, 'index'])->name('gudang.index');
    Route::get('/gudang/create', [\App\Http\Controllers\GudangController::class, 'create'])->name('gudang.create');
    Route::post('/gudang', [\App\Http\Controllers\GudangController::class, 'store'])->name('gudang.store');
    Route::get('/gudang/{gudang}/edit', [\App\Http\Controllers\GudangController::class, 'edit'])->name('gudang.edit');
    Route::put('/gudang/{gudang}', [\App\Http\Controllers\GudangController::class, 'update'])->name('gudang.update');
    Route::delete('/gudang/{gudang}', [\App\Http\Controllers\GudangController::class, 'destroy'])->name('gudang.destroy');

    // Tinta routes (Gudang role)
    Route::get('/tintas', [TintaController::class, 'index'])->name('tintas.index');
    Route::get('/tintas/create', [TintaController::class, 'create'])->name('tintas.create');
    Route::post('/tintas', [TintaController::class, 'store'])->name('tintas.store');
    Route::get('/tintas/{id}/edit', [TintaController::class, 'edit'])->name('tintas.edit');
    Route::put('/tintas/{id}', [TintaController::class, 'update'])->name('tintas.update');
    Route::delete('/tintas/{id}', [TintaController::class, 'destroy'])->name('tintas.destroy');
    Route::post('/tintas/{id}/restock', [TintaController::class, 'restock'])->name('tintas.restock');
    Route::get('/tintas/{id}/history', [TintaController::class, 'history'])->name('tintas.history');

    // Owner dashboard route
    Route::get('/owner/dashboard', [OwnerController::class, 'dashboard'])->name('owner.dashboard');
    Route::get('/owner', function(){
        return redirect('/owner/dashboard');
    });

    // Owner clustering routes (read-only access)
    Route::get('/owner/clustering', [OwnerController::class, 'clustering'])->name('owner.clustering');
    Route::get('/owner/clustering/{id}', [OwnerController::class, 'clusteringResults'])
    ->name('owners.clustering.results');
});
// Fallback
// Route::fallback(function () {
//     return redirect()->route('login');
// });

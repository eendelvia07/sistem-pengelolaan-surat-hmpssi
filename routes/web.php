<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SuratMasukController;
use App\Http\Controllers\Admin\SuratKeluarController;
use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;

Route::get('/', function () {
    return view('landing');
});

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | SURAT MASUK
    |--------------------------------------------------------------------------
    */

    Route::get('/surat-masuk', [SuratMasukController::class, 'index'])
        ->middleware('permission:index surat masuk')
        ->name('surat-masuk.index');

    Route::get('/surat-masuk/create', [SuratMasukController::class, 'create'])
        ->middleware('permission:create surat masuk')
        ->name('surat-masuk.create');

    Route::post('/surat-masuk', [SuratMasukController::class, 'store'])
        ->middleware('permission:create surat masuk')
        ->name('surat-masuk.store');

    Route::get('/surat-masuk/{surat_masuk}/edit', [SuratMasukController::class, 'edit'])
        ->middleware('permission:edit surat masuk')
        ->name('surat-masuk.edit');

    Route::put('/surat-masuk/{surat_masuk}', [SuratMasukController::class, 'update'])
        ->middleware('permission:edit surat masuk')
        ->name('surat-masuk.update');

    Route::delete('/surat-masuk/{surat_masuk}', [SuratMasukController::class, 'destroy'])
        ->middleware('permission:delete surat masuk')
        ->name('surat-masuk.destroy');


    /*
    |--------------------------------------------------------------------------
    | SURAT KELUAR
    |--------------------------------------------------------------------------
    */

    Route::get('/surat-keluar', [SuratKeluarController::class, 'index'])
        ->middleware('permission:index surat keluar')
        ->name('surat-keluar.index');

    Route::get('/surat-keluar/create', [SuratKeluarController::class, 'create'])
        ->middleware('permission:create surat keluar')
        ->name('surat-keluar.create');

    Route::post('/surat-keluar', [SuratKeluarController::class, 'store'])
        ->middleware('permission:create surat keluar')
        ->name('surat-keluar.store');

    Route::get('/surat-keluar/{surat_keluar}/edit', [SuratKeluarController::class, 'edit'])
        ->middleware('permission:edit surat keluar')
        ->name('surat-keluar.edit');

    Route::put('/surat-keluar/{surat_keluar}', [SuratKeluarController::class, 'update'])
        ->middleware('permission:edit surat keluar')
        ->name('surat-keluar.update');

    Route::delete('/surat-keluar/{surat_keluar}', [SuratKeluarController::class, 'destroy'])
        ->middleware('permission:delete surat keluar')
        ->name('surat-keluar.destroy');


    /*
    |--------------------------------------------------------------------------
    | ARSIP
    |--------------------------------------------------------------------------
    */

    Route::get('/arsip', [ArsipController::class, 'index'])
->middleware('permission:index arsip')
->name('arsip.index');

Route::get('/arsip/preview/{type}/{id}', [ArsipController::class, 'preview'])
->middleware('permission:preview arsip')
->name('arsip.preview');

Route::get('/arsip/download/{type}/{id}', [ArsipController::class, 'download'])
->middleware('permission:download arsip')
->name('arsip.download');


    /*
    |--------------------------------------------------------------------------
    | USERS
    |--------------------------------------------------------------------------
    */

    Route::get('/users', [UserController::class, 'index'])
        ->middleware('permission:index users')
        ->name('users.index');

    Route::get('/users/create', [UserController::class, 'create'])
        ->middleware('permission:create users')
        ->name('users.create');

    Route::post('/users', [UserController::class, 'store'])
        ->middleware('permission:create users')
        ->name('users.store');

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->middleware('permission:edit users')
        ->name('users.edit');

    Route::put('/users/{user}', [UserController::class, 'update'])
        ->middleware('permission:edit users')
        ->name('users.update');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->middleware('permission:delete users')
        ->name('users.destroy');


    /*
    |--------------------------------------------------------------------------
    | ROLE
    |--------------------------------------------------------------------------
    */

    Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:index roles')
        ->name('roles.index');

    Route::get('/roles/create', [RoleController::class, 'create'])
        ->middleware('permission:create roles')
        ->name('roles.create');

    Route::post('/roles', [RoleController::class, 'store'])
        ->middleware('permission:create roles')
        ->name('roles.store');

    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])
        ->middleware('permission:edit roles')
        ->name('roles.edit');

    Route::put('/roles/{role}', [RoleController::class, 'update'])
        ->middleware('permission:edit roles')
        ->name('roles.update');

    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
        ->middleware('permission:delete roles')
        ->name('roles.destroy');


    /*
    |--------------------------------------------------------------------------
    | PERMISSION
    |--------------------------------------------------------------------------
    */

    Route::get('/permissions', [PermissionController::class, 'index'])
        ->middleware('permission:index permissions')
        ->name('permissions.index');

    Route::get('/permissions/create', [PermissionController::class, 'create'])
        ->middleware('permission:create permissions')
        ->name('permissions.create');

    Route::post('/permissions', [PermissionController::class, 'store'])
        ->middleware('permission:create permissions')
        ->name('permissions.store');

    Route::get('/permissions/{permission}/edit', [PermissionController::class, 'edit'])
        ->middleware('permission:edit permissions')
        ->name('permissions.edit');

    Route::put('/permissions/{permission}', [PermissionController::class, 'update'])
        ->middleware('permission:edit permissions')
        ->name('permissions.update');

    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])
        ->middleware('permission:delete permissions')
        ->name('permissions.destroy');

});

require __DIR__.'/auth.php';

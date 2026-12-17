<?php

use App\Http\Controllers\ProfileController;
use App\Http\Routing\ModuleDispatcher;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/index', [App\Http\Controllers\Index\IndexController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Keep last: URL-mapped modules, see config/modules.php.
foreach (config('modules') as $module => $middleware) {
    Route::match(['get', 'post'], "$module/{controller?}/{action?}/{params?}", ModuleDispatcher::class)
        ->middleware(['auth', ...$middleware])
        ->defaults('module', $module)
        ->where(['controller' => '[A-Za-z0-9_-]+', 'action' => '[A-Za-z0-9_]+', 'params' => '.*']);
}

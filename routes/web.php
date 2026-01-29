<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CommitmentController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\HealthScoreController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Installer\InstallerController;

// Installer routes (must be first - no middleware)
Route::prefix('install')->middleware('installer.redirect')->name('installer.')->group(function () {
    Route::get('/', [InstallerController::class, 'welcome'])->name('welcome');
    Route::get('/requirements', [InstallerController::class, 'requirements'])->name('requirements');
    Route::get('/database', [InstallerController::class, 'database'])->name('database');
    Route::post('/database', [InstallerController::class, 'databaseStore'])->name('database.store');
    Route::get('/migrate', [InstallerController::class, 'migrate'])->name('migrate');
    Route::post('/migrate', [InstallerController::class, 'migrateExecute'])->name('migrate.execute');
    Route::get('/admin', [InstallerController::class, 'admin'])->name('admin');
    Route::post('/admin', [InstallerController::class, 'adminStore'])->name('admin.store');
    Route::get('/complete', [InstallerController::class, 'complete'])->name('complete');
});

// Guest routes (with rate limiting on auth endpoints)
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'show'])->name('login');
    Route::post('login', [LoginController::class, 'authenticate'])->middleware('throttle.login:5,1');
    Route::get('register', [RegisterController::class, 'show'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->middleware('throttle.login:3,1');
    
    // Password Reset Routes
    Route::get('forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('forgot-password', [PasswordResetController::class, 'email'])->name('password.email');
    Route::get('reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

// Email Verification Routes
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    
    return redirect()->route('dashboard')->with('success', 'Email verified successfully!');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    
    return back()->with('success', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// Authenticated routes
Route::middleware(['auth', 'tenant'])->group(function () {
    Route::post('logout', LogoutController::class)->name('logout');
    
    // Profile
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::match(['patch', 'put'], 'profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
    Route::patch('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::patch('profile/preferences', [ProfileController::class, 'updatePreferences'])->name('profile.preferences.update');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/', [DashboardController::class, 'index']);
    
    // Clients
    Route::resource('clients', ClientController::class);
    Route::get('clients/{client}/timeline', [ClientController::class, 'timeline'])->name('clients.timeline');
    Route::post('clients/{client}/calculate-health', [HealthScoreController::class, 'calculate'])->name('clients.calculate-health');
    
    // Commitments
    Route::get('commitments/overdue', [CommitmentController::class, 'overdue'])->name('commitments.overdue');
    Route::get('commitments/due-soon', [CommitmentController::class, 'dueSoon'])->name('commitments.due-soon');
    Route::resource('commitments', CommitmentController::class);
    Route::post('commitments/{commitment}/complete', [CommitmentController::class, 'complete'])->name('commitments.complete');
    Route::post('commitments/{commitment}/miss', [CommitmentController::class, 'miss'])->name('commitments.miss');
    
    // Interactions
    Route::resource('interactions', InteractionController::class);
    
    // Health Scores
    Route::get('health-scores', [HealthScoreController::class, 'index'])->name('health-scores.index');
    Route::get('health-scores/history', [HealthScoreController::class, 'history'])->name('health-scores.history');
    
    // Alerts
    Route::get('alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::get('alerts/unread', [AlertController::class, 'unread'])->name('alerts.unread');
    Route::post('alerts/{alert}/acknowledge', [AlertController::class, 'acknowledge'])->name('alerts.acknowledge');
    Route::post('alerts/{alert}/dismiss', [AlertController::class, 'dismiss'])->name('alerts.dismiss');
    Route::post('alerts/mark-all-read', [AlertController::class, 'markAllRead'])->name('alerts.mark-all-read');
    
    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/client-risk', [ReportController::class, 'clientRisk'])->name('reports.client-risk');
    Route::get('reports/client-health', [ReportController::class, 'healthTrends'])->name('reports.client-health'); // Alias for tests
    Route::get('reports/client-risk/export', [ReportController::class, 'exportClientRisk'])->name('reports.client-risk.export');
    Route::get('reports/health-trend/{client}', [ReportController::class, 'healthTrend'])->name('reports.health-trend');
    Route::get('reports/commitment-rate', [ReportController::class, 'commitmentRate'])->name('reports.commitment-rate');
    Route::get('reports/health-trends', [ReportController::class, 'healthTrends'])->name('reports.health-trends');
    Route::get('reports/commitment-performance', [ReportController::class, 'commitmentPerformance'])->name('reports.commitment-performance');
    Route::get('reports/commitment-summary', [ReportController::class, 'commitmentPerformance'])->name('reports.commitment-summary'); // Alias for tests
    Route::get('reports/interaction-analysis', [ReportController::class, 'interactionAnalysis'])->name('reports.interaction-analysis');
    Route::get('reports/interaction-summary', [ReportController::class, 'interactionAnalysis'])->name('reports.interaction-summary'); // Alias for tests
    Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
    Route::get('reports/export-client-risk', [ReportController::class, 'exportClientRisk'])->name('reports.export-client-risk');
    
    // Activity Logs (Admin & Manager only)
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('activity-logs/{activityLog}', [ActivityLogController::class, 'show'])->name('activity-logs.show');
    });
    
    // Settings (Admin & Manager only)
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('settings/scoring-rules', [SettingController::class, 'scoringRules'])->name('settings.scoring-rules');
        Route::put('settings/scoring-rules', [SettingController::class, 'updateScoringRules'])->name('settings.update-scoring-rules');
    });
    
    // User Management (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::post('users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
        Route::post('users/{user}/deactivate', [UserController::class, 'deactivate'])->name('users.deactivate');
        
        // Admin routes (for testing)
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::resource('users', UserController::class)->names([
                'index' => 'users.index',
                'create' => 'users.create',
                'store' => 'users.store',
                'show' => 'users.show',
                'edit' => 'users.edit',
                'update' => 'users.update',
                'destroy' => 'users.destroy',
            ]);
        });
    });
});


Route::get('/run-artisan/{cmd}', function($cmd) {
    if (!in_array($cmd, [
        'key:generate',
        'config:clear',
        'cache:clear',
        'view:clear',
        'route:clear',
        'storage:link',
        'session:table',
        'migrate'
    ])) {
        return "Command not allowed!";
    }

    Artisan::call($cmd);
    return Artisan::output();
});

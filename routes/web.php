<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // User Management
    Route::resource('users', \App\Http\Controllers\Admin\UserManagementController::class);
    Route::post('users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserManagementController::class, 'toggleStatus'])
        ->name('users.toggle-status');

    // Customer Management  
    Route::resource('customers', \App\Http\Controllers\Admin\CustomersController::class);

    // Loan Management
    Route::resource('loans', \App\Http\Controllers\Admin\LoansController::class);
    Route::post('loans/{loan}/approve', [\App\Http\Controllers\Admin\LoansController::class, 'approve'])
        ->name('loans.approve');
    Route::post('loans/{loan}/reject', [\App\Http\Controllers\Admin\LoansController::class, 'reject'])
        ->name('loans.reject');
    Route::post('loans/{loan}/condition', [\App\Http\Controllers\Admin\LoansController::class, 'condition'])
        ->name('loans.condition');
    Route::post('loans/{loan}/release', [\App\Http\Controllers\Admin\LoansController::class, 'release'])
        ->name('loans.release');

    // Payment Management
    Route::get('payments', [\App\Http\Controllers\Admin\PaymentsController::class, 'index'])->name('payments.index');
    Route::get('payments/late', [\App\Http\Controllers\Admin\PaymentsController::class, 'latePayments'])->name('payments.late');
    Route::get('payments/{loan}', [\App\Http\Controllers\Admin\PaymentsController::class, 'show'])->name('payments.show');
    Route::post('payments/{schedule}/record', [\App\Http\Controllers\Admin\PaymentsController::class, 'recordPayment'])->name('payments.record');

    // Reports
    Route::get('reports', [\App\Http\Controllers\Admin\ReportsController::class, 'index'])->name('reports.index');
    Route::get('reports/missed-payments', [\App\Http\Controllers\Admin\ReportsController::class, 'missedPayments'])->name('reports.missed');
    Route::get('reports/performance', [\App\Http\Controllers\Admin\ReportsController::class, 'loanPerformance'])->name('reports.performance');
    Route::get('reports/revenue', [\App\Http\Controllers\Admin\ReportsController::class, 'revenue'])->name('reports.revenue');

    // Lead Management
    Route::get('leads', [\App\Http\Controllers\Admin\LeadsController::class, 'index'])->name('leads.index');
    Route::get('leads/{lead}', [\App\Http\Controllers\Admin\LeadsController::class, 'show'])->name('leads.show');
    Route::post('leads/{lead}/status', [\App\Http\Controllers\Admin\LeadsController::class, 'updateStatus'])->name('leads.status');
    Route::post('leads/{lead}/assign', [\App\Http\Controllers\Admin\LeadsController::class, 'assign'])->name('leads.assign');
    Route::post('leads/{lead}/notes', [\App\Http\Controllers\Admin\LeadsController::class, 'addNotes'])->name('leads.notes');

    // Company Settings (Super Admin Only)
    Route::middleware(['super_admin'])->group(function () {
        Route::get('company', [\App\Http\Controllers\Admin\CompanyController::class, 'edit'])->name('company.edit');
        Route::post('company', [\App\Http\Controllers\Admin\CompanyController::class, 'update'])->name('company.update');
    });
});

// Public API for lead capture
Route::post('/api/leads', [\App\Http\Controllers\Admin\LeadsController::class, 'store'])->name('api.leads.store');

// Temporary Production Diagnostic Route (Delete after fix)
Route::get('/debug-storage', function () {
    $results = [];
    $publicPath = public_path();
    $publicStorage = public_path('storage');
    $storageRoot = storage_path('app/public');
    $companyPath = $storageRoot . '/company';
    
    // Check files and links
    $results['public_storage_exists'] = file_exists($publicStorage);
    $results['public_storage_is_link'] = is_link($publicStorage);
    if ($results['public_storage_is_link']) {
        $results['link_target'] = readlink($publicStorage);
        $results['is_relative'] = (substr($results['link_target'], 0, 1) !== '/');
    }
    
    $results['absolute_storage_exists'] = file_exists($storageRoot);
    
    if (file_exists($companyPath)) {
        $files = array_diff(scandir($companyPath), ['.', '..']);
        $results['company_files_count'] = count($files);
        if ($results['company_files_count'] > 0) {
            $sampleFile = reset($files);
            $samplePath = $companyPath . '/' . $sampleFile;
            $results['sample_file'] = $sampleFile;
            $results['can_php_read_file'] = is_readable($samplePath);
            // Attempt to get a tiny bit of content to be sure
            $results['file_head'] = bin2hex(file_get_contents($samplePath, false, null, 0, 10));
        }
    }

    if (request()->has('fix')) {
        try {
            // 1. Remove existing symlink/folder
            if (file_exists($publicStorage) || is_link($publicStorage)) {
                if (PHP_OS_FAMILY === 'Windows') {
                    // For Windows local compat if needed
                    is_dir($publicStorage) ? rmdir($publicStorage) : unlink($publicStorage);
                } else {
                    exec("rm -rf " . escapeshellarg($publicStorage));
                }
            }
            
            // 2. Create RELATIVE symlink (Standard for Linux production)
            // Target: ../storage/app/public  -> Link: public/storage
            if (PHP_OS_FAMILY !== 'Windows') {
                exec("ln -s ../storage/app/public " . escapeshellarg($publicStorage));
            } else {
                \Illuminate\Support\Facades\Artisan::call('storage:link');
            }
            
            // 3. Permissions (Silently try)
            @exec("chmod -R 755 " . escapeshellarg($storageRoot));
            
            return redirect('/debug-storage?fixed=1');
        } catch (\Exception $e) {
            return "Error fixing: " . $e->getMessage();
        }
    }

    echo "<h1>Production Storage Diagnostic</h1>";
    echo "<ul style='font-family: monospace; font-size: 1.1rem;'>";
    foreach ($results as $key => $value) {
        $color = ($value === true) ? 'green' : (($value === false) ? 'red' : 'inherit');
        $valStr = is_bool($value) ? ($value ? 'YES' : 'NO') : $value;
        echo "<li><strong>$key:</strong> <span style='color: $color'>$valStr</span></li>";
    }
    echo "</ul>";

    echo "<div style='background: #f0f7ff; padding: 20px; border: 1px solid #007bff; margin: 20px 0;'>";
    echo "<h2>Pro-Active Fix</h2>";
    echo "<p>This will delete the current link and create a <strong>relative</strong> symlink, which Nginx prefers.</p>";
    echo "<a href='/debug-storage?fix=1' style='background: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;'>FIX USING RELATIVE SYMLINK</a>";
    echo "</div>";
    
    if (request('fixed')) {
        echo "<p style='color: blue; border: 1px solid blue; padding: 10px;'>Command executed. If logos still don't show, check if Nginx has 'disable_symlinks' set to 'on'.</p>";
    }
    
    return "";
});

require __DIR__.'/auth.php';

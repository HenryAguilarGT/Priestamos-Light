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
    $publicStorage = public_path('storage');
    $storageRoot = storage_path('app/public');
    $companyPath = $storageRoot . '/company';
    
    // Check files and links
    $results['public_storage_exists'] = file_exists($publicStorage);
    $results['public_storage_is_link'] = is_link($publicStorage);
    if ($results['public_storage_is_link']) {
        $results['link_target'] = readlink($publicStorage);
        $results['target_matches_expected'] = (realpath($results['link_target']) === realpath($storageRoot));
    }
    
    $results['absolute_storage_exists'] = file_exists($storageRoot);
    $results['absolute_storage_writable'] = is_writable($storageRoot);
    $results['company_folder_exists'] = file_exists($companyPath);
    
    if (file_exists($companyPath)) {
        $files = scandir($companyPath);
        $results['company_files_count'] = count($files) - 2; // exclude . and ..
        $results['sample_files'] = implode(', ', array_slice($files, 2, 5));
    }

    // Get permissions and ownership
    if (file_exists($storageRoot)) {
        $results['storage_perms'] = substr(sprintf('%o', fileperms($storageRoot)), -4);
        $results['storage_owner'] = posix_getpwuid(fileowner($storageRoot))['name'] ?? fileowner($storageRoot);
        $results['storage_group'] = posix_getgrgid(filegroup($storageRoot))['name'] ?? filegroup($storageRoot);
    }

    // Check parent directories traversal
    $pathParts = explode('/', realpath($storageRoot));
    $currentPath = '';
    $traversal = [];
    foreach ($pathParts as $part) {
        if (empty($part)) continue;
        $currentPath .= '/' . $part;
        $traversal[$currentPath] = is_executable($currentPath);
    }
    
    if (request()->has('fix')) {
        try {
            if (file_exists($publicStorage)) {
                if (is_link($publicStorage) || !is_dir($publicStorage)) {
                    unlink($publicStorage);
                } else {
                    rename($publicStorage, $publicStorage . '_backup_' . time());
                }
            }
            \Illuminate\Support\Facades\Artisan::call('storage:link');
            
            // Recursive permissions fix
            $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($storageRoot));
            foreach ($it as $item) {
                chmod($item, 0755);
            }
            chmod($storageRoot, 0755);
            
            return redirect('/debug-storage?fixed=1');
        } catch (\Exception $e) {
            return "Error fixing symlink: " . $e->getMessage();
        }
    }

    echo "<h1>Final Diagnostic Info</h1>";
    echo "<ul style='font-family: monospace; font-size: 1.1rem; line-height: 1.5;'>";
    foreach ($results as $key => $value) {
        if (is_bool($value)) {
            $valStr = $value ? 'YES' : 'NO';
            $color = $value ? 'green' : 'red';
            echo "<li><strong>$key:</strong> <span style='color: $color'>$valStr</span></li>";
        } else {
            echo "<li><strong>$key:</strong> $value</li>";
        }
    }
    echo "</ul>";

    echo "<h3>Parent Directory Traversal</h3>";
    echo "<ul style='font-family: monospace;'>";
    foreach ($traversal as $path => $canTraverse) {
        $color = $canTraverse ? 'green' : 'red';
        $status = $canTraverse ? 'YES' : 'NO';
        echo "<li>$path: <span style='color: $color'>$status</span></li>";
    }
    echo "</ul>";
    
    echo "<div style='background: #eee; padding: 20px; border: 1px solid #ccc;'>";
    echo "<h2>Actions</h2>";
    echo "<a href='/debug-storage?fix=1' style='background: #4A90E2; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>FORCE RECREATE SYMLINK & FIX ALL PERMS RECURSIVELY</a>";
    echo "</div>";
    
    echo "<p><a href='/login'>Go back to Login</a></p>";
    return "";
});

require __DIR__.'/auth.php';

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update existing 'viewer' roles to 'loan_official'
        DB::table('users')
            ->where('role', 'viewer')
            ->update(['role' => 'loan_official']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert 'loan_official' back to 'viewer'
        DB::table('users')
            ->where('role', 'loan_official')
            ->update(['role' => 'viewer']);
    }
};

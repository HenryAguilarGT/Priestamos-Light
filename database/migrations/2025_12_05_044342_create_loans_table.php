<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_number')->unique();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->decimal('requested_amount', 10, 2);
            $table->decimal('approved_amount', 10, 2)->nullable();
            $table->decimal('interest_rate', 5, 2)->comment('Annual interest rate percentage');
            $table->integer('term_months')->comment('Loan term in months (1-6)');
            $table->enum('payment_frequency', ['weekly', 'biweekly', 'monthly']);
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'conditioned',
                'pre_authorized',
                'released',
                'active',
                'paid_off',
                'defaulted',
                'cancelled'
            ])->default('pending');
            $table->enum('disbursement_method', ['cash', 'bank_transfer'])->nullable();
            $table->date('disbursement_date')->nullable();
            $table->decimal('disbursement_amount', 10, 2)->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('released_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};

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
        // 1. Chit Schemes
        Schema::create('chit_schemes', function (Blueprint $table) {
            $table->id();
            $table->string('plan_code')->unique();
            $table->string('name');
            $table->decimal('monthly_amount', 10, 2);
            $table->integer('total_months')->default(8);
            $table->decimal('total_amount', 10, 2);
            $table->decimal('bonus_amount', 10, 2);
            $table->decimal('total_benefit', 10, 2);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 2. Chit Participants
        Schema::create('chit_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('scheme_id')->constrained('chit_schemes')->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone')->index();
            $table->string('customer_email')->nullable();
            $table->text('customer_address')->nullable();
            $table->string('customer_city')->nullable();
            $table->string('customer_state')->nullable();
            $table->string('customer_pincode')->nullable();
            $table->decimal('monthly_installment', 10, 2);
            $table->decimal('total_scheme_amount', 10, 2);
            $table->decimal('bonus_amount', 10, 2);
            $table->decimal('total_benefit', 10, 2);
            $table->decimal('total_paid', 10, 2)->default(0);
            $table->integer('installments_completed')->default(0);
            $table->enum('status', ['active', 'completed', 'inactive'])->default('active')->index();
            $table->date('joining_date');
            $table->date('start_date');
            $table->date('completion_date')->nullable();
            $table->boolean('is_first_ten_offer')->default(false)->index();
            $table->boolean('first_ten_offer_delivered')->default(false);
            $table->boolean('calendar_offer_delivered')->default(false);
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        // 3. Chit Installments (8 months schedule)
        Schema::create('chit_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->constrained('chit_participants')->cascadeOnDelete();
            $table->integer('installment_number');
            $table->date('due_date');
            $table->decimal('amount', 10, 2);
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->enum('status', ['pending', 'paid', 'overdue', 'partially_paid'])->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['participant_id', 'installment_number']);
        });

        // 4. Chit Payments (matches existing UPI / transaction payments)
        Schema::create('chit_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->constrained('chit_participants')->cascadeOnDelete();
            $table->foreignId('installment_id')->nullable()->constrained('chit_installments')->nullOnDelete();
            $table->integer('installment_number');
            $table->decimal('amount', 10, 2);
            $table->string('payment_method')->default('UPI');
            $table->string('upi_id')->nullable();
            $table->string('transaction_id')->index();
            $table->enum('status', ['pending', 'verified', 'rejected', 'reversed'])->default('pending')->index();
            $table->text('notes')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_manual')->default(false);
            $table->timestamps();
        });

        // 5. Chit Audit Logs (tracking admin edits)
        Schema::create('chit_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->nullable()->constrained('chit_participants')->nullOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chit_audit_logs');
        Schema::dropIfExists('chit_payments');
        Schema::dropIfExists('chit_installments');
        Schema::dropIfExists('chit_participants');
        Schema::dropIfExists('chit_schemes');
    }
};


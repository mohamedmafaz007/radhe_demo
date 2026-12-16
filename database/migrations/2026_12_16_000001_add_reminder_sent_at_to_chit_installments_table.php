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
        if (!Schema::hasColumn('chit_installments', 'reminder_sent_at')) {
            Schema::table('chit_installments', function (Blueprint $table) {
                $table->timestamp('reminder_sent_at')->nullable()->after('paid_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('chit_installments', 'reminder_sent_at')) {
            Schema::table('chit_installments', function (Blueprint $table) {
                $table->dropColumn('reminder_sent_at');
            });
        }
    }
};


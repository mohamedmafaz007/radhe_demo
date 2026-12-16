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
        if (!Schema::hasColumn('chit_payments', 'screenshot_path')) {
            Schema::table('chit_payments', function (Blueprint $table) {
                $table->string('screenshot_path')->nullable()->after('transaction_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('chit_payments', 'screenshot_path')) {
            Schema::table('chit_payments', function (Blueprint $table) {
                $table->dropColumn('screenshot_path');
            });
        }
    }
};


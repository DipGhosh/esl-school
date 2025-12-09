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
         Schema::table('user_credit_tokens', function (Blueprint $table) {
            $table->decimal('amount', 5, 2)->default(0.00)->after('token_expiry');	
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('user_credit_tokens', function (Blueprint $table) {
            $table->dropColumn('amount');
        });
    }
};

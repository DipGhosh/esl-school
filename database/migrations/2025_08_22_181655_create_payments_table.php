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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');	
            $table->bigInteger('user_credit_token_id');
            $table->integer('number_token');
            $table->float('amount');
            $table->tinyInteger('membership')->comment('not membership=> 0, Membership => 1')->default(0);
            $table->text('payment_id')->nullable();
            $table->tinyInteger('status')->comment('paid=> 1, failed => 2')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

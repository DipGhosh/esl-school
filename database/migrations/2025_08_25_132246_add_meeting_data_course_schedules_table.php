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
        Schema::table('course_schedules', function (Blueprint $table) {
            $table->text('meeting_reponse')->after('number_token')->nullable();	
            $table->text('meeting_start')->after('number_token')->nullable();	
            $table->text('meeting_link')->after('number_token')->nullable();
            $table->string('meeting_uuid')->after('number_token')->nullable();
            $table->string('meeting_id')->after('number_token')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_schedules', function (Blueprint $table) {
            $table->dropColumn('meeting_uuid','meeting_start','meeting_link','meeting_id','meeting_reponse');
        });
    }
};

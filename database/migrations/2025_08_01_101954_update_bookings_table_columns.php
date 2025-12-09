<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn([
                'name',
                'email',
                'booking_date',
                'booking_time',
                'created_at',
                'updated_at'
            ]);

            // Add new columns
            $table->unsignedBigInteger('user_id')->after('id');
            $table->unsignedBigInteger('course_schedules_id')->after('user_id');

            // Optionally: Add foreign keys (uncomment if needed)
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // $table->foreign('course_schedules_id')->references('id')->on('course_schedules')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Rollback: Add old columns back
            $table->string('name');
            $table->string('email');
            $table->date('booking_date');
            $table->time('booking_time');
            $table->timestamps(); // created_at and updated_at

            // Drop newly added columns
            $table->dropColumn(['user_id', 'course_schedules_id']);
        });
    }
};


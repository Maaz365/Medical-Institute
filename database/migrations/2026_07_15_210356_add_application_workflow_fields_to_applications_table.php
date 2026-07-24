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
        Schema::table('applications', function (Blueprint $table) {
            // Why an application was rejected
            $table->text('rejection_reason')
                  ->nullable()
                  ->after('status');

            // Student account created after approval
            $table->foreignId('student_user_id')
                  ->nullable()
                  ->after('rejection_reason')
                  ->constrained('users')
                  ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applications', function (Blueprint $table) {
            $table->dropForeign(['student_user_id']);
            $table->dropColumn([
                'student_user_id',
                'rejection_reason'
            ]);
        });
    }
};

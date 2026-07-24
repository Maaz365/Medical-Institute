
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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            // Personal Information
            $table->string('full_name');
            $table->string('father_name');
            $table->enum('gender', ['Male', 'Female']);
            $table->date('date_of_birth');

            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address');

            // Academic Information
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();

            $table->string('education_level');
            $table->year('graduation_year');

            // Documents
            $table->string('photo');
            $table->string('tazkira');
            $table->string('transcript');
            $table->string('certificate')->nullable();

            // Admission Status
            $table->enum('status', [
                'Pending',
                'Approved',
                'Rejected'
            ])->default('Pending');

            $table->text('admin_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};

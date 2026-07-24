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
        Schema::create('contact_settings', function (Blueprint $table) {

            $table->id();

            // Hero
            $table->string('hero_badge');
            $table->string('hero_title');
            $table->text('hero_description');

            // Quick Contact
            $table->string('phone');
            $table->string('email');
            $table->string('location');

            // Contact Form
            $table->string('form_badge');
            $table->string('form_title');
            $table->text('form_description');

            // Contact Details
            $table->string('details_title');
            $table->text('details_description');

            $table->string('address');

            $table->string('office_days');
            $table->string('office_hours');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_settings');
    }
};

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
        Schema::create('homepage_settings', function (Blueprint $table) {
            $table->id();
            // Hero
            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->string('hero_button_text')->default('Apply Now');
            $table->string('hero_button_link')->nullable();
            $table->string('hero_image')->nullable();

            // About Preview
            $table->string('about_title');
            $table->text('about_description');
            $table->string('about_image')->nullable();

            // Video
            $table->string('video_title');
            $table->text('video_description');
            $table->string('video_file')->nullable();
            $table->string('video_poster')->nullable();

            // CTA
            $table->string('cta_title');
            $table->text('cta_description');
            $table->string('cta_button_text')->default('Apply Now');
            $table->string('cta_button_link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homepage_settings');
    }
};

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
        Schema::create('about_settings', function (Blueprint $table) {

            $table->id();

            // Hero
            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->string('hero_image')->nullable();

            // Story
            $table->string('story_title');
            $table->text('story_description');
            $table->string('story_image')->nullable();

            // Statistics
            $table->string('years')->default('15+');
            $table->string('graduates')->default('500+');
            $table->string('faculty')->default('12+');
            $table->string('satisfaction')->default('95%');

            // Mission
            $table->string('mission_title');
            $table->text('mission_description');

            // Vision
            $table->string('vision_title');
            $table->text('vision_description');

            // Future
            $table->string('future_title');
            $table->text('future_description');

            $table->string('future2_title');
            $table->text('future2_description');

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
        Schema::dropIfExists('about_settings');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_sections', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50)->unique(); // hero, about, services, how_it_works, ...
            $table->string('name', 100);         // label shown in the admin
            $table->string('eyebrow')->nullable();
            $table->string('heading')->nullable();
            $table->text('content')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('primary_button_label', 60)->nullable();
            $table->string('secondary_button_label', 60)->nullable();
            $table->json('items')->nullable();   // repeatable cards: [{icon,title,description}]
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_sections');
    }
};

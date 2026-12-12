<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('community_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('year_label');
            $table->text('summary');
            $table->longText('description')->nullable();
            $table->json('focus_tags')->nullable();
            $table->string('location')->nullable();
            $table->string('funding')->nullable();
            $table->foreignId('thumbnail_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('international_activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('year_label');
            $table->string('type');
            $table->string('location');
            $table->text('description')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->index();
            $table->string('kind')->default('photo');
            $table->foreignId('media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->text('caption')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('international_activities');
        Schema::dropIfExists('community_projects');
    }
};

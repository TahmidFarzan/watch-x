<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('upload_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('slug_tree');
            $table->text('name_tree');
            $table->foreignId('parent_id')->nullable()->constrained('upload_categories')->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->text('brief')->nullable();
            $table->boolean("is_active")->default(false);
            $table->string('seo_title', 255)->nullable();
            $table->text('seo_brief')->nullable();
            $table->text('seo_keywords')->nullable();
            $table->string('thumbnail_url')->nullable();
            $table->foreignId('created_by_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('upload_categories');
    }
};

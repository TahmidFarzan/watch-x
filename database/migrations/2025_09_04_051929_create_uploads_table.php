<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('upload_type', ['Video', 'Image', 'Application', 'Document']);
            $table->foreignId('upload_category_id')->constrained('upload_categories')->onDelete('cascade');
            $table->string('slug',255)->unique();
            $table->text('description')->nullable();
            $table->text('brief')->nullable();
            $table->boolean("is_active")->default(false);
            $table->string('seo_title', 255)->nullable();
            $table->text('seo_brief')->nullable();
            $table->text('seo_keywords')->nullable();
            $table->foreignId('created_by_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uploads');
    }
};

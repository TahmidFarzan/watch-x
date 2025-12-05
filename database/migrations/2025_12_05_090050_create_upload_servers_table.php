<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('upload_servers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug',255)->unique();
            $table->foreignId('upload_id')->constrained('uploads')->cascadeOnDelete();
            $table->string('url');
            $table->string('sort_url')->nullable();

            $table->foreignId('created_by_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('upload_servers');
    }
};

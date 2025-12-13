<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('upload_download_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upload_id')->constrained('uploads')->cascadeOnDelete();
            $table->foreignId('upload_download_resolution_id')->constrained('upload_download_resolutions')->cascadeOnDelete();
            $table->string('slug',255)->unique();
            $table->string('url');

            $table->foreignId('created_by_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['upload_id','upload_download_resolution_id'],"upload_download_links_uq");
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('upload_download_links');
    }
};

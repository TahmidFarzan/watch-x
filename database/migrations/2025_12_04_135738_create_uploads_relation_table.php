<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('upload_upload_tag', function (Blueprint $table) {
            $table->foreignId('upload_tag_id')->constrained('upload_tags')->cascadeOnDelete();
            $table->foreignId('upload_id')->constrained('uploads')->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['upload_tag_id', 'upload_id'], 'upload_upload_tag_pk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('upload_upload_tag');
    }
};

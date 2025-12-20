<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200);
			$table->string('slug', 255)->unique();
            $table->foreignId('topbar_menu_id')->nullable()->constrained('menus')->cascadeOnDelete();
            $table->foreignId('header_menu_id')->nullable()->constrained('menus')->cascadeOnDelete();
            $table->foreignId('footer_menu_id')->nullable()->constrained('menus')->cascadeOnDelete();

            $table->boolean("is_active")->default(false);
			$table->foreignId('created_by_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};

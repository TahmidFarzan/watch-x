<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
            $table->string('name', 200);
            $table->text('name_tree');
            $table->text('slug_tree');
			$table->string('slug', 255)->unique();
			$table->integer('position')->nullable()->default(null);
            $table->boolean('is_custom')->default(true);
            $table->nullableMorphs('menu_model', 'menu_items_model_index');
			$table->string('url', 200)->nullable()->default(null);
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();

            $table->boolean('is_only_guest')->default(false);
            $table->boolean('is_only_auth')->default(false);
			$table->foreignId('created_by_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};

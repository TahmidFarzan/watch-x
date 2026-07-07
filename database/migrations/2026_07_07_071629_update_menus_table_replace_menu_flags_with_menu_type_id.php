<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            if (Schema::hasColumn('menus', 'is_topbar')) {
                $table->dropColumn('is_topbar');
            }

            if (Schema::hasColumn('menus', 'is_header')) {
                $table->dropColumn('is_header');
            }

            if (Schema::hasColumn('menus', 'is_footer')) {
                $table->dropColumn('is_footer');
            }

            if (!Schema::hasColumn('menus', 'menu_type_id')) {
                $table->foreignId('menu_type_id')
                    ->nullable()
                    ->constrained('menu_types')
                    ->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            if (Schema::hasColumn('menus', 'menu_type_id')) {
                $table->dropConstrainedForeignId('menu_type_id');
            }

            if (!Schema::hasColumn('menus', 'is_topbar')) {
                $table->boolean('is_topbar')->default(false);
            }

            if (!Schema::hasColumn('menus', 'is_header')) {
                $table->boolean('is_header')->default(false);
            }

            if (!Schema::hasColumn('menus', 'is_footer')) {
                $table->boolean('is_footer')->default(false);
            }
        });
    }
};

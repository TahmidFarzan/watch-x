<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('slug');
            $table->boolean('is_default')->default(false)->after('remember_token');
            $table->boolean('is_administrator')->default(false)->after('is_default');

            $table->date('birth_date')->nullable()->after('is_administrator');
            $table->enum('marital_status', ['Single', 'Married', 'Divorced', 'Separated', 'Other'])->nullable()->after('birth_date');
            $table->enum('religion', ['Islam', 'Hindu', 'Christian', 'Other'])->nullable()->after('marital_status');
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable()->after('religion');

            $table->string('mobile',20)->nullable()->after('religion');
            $table->string('profession', 150)->nullable()->after('mobile');

            $table->string('profile_image_url')->nullable()->after('mobile');

            $table->foreignId('created_by_id')->nullable()->constrained('users')->cascadeOnDelete()->after('profile_image_url');

            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_default',
                'is_administrator',
                'is_developer',
                'marital_status',
                'religion',
                'gender',
                'mobile',
                'profession',
                'soft_deleted_at',
            ]);
            $table->dropForeign(['created_by_id']);
            $table->dropColumn('created_by_id');
        });
    }
};


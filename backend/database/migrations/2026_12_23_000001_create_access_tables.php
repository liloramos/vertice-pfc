<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('document', 20)->nullable();
            $table->string('status', 20)->default('active');
            $table->timestampTz('created_at')->useCurrent();
        });
        DB::statement("ALTER TABLE companies ADD CHECK (status IN ('active', 'inactive'))");

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->string('name', 160);
            $table->string('email', 254);
            $table->string('password_hash', 255);
            $table->string('role', 20);
            $table->boolean('is_active')->default(true);
            $table->string('phone', 30)->nullable();
            $table->string('job_title', 100)->nullable();
            $table->text('avatar_path')->nullable();
            $table->jsonb('preferences')->nullable();
            $table->timestampTz('created_at')->useCurrent();

            $table->unique(['company_id', 'id']);
        });
        DB::statement("ALTER TABLE users ADD CHECK (role IN ('admin', 'manager', 'operator'))");
        DB::statement('CREATE UNIQUE INDEX users_email_unique ON users (lower(email))');
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('companies');
    }
};

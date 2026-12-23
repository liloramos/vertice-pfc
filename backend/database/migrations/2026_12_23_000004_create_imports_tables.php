<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('user_id');
            $table->string('file_name', 255);
            $table->string('source', 120)->nullable();
            $table->string('target_type', 20);
            $table->jsonb('field_mapping');
            $table->string('status', 20);
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('finished_at')->nullable();

            $table->unique(['company_id', 'id']);
            $table->index(['company_id', 'created_at']);
            $table->index(['company_id', 'user_id']);

            $table->foreign(['company_id', 'user_id'])
                ->references(['company_id', 'id'])->on('users');
        });
        DB::statement("ALTER TABLE imports ADD CHECK (finished_at >= created_at)");

        Schema::create('import_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('import_id');
            $table->integer('row_number');
            $table->jsonb('normalized_data')->nullable();
            $table->string('status', 20);
            $table->jsonb('validation_errors')->nullable();
            $table->foreignId('customer_id')->nullable();
            $table->foreignId('opportunity_id')->nullable();
            $table->foreignId('interaction_id')->nullable();

            $table->unique(['company_id', 'id']);
            $table->unique(['company_id', 'import_id', 'row_number']);
            $table->index(['company_id', 'customer_id']);
            $table->index(['company_id', 'opportunity_id']);
            $table->index(['company_id', 'interaction_id']);

            $table->foreign(['company_id', 'import_id'])
                ->references(['company_id', 'id'])->on('imports');
            $table->foreign(['company_id', 'customer_id'])
                ->references(['company_id', 'id'])->on('customers');
            $table->foreign(['company_id', 'opportunity_id'])
                ->references(['company_id', 'id'])->on('opportunities');
            $table->foreign(['company_id', 'interaction_id'])
                ->references(['company_id', 'id'])->on('interactions');
        });
        DB::statement("ALTER TABLE import_records ADD CHECK (row_number > 0)");
    }

    public function down(): void
    {
        Schema::dropIfExists('import_records');
        Schema::dropIfExists('imports');
    }
};

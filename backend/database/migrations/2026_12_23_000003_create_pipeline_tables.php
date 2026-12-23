<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pipeline_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->string('name', 80);
            $table->integer('position');

            $table->unique(['company_id', 'id']);
            $table->unique(['company_id', 'position']);
            $table->unique(['company_id', 'name']);
        });
        DB::statement("ALTER TABLE pipeline_stages ADD CHECK (position > 0)");

        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('customer_id');
            $table->foreignId('stage_id');
            $table->foreignId('responsible_id');
            $table->string('title', 160);
            $table->text('description')->nullable();
            $table->decimal('estimated_value', 14, 2);
            $table->string('status', 20)->default('open');
            $table->string('source', 80)->nullable();
            $table->date('expected_close_at')->nullable();
            $table->timestampTz('closed_at')->nullable();
            $table->decimal('closing_value', 14, 2)->nullable();
            $table->text('loss_reason')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->unique(['company_id', 'id']);
            $table->index(['company_id', 'status', 'closed_at']);
            $table->index(['company_id', 'customer_id']);
            $table->index(['company_id', 'stage_id']);
            $table->index(['company_id', 'responsible_id']);

            $table->foreign(['company_id', 'customer_id'])
                ->references(['company_id', 'id'])->on('customers');
            $table->foreign(['company_id', 'stage_id'])
                ->references(['company_id', 'id'])->on('pipeline_stages');
            $table->foreign(['company_id', 'responsible_id'])
                ->references(['company_id', 'id'])->on('users');
        });
        DB::statement("ALTER TABLE opportunities ADD CHECK (estimated_value >= 0 AND estimated_value <> 'NaN')");
        DB::statement("ALTER TABLE opportunities ADD CHECK (closing_value >= 0 AND closing_value <> 'NaN')");

        DB::statement(<<<'SQL'
            ALTER TABLE opportunities ADD CHECK (
                (status = 'open' AND closed_at IS NULL AND closing_value IS NULL AND loss_reason IS NULL)
                OR (status = 'won' AND closed_at IS NOT NULL AND closing_value IS NOT NULL AND loss_reason IS NULL)
                OR (status = 'lost' AND closed_at IS NOT NULL AND closing_value IS NULL
                    AND loss_reason IS NOT NULL AND loss_reason ~ '[^[:space:]]')
            )
            SQL);

        Schema::create('opportunity_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('opportunity_id');
            $table->foreignId('from_stage_id');
            $table->foreignId('to_stage_id');
            $table->foreignId('user_id');
            $table->timestampTz('moved_at');

            $table->unique(['company_id', 'id']);
            $table->index(['company_id', 'opportunity_id', 'moved_at']);
            $table->index(['company_id', 'from_stage_id']);
            $table->index(['company_id', 'to_stage_id']);
            $table->index(['company_id', 'user_id']);

            $table->foreign(['company_id', 'opportunity_id'])
                ->references(['company_id', 'id'])->on('opportunities');
            $table->foreign(['company_id', 'from_stage_id'])
                ->references(['company_id', 'id'])->on('pipeline_stages');
            $table->foreign(['company_id', 'to_stage_id'])
                ->references(['company_id', 'id'])->on('pipeline_stages');
            $table->foreign(['company_id', 'user_id'])
                ->references(['company_id', 'id'])->on('users');
        });
        DB::statement("ALTER TABLE opportunity_movements ADD CHECK (from_stage_id <> to_stage_id)");
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunity_movements');
        Schema::dropIfExists('opportunities');
        Schema::dropIfExists('pipeline_stages');
    }
};

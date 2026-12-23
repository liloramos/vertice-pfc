<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('automation_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->string('name', 120);
            $table->string('trigger_type', 50);
            $table->string('action_type', 50);
            $table->jsonb('conditions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampTz('created_at')->useCurrent();

            $table->unique(['company_id', 'id']);
        });

        Schema::create('analyses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('user_id')->nullable();
            $table->foreignId('automation_rule_id')->nullable();
            $table->string('analysis_type', 50);
            $table->jsonb('context');
            $table->string('model', 100)->nullable();
            $table->string('status', 20);
            $table->integer('period_days')->nullable();
            $table->string('data_source', 20)->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('finished_at')->nullable();

            $table->unique(['company_id', 'id']);
            $table->index(['company_id', 'created_at']);
            $table->index(['company_id', 'user_id']);
            $table->index(['company_id', 'automation_rule_id']);

            $table->foreign(['company_id', 'user_id'])
                ->references(['company_id', 'id'])->on('users');
            $table->foreign(['company_id', 'automation_rule_id'])
                ->references(['company_id', 'id'])->on('automation_rules');
        });
        DB::statement("ALTER TABLE analyses ADD CHECK (finished_at >= created_at)");

        DB::statement(<<<'SQL'
            ALTER TABLE analyses ADD CHECK (
                (analysis_type <> 'contextual' AND period_days IS NULL AND data_source IS NULL)
                OR (period_days IS NOT NULL AND period_days IN (30, 60, 90)
                    AND data_source IS NOT NULL AND data_source IN ('customers', 'opportunities', 'both'))
            )
            SQL);

        Schema::create('insights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('analysis_id');
            $table->foreignId('reviewed_by_user_id')->nullable();
            $table->string('title', 160);
            $table->text('description');
            $table->text('recommendation')->nullable();
            $table->jsonb('supporting_data');
            $table->string('review_status', 20)->default('pending');
            $table->timestampTz('reviewed_at')->nullable();

            $table->unique(['company_id', 'id']);
            $table->index(['company_id', 'analysis_id']);
            $table->index(['company_id', 'reviewed_by_user_id']);

            $table->foreign(['company_id', 'analysis_id'])
                ->references(['company_id', 'id'])->on('analyses');
            $table->foreign(['company_id', 'reviewed_by_user_id'])
                ->references(['company_id', 'id'])->on('users');
        });

        DB::statement(<<<'SQL'
            ALTER TABLE insights ADD CHECK (
                (review_status = 'pending' AND reviewed_by_user_id IS NULL AND reviewed_at IS NULL)
                OR (review_status IN ('approved', 'rejected') AND reviewed_by_user_id IS NOT NULL AND reviewed_at IS NOT NULL)
            )
            SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('insights');
        Schema::dropIfExists('analyses');
        Schema::dropIfExists('automation_rules');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('responsible_id')->nullable();
            $table->string('name', 160);
            $table->string('type', 20);
            $table->string('email', 254)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('document', 20)->nullable();
            $table->string('source', 80)->nullable();
            $table->string('classification', 80)->nullable();
            $table->text('notes')->nullable();
            $table->timestampTz('created_at')->useCurrent();
            $table->timestampTz('updated_at')->useCurrent();

            $table->unique(['company_id', 'id']);
            $table->index(['company_id', 'name']);
            $table->index(['company_id', 'email']);
            $table->index(['company_id', 'responsible_id']);

            $table->foreign(['company_id', 'responsible_id'])
                ->references(['company_id', 'id'])->on('users');
        });
        DB::statement("ALTER TABLE customers ADD CHECK (type IN ('person', 'company'))");

        Schema::create('interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('customer_id');
            $table->foreignId('user_id')->nullable();
            $table->string('type', 30);
            $table->text('description');
            $table->timestampTz('occurred_at');

            $table->unique(['company_id', 'id']);
            $table->index(['company_id', 'customer_id', 'occurred_at']);
            $table->index(['company_id', 'user_id']);

            $table->foreign(['company_id', 'customer_id'])
                ->references(['company_id', 'id'])->on('customers');
            $table->foreign(['company_id', 'user_id'])
                ->references(['company_id', 'id'])->on('users');
        });

        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('customer_id');
            $table->foreignId('assigned_user_id')->nullable();
            $table->string('channel', 30);
            $table->string('status', 20);
            $table->timestampTz('created_at')->useCurrent();

            $table->unique(['company_id', 'id']);
            $table->index(['company_id', 'customer_id']);
            $table->index(['company_id', 'assigned_user_id']);

            $table->foreign(['company_id', 'customer_id'])
                ->references(['company_id', 'id'])->on('customers');
            $table->foreign(['company_id', 'assigned_user_id'])
                ->references(['company_id', 'id'])->on('users');
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('conversation_id');
            $table->foreignId('sender_user_id')->nullable();
            $table->string('sender_type', 20);
            $table->text('content');
            $table->timestampTz('sent_at');

            $table->unique(['company_id', 'id']);
            $table->index(['company_id', 'conversation_id', 'sent_at']);
            $table->index(['company_id', 'sender_user_id']);

            $table->foreign(['company_id', 'conversation_id'])
                ->references(['company_id', 'id'])->on('conversations');
            $table->foreign(['company_id', 'sender_user_id'])
                ->references(['company_id', 'id'])->on('users');
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained();
            $table->foreignId('customer_id');
            $table->foreignId('user_id');
            $table->string('title', 160);
            $table->text('description')->nullable();
            $table->timestampTz('due_at');
            $table->string('status', 20)->default('pending');
            $table->timestampTz('completed_at')->nullable();

            $table->unique(['company_id', 'id']);
            $table->index(['company_id', 'user_id', 'due_at']);
            $table->index(['company_id', 'customer_id']);

            $table->foreign(['company_id', 'customer_id'])
                ->references(['company_id', 'id'])->on('customers');
            $table->foreign(['company_id', 'user_id'])
                ->references(['company_id', 'id'])->on('users');
        });
        DB::statement("ALTER TABLE activities ADD CHECK (status IN ('pending', 'scheduled', 'completed'))");
        DB::statement("ALTER TABLE activities ADD CHECK ((status = 'completed') = (completed_at IS NOT NULL))");
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
        Schema::dropIfExists('interactions');
        Schema::dropIfExists('customers');
    }
};

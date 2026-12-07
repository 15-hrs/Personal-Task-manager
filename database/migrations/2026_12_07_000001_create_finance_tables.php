<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finance_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['income', 'expense']);
            $table->string('category', 60);
            $table->string('description', 120)->nullable();
            $table->decimal('amount', 12, 2);
            $table->date('transaction_date');
            $table->timestamps();

            $table->index(['user_id', 'transaction_date']);
        });

        Schema::create('finance_budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('category', 60);
            $table->decimal('monthly_limit', 12, 2);
            $table->string('month', 7);
            $table->timestamps();

            $table->unique(['user_id', 'category', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_budgets');
        Schema::dropIfExists('finance_transactions');
    }
};

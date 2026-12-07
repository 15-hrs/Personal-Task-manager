<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->renameColumn('task_name', 'title');
            $table->renameColumn('due_date', 'due_at');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->string('priority', 10)->default('medium')->after('status');
            $table->boolean('all_day')->default(true)->after('due_at');
            $table->timestamp('completed_at')->nullable()->after('all_day');
            $table->string('recurrence', 12)->nullable()->after('completed_at');
            $table->unsignedSmallInteger('recurrence_interval')->default(1)->after('recurrence');
            $table->date('recurrence_until')->nullable()->after('recurrence_interval');
            $table->unsignedBigInteger('series_id')->nullable()->index()->after('recurrence_until');
            $table->dateTime('remind_at')->nullable()->after('series_id');
            $table->dateTime('reminded_at')->nullable()->after('remind_at');
            $table->integer('position')->default(0)->after('reminded_at');
            $table->softDeletes();
            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'due_at']);
        });

        DB::table('tasks')->update(['status' => DB::raw('LOWER(status)')]);
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['category_id']);
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['user_id', 'due_at']);
            $table->dropIndex(['series_id']);
            $table->dropColumn([
                'user_id', 'category_id', 'priority', 'all_day', 'completed_at',
                'recurrence', 'recurrence_interval', 'recurrence_until', 'series_id',
                'remind_at', 'reminded_at', 'position', 'deleted_at',
            ]);
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->renameColumn('title', 'task_name');
            $table->renameColumn('due_at', 'due_date');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {

            $table->foreignId('user_id')
                ->after('id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('type')
                ->after('user_id');

            $table->date('start_date')
                ->after('type');

            $table->date('end_date')
                ->after('start_date');

            $table->text('reason')
                ->nullable()
                ->after('end_date');

            $table->string('status')
                ->default('pending')
                ->after('reason');

            $table->foreignId('reviewed_by')
                ->nullable()
                ->after('status')
                ->constrained('users')
                ->nullOnDelete();

            $table->text('hr_comment')
                ->nullable()
                ->after('reviewed_by');

            $table->timestamp('reviewed_at')
                ->nullable()
                ->after('hr_comment');
        });
    }

    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {

            $table->dropForeign(['user_id']);
            $table->dropForeign(['reviewed_by']);

            $table->dropColumn([
                'user_id',
                'type',
                'start_date',
                'end_date',
                'reason',
                'status',
                'reviewed_by',
                'hr_comment',
                'reviewed_at',
            ]);
        });
    }
};

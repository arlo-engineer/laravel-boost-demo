<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_notification_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('task_assigned_email')->default(true);
            $table->boolean('task_assigned_database')->default(true);
            $table->boolean('task_due_tomorrow_email')->default(true);
            $table->boolean('task_due_tomorrow_database')->default(true);
            $table->boolean('task_overdue_email')->default(true);
            $table->boolean('task_overdue_database')->default(true);
            $table->boolean('task_status_changed_email')->default(false);
            $table->boolean('task_status_changed_database')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_notification_settings');
    }
};

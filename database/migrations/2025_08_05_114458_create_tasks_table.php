<?php

use App\TaskPriority;
use App\TaskStatus;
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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->text('description')->nullable();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->enum('priority', [TaskPriority::Low->value, TaskPriority::Medium->value, TaskPriority::High->value, TaskPriority::Urgent->value])->default(TaskPriority::Medium->value);
            $table->enum('status', [TaskStatus::To_do->value, TaskStatus::In_progress->value, TaskStatus::Review->value, TaskStatus::Completed->value])->default(TaskStatus::To_do->value);
            $table->date('started_at')->nullable();
            $table->date('completed_at')->nullable();
            $table->date('due_date')->nullable();
            $table->foreignid('assigned_to')->constrained('users')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

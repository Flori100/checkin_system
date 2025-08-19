<?php

use App\LeaveStatus;
use App\LeaveType;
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
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');;
            $table->enum('type',[
                    LeaveType::Family->value,
                    LeaveType::MaternityLeave->value,
                    LeaveType::Sick->value,
                    LeaveType::Vacation->value,
                    LeaveType::Other->value
            ]);
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason')->nullable();
            $table->enum('status',[
                    LeaveStatus::Pending->value, 
                    LeaveStatus::Approved->value,
                    LeaveStatus::Rejected->value])
                    ->default(LeaveStatus::Pending->value
            );
            $table->boolean('manager_approved')->default(false)->nullable();
            $table->boolean('hr_approved')->default(false);
            $table->foreignId('rejected_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};

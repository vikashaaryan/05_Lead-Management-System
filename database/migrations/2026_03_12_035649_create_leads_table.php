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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();

            // Custom visible lead ID (like LD-0001)
            $table->string('lead_uid')->unique();

            // Foreign keys with proper constraints
            $table->foreignId('created_by')->nullable()
                ->constrained('users')
                ->nullOnDelete(); // Set to NULL if user is deleted

            $table->foreignId('assigned_to')->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('assigned_by')->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Lead Information
            $table->string('business_name');
            $table->string('contact_person');
            $table->string('mobile_number', 20);
            $table->string('whatsapp_number', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('city')->nullable();
            $table->string('service_required')->nullable();
            $table->string('lead_source')->nullable();

            // Financial Details
            $table->decimal('budget', 12, 2)->nullable();
            $table->decimal('deal_value', 12, 2)->nullable();
            $table->decimal('commission', 12, 2)->nullable();

            // Status & Tracking
            $table->string('current_status')->default('New');
            $table->date('next_follow_up_date')->nullable();
            $table->text('remarks')->nullable();

         

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};

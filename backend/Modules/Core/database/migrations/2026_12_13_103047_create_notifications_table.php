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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            
            // User Relationship
            $table->string('userId');

            // Notification Information
            $table->string('title', 200);
            $table->text('message');

            // Notification Type
            $table->string('type', 50)->default('info');

            // Optional Link
            $table->string('url', 500)->nullable();

            // Read Status
            $table->timestamp('read_at')->nullable();

            // Additional Information
            $table->json('data')->nullable();

            $table->timestamps();

            // Foreign Key
            $table->foreign('userId')
                ->references('userId')
                ->on('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // Indexes
            $table->index(['userId', 'read_at']);
            $table->index(['userId', 'created_at']);
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};

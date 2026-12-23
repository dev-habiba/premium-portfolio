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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // User Relationship
            $table->string('userId');

            // Setting Information
            $table->string('group_name', 100)->default('general');
            $table->string('setting_key', 150);
            $table->longText('setting_value')->nullable();

            // Setting Type
            $table->string('type', 30)->default('string');

            // Admin Panel Information
            $table->string('label', 150)->nullable();
            $table->text('description')->nullable();

            // Frontend Visibility
            $table->boolean('is_public')->default(false);

            // Timestamps
            $table->timestamps();

            // Foreign Key Relationship
            $table->foreign('userId')
                ->references('userId')
                ->on('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // Unique Constraint
            $table->unique(
                ['userId', 'group_name', 'setting_key'],
                'settings_user_group_key_unique'
            );

            // Indexes
            $table->index('is_public');
            $table->index('group_name');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

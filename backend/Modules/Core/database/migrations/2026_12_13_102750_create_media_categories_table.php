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
        Schema::create('media_categories', function (Blueprint $table) {
            $table->id();
            
             // User Relationship
            $table->string('userId');

            // Category Information
            $table->string('name', 150);
            $table->string('slug', 180);
            $table->text('description')->nullable();

            // Sorting & Status
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Foreign Key
            $table->foreign('userId')
                ->references('userId')
                ->on('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // Unique Constraint
            $table->unique(
                ['userId', 'slug'],
                'media_categories_user_slug_unique'
            );

            // Indexes
            $table->index(['userId', 'is_active']);
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_categories');
    }
};

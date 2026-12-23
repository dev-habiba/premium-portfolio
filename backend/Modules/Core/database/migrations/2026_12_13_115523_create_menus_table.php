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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            
             // User Relationship
            $table->string('userId');

            // Menu Information
            $table->string('title', 150);
            $table->string('icon', 150)->nullable();

            // Navigation
            $table->string('url', 500)->nullable();
            $table->string('route', 150)->nullable();
            $table->json('params')->nullable();

            // Parent Menu (Submenu)
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('menus')
                ->cascadeOnDelete();

            // Sorting
            $table->unsignedInteger('sort_order')->default(0);

            // Permission & Role
            $table->string('permission', 150)->nullable();
            $table->json('roles')->nullable();

            // Menu Status
            $table->boolean('is_active')->default(true);
            $table->boolean('is_hidden')->default(false);
            $table->boolean('has_children')->default(false);

            // Module Information
            $table->string('module', 100)->nullable();

            // Link Target
            $table->string('target', 20)->default('_self');

            $table->timestamps();

            // User Foreign Key
            $table->foreign('userId')
                ->references('userId')
                ->on('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // Indexes
            $table->index(['userId', 'parent_id']);
            $table->index(['userId', 'sort_order']);
            $table->index(['userId', 'is_active']);
            $table->index(['userId', 'module']);
            $table->index('permission');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};

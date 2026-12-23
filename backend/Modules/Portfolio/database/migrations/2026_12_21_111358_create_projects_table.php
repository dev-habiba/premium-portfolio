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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            
            $table->string('userId');

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('project_categories')
                ->cascadeOnDelete();

            $table->foreignId('thumbnail_id')
                ->nullable()
                ->constrained('media')
                ->nullOnDelete();

            $table->string('title', 200);
            $table->string('slug', 220);

            $table->string('short_description', 500)->nullable();
            $table->longText('description')->nullable();

            $table->string('project_url')->nullable();
            $table->string('github_url')->nullable();

            $table->string('client_name')->nullable();
            $table->date('project_date')->nullable();

            $table->boolean('is_featured')->default(false);

            $table->string('status', 30)->default('draft');

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->foreign('userId')
                ->references('userId')
                ->on('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->unique(
                ['userId', 'slug'],
                'projects_user_slug_unique'
            );

            $table->index(['userId', 'status']);
            $table->index(['userId', 'category_id']);
            $table->index(['userId', 'is_featured']);
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            
            // User Relationship
            $table->string('userId');

            // Category Relationship
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('media_categories')
                ->nullOnDelete();

            // File Information
            $table->string('original_name');
            $table->string('file_name');
            $table->string('disk', 50)->default('public');
            $table->text('file_path');

            // File Details
            $table->string('mime_type', 150)->nullable();
            $table->string('extension', 20)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);

            // Media Information
            $table->string('alt_text')->nullable();
            $table->text('caption')->nullable();

            // Visibility
            $table->boolean('is_public')->default(false);

            $table->timestamps();

            // Foreign Key
            $table->foreign('userId')
                ->references('userId')
                ->on('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // Indexes
            $table->index(['userId', 'category_id']);
            $table->index('is_public');
            $table->index('mime_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};

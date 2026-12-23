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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            
            $table->string('userId');

            $table->string('title', 200);
            $table->string('slug', 220);

            $table->string('icon')->nullable();

            $table->foreignId('image_id')
                ->nullable()
                ->constrained('media')
                ->nullOnDelete();

            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            $table->string('price')->nullable();
            $table->string('duration')->nullable();

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->foreign('userId')
                ->references('userId')
                ->on('users')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->unique(
                ['userId', 'slug'],
                'services_user_slug_unique'
            );

            $table->index(['userId', 'is_active']);
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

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
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade');

            // Basic information
            $table->string('title');
            $table->text('content');
            $table->string('category')->default('general'); // general, event, urgent, system
            $table->string('priority')->default('normal'); // normal, important, urgent

            // Delivery settings
            $table->string('delivery_type'); // all, class, individual
            $table->foreignId('target_class_id')->nullable()->constrained('class_courses')->onDelete('cascade');

            // Publishing settings
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_published')->default(false);

            // Attachments and metadata
            $table->json('attachments')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['tenant_id', 'is_published', 'published_at']);
            $table->index(['tenant_id', 'delivery_type']);
            $table->index(['tenant_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};

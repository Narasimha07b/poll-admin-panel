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
        Schema::create('vote_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poll_id')->constrained()->onDelete('cascade');
            $table->foreignId('old_option')->constrained('poll_options')->onDelete('cascade');
            $table->foreignId('new_option')->nullable()->constrained('poll_options')->onDelete('set null');
            $table->string('ip_address', 45);
            $table->timestamp('released_at');
            $table->timestamps();

            // Indexes for performance
            $table->index('poll_id');
            $table->index('ip_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vote_histories');
    }
};

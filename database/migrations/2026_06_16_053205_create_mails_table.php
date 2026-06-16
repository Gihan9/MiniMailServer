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
        Schema::create('mails', function (Blueprint $table) {
           $table->id();

            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();

            $table->foreignId('receiver_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('external_email')->nullable();

            $table->boolean('is_external')->default(false);

            $table->string('subject');

            $table->longText('body');

            $table->enum('status', ['unread', 'read'])->default('unread');

            $table->timestamps();

            $table->index('sender_id');
            $table->index('receiver_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mails');
    }
};

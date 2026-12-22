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
        Schema::create('gift_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); 
            $table->string('sender_name');
            $table->string('sender_phone', 20);
            $table->string('recipient_name');
            $table->string('recipient_phone', 20);
            $table->decimal('amount', 10, 2);
            $table->string('code', 16)->nullable()->unique();
            $table->string('status')->default('pending');
            $table->string('stripe_session_id')->nullable()->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gift_cards');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_order_confirmations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_order_id')->constrained()->onDelete('cascade');
            $table->string('photo');
            $table->text('review')->nullable();
            $table->tinyInteger('rating')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_order_confirmations');
    }
};

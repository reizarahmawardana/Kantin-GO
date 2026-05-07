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
    Schema::create('kantins', function (Blueprint $table) {
        $table->id();
        $table->foreignId('seller_id')->constrained()->onDelete('cascade');
        $table->string('name')->unique(); // Nama kantin UNIK
        $table->text('description')->nullable();
        $table->string('photo')->nullable();
        $table->string('location')->nullable();
        $table->enum('status', ['open', 'closed'])->default('open');
        $table->time('open_time')->nullable();
        $table->time('close_time')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kantins');
    }
};

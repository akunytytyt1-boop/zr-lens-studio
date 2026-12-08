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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->string('client_name');
        $table->string('client_phone');
        $table->date('event_date');
        $table->text('event_location');
        // Foreign key ke tabel packages
        $table->foreignId('package_id')->constrained('packages')->onDelete('cascade');
        // Default status pending saat klien baru submit
        $table->enum('status', ['pending', 'contacted'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

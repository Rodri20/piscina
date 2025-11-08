<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('booking_guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('name');
            $table->string('dni')->nullable();
            $table->integer('age')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('booking_guests');
    }
};

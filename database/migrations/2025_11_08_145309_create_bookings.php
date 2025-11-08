<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('time_slot_id')->constrained('time_slots')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('main_name');
            $table->string('main_dni');
            $table->string('main_email');
            $table->string('main_phone')->nullable();
            $table->integer('guests_count')->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->enum('status',['pending','paid','cancelled'])->default('pending');
            $table->string('niubiz_order_id')->nullable();
            $table->string('niubiz_token')->nullable();
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('bookings');
    }
};

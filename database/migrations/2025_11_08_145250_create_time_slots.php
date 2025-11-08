<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            $table->date('date')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('max_capacity')->default(40);
            $table->integer('available_capacity')->default(0);
            $table->foreignId('service_type_id')->constrained('service_types')->cascadeOnDelete();
            $table->enum('status',['active','inactive'])->default('active');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('time_slots');
    }
};

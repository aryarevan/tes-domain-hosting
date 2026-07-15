<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_settings', function (Blueprint $table) {
            $table->id();
            $table->time('check_in_time')->default('08:00:00');
            $table->time('check_out_time')->default('17:00:00');
            $table->integer('late_threshold')->default(15);
            $table->json('work_days')->nullable(); // Tidak ada default di database
            $table->json('holidays')->nullable();
            $table->decimal('office_latitude', 10, 8)->default(-6.200000);
            $table->decimal('office_longitude', 11, 8)->default(106.816666);
            $table->text('office_address')->nullable();
            $table->integer('radius')->default(100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_settings');
    }
};
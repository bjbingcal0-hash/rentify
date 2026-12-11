<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cars', function (Blueprint $t) {
            $t->id();
            $t->string('make');
            $t->string('model');
            $t->unsignedSmallInteger('year');
            $t->string('category')->index();          // Sedan, SUV, Pickup, Van, MPV, Hatchback, EV, Luxury
            $t->string('transmission');                // Automatic / Manual
            $t->string('fuel');                        // Gasoline / Diesel / Electric
            $t->unsignedTinyInteger('seats');
            $t->string('color')->nullable();
            $t->string('plate_number')->unique();
            $t->decimal('daily_rate', 10, 2);
            $t->string('image_path')->nullable();      // uploaded file path OR full https:// URL
            $t->text('description')->nullable();
            $t->string('status')->default('available')->index(); // available | maintenance
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('cars'); }
};

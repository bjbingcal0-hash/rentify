<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('reference', 12)->unique();
            $t->foreignId('car_id')->constrained()->restrictOnDelete();
            $t->string('customer_name');
            $t->string('customer_email');
            $t->string('customer_phone', 40);
            $t->string('license_number', 60);
            $t->date('pickup_date')->index();
            $t->date('return_date')->index();
            $t->unsignedSmallInteger('days');
            $t->decimal('total', 12, 2);
            $t->string('status')->default('pending')->index(); // pending|confirmed|active|completed|cancelled
            $t->text('notes')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('bookings'); }
};

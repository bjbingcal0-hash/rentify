<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type', 20)->index();          // payment | deposit | deposit_refund | refund
            $t->decimal('amount', 12, 2);
            $t->string('method', 30);
            $t->date('paid_on')->index();
            $t->string('reference')->nullable();
            $t->string('notes')->nullable();
            $t->timestamps();
        });
        Schema::create('expenses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('car_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('category', 40)->index();
            $t->string('description');
            $t->decimal('amount', 12, 2);
            $t->date('spent_on')->index();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('expenses'); Schema::dropIfExists('payments'); }
};

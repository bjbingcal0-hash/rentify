<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('maintenance_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('car_id')->constrained()->cascadeOnDelete();
            $t->string('type', 40);
            $t->text('description')->nullable();
            $t->string('vendor')->nullable();
            $t->decimal('cost', 12, 2)->default(0);
            $t->unsignedInteger('odometer')->nullable();
            $t->date('serviced_on')->index();
            $t->date('next_due_on')->nullable()->index();
            $t->timestamps();
        });
        Schema::create('car_documents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('car_id')->constrained()->cascadeOnDelete();
            $t->string('type', 40);
            $t->string('number')->nullable();
            $t->date('expires_on')->index();
            $t->string('notes')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('car_documents'); Schema::dropIfExists('maintenance_logs'); }
};

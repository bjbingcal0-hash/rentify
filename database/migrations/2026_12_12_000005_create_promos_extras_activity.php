<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void {
        Schema::create('promo_codes', function (Blueprint $t) {
            $t->id();
            $t->string('code', 30)->unique();
            $t->string('type', 10);                    // percent | fixed
            $t->decimal('value', 10, 2);
            $t->date('valid_from')->nullable();
            $t->date('valid_until')->nullable();
            $t->unsignedInteger('max_uses')->nullable();
            $t->unsignedInteger('uses')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });
        Schema::create('extras', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->decimal('price', 10, 2);
            $t->boolean('per_day')->default(true);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });
        Schema::create('activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action', 40)->index();
            $t->string('description', 500);
            $t->string('subject_type')->nullable();
            $t->unsignedBigInteger('subject_id')->nullable();
            $t->timestamps();
        });

        // Starter extras (edit prices in Admin > Pricing)
        $now = now();
        DB::table('extras')->insert([
            ['name' => 'Child seat', 'price' => 200, 'per_day' => true, 'active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'GPS navigation', 'price' => 250, 'per_day' => true, 'active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Additional driver', 'price' => 300, 'per_day' => false, 'active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Chauffeur (8 hrs)', 'price' => 1000, 'per_day' => true, 'active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
    public function down(): void {
        Schema::dropIfExists('activity_logs'); Schema::dropIfExists('extras'); Schema::dropIfExists('promo_codes');
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void {
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->string('phone', 40)->nullable();
            $t->string('license_number', 60)->nullable();
            $t->text('notes')->nullable();
            $t->boolean('is_blocked')->default(false);
            $t->timestamps();
        });

        Schema::table('bookings', function (Blueprint $t) {
            $t->foreignId('customer_id')->nullable()->after('car_id')->constrained()->nullOnDelete();
            $t->decimal('base_amount', 12, 2)->default(0);
            $t->decimal('extras_amount', 12, 2)->default(0);
            $t->decimal('discount_amount', 12, 2)->default(0);
            $t->string('promo_code', 30)->nullable();
            $t->json('extras')->nullable();
            $t->decimal('late_fee', 12, 2)->default(0);
            $t->decimal('damage_fee', 12, 2)->default(0);
            $t->decimal('other_fee', 12, 2)->default(0);
            $t->timestamp('picked_up_at')->nullable();
            $t->unsignedInteger('pickup_odometer')->nullable();
            $t->string('pickup_fuel', 10)->nullable();
            $t->text('pickup_notes')->nullable();
            $t->timestamp('returned_at')->nullable();
            $t->unsignedInteger('return_odometer')->nullable();
            $t->string('return_fuel', 10)->nullable();
            $t->text('return_notes')->nullable();
            $t->text('damage_notes')->nullable();
        });

        // Backfill from existing bookings
        DB::table('bookings')->update(['base_amount' => DB::raw('total')]);
        foreach (DB::table('bookings')->orderBy('id')->get() as $b) {
            $email = strtolower($b->customer_email);
            $id = DB::table('customers')->where('email', $email)->value('id')
                ?? DB::table('customers')->insertGetId([
                    'name' => $b->customer_name, 'email' => $email, 'phone' => $b->customer_phone,
                    'license_number' => $b->license_number, 'created_at' => now(), 'updated_at' => now(),
                ]);
            DB::table('bookings')->where('id', $b->id)->update(['customer_id' => $id]);
        }
    }
    public function down(): void {
        Schema::table('bookings', function (Blueprint $t) {
            $t->dropConstrainedForeignId('customer_id');
            $t->dropColumn(['base_amount','extras_amount','discount_amount','promo_code','extras','late_fee','damage_fee','other_fee',
                'picked_up_at','pickup_odometer','pickup_fuel','pickup_notes','returned_at','return_odometer','return_fuel','return_notes','damage_notes']);
        });
        Schema::dropIfExists('customers');
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void {
        Schema::table('users', fn (Blueprint $t) => $t->string('role', 20)->default('staff')->after('is_admin'));
        DB::table('users')->where('is_admin', true)->update(['role' => 'admin']); // existing admins stay admins
    }
    public function down(): void { Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role')); }
};

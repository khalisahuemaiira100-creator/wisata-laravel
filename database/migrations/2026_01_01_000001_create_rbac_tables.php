<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('nama_role')->unique(); // admin | pengelola | wisatawan
            $t->timestamps();
        });
        Schema::create('permissions', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();
            $t->string('deskripsi')->nullable();
            $t->timestamps();
        });
        // Permission * -- * Role
        Schema::create('permission_role', function (Blueprint $t) {
            $t->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $t->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $t->primary(['role_id', 'permission_id']);
        });
        // Role 1 -- * User
        Schema::table('users', function (Blueprint $t) {
            $t->renameColumn('name', 'nama');
            $t->foreignId('role_id')->nullable()->after('password')->constrained('roles');
            $t->string('no_hp')->nullable();
        });
    }
    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('role_id');
            $t->dropColumn('no_hp');
            $t->renameColumn('nama', 'name');
        });
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};

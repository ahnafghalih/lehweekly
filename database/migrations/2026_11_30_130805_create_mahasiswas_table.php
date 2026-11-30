
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->string('nama')->nullable();
            $table->string('nim')->nullable()->unique();
            $table->string('prodi')->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('nohp')->nullable();
            $table->string('foto')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropUnique(['nim']);
            $table->dropUnique(['email']);

            $table->dropColumn([
                'nama',
                'nim',
                'prodi',
                'email',
                'nohp',
                'foto'
            ]);
        });
    }
};

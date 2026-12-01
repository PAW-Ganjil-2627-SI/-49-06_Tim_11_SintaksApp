<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('topik_penelitian_0292')) {
            Schema::create('topik_penelitian_0292', function (Blueprint $table) {
                $table->id();
                $table->string('topik');
                $table->string('rumpun_ilmu');
                $table->string('kata_kunci');
                $table->text('deskripsi');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('topik_penelitian_0292');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ccd_benchmarks', function (Blueprint $table) {
            $table->decimal('targ_kinerja', 9, 2)->change();
            $table->decimal('real_kinerja', 9, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ccd_benchmark', function (Blueprint $table) {
            $table->decimal('targ_kinerja', 6, 2)->change();
            $table->decimal('real_kinerja', 6, 2)->change();
        });
    }
};

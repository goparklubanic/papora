<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ccd_benchmarks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('master_ik');
            $table->foreign('master_ik')->references('master_ik')->on('ccd_indicators');
            $table->integer('tahun');
            $table->integer('triwulan')->comment('1 sampai 4');
            $table->decimal('targ_kinerja', 6, 2);
            $table->decimal('real_kinerja', 6, 2);
            $table->decimal('capn_kinerja', 6, 2);
            $table->integer('targ_finance');
            $table->integer('real_finance');
            $table->decimal('capn_keuangan', 6, 2);
            $table->text('masalah');
            $table->text('solusi');
            $table->text('analisa');
            $table->timestamps();
            $table->softDeletes('deleted_at');
        });
        // SQLite tidak mendukung ALTER TABLE ... ADD CONSTRAINT,
        // sehingga constraint hanya ditambahkan pada driver yang mendukungnya.
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE ccd_benchmarks ADD CONSTRAINT chk_tw CHECK (triwulan BETWEEN 1 AND 4)');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ccd_benchmarks');
    }
};

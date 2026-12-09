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
        Schema::create('ccd_indicators', function (Blueprint $table) {
            $table->string('master_ik')->primary();
            $table->string('master_id')->constrained('ccd_descs');
            $table->string('ik_id',2);
            $table->text('indikator');
            $table->string('satuan');
            $table->string('baseline')->nullable();
            $table->decimal('t1', 8, 2)->nullable();
            $table->decimal('t2', 8, 2)->nullable();
            $table->decimal('t3', 8, 2)->nullable();
            $table->decimal('t4', 8, 2)->nullable();
            $table->decimal('t5', 8, 2)->nullable();
            $table->text('iku_alasan')->nullable();
            $table->text('iku_formulasi')->nullable();
            $table->text('iku_tipehitung')->nullable();
            $table->text('iku_do')->nullable();
            $table->text('iku_sumberdata')->nullable();
	        $table->text('iku_penjab')->nullable();
            // target triwulan
            $table->decimal('tt1_tw1', 8, 2)->default('0.00');
            $table->decimal('tt1_tw2', 8, 2)->default('0.00');
            $table->decimal('tt1_tw3', 8, 2)->default('0.00');
            $table->decimal('tt1_tw4', 8, 2)->default('0.00');
            $table->decimal('tt2_tw1', 8, 2)->default('0.00');
            $table->decimal('tt2_tw2', 8, 2)->default('0.00');
            $table->decimal('tt2_tw3', 8, 2)->default('0.00');
            $table->decimal('tt2_tw4', 8, 2)->default('0.00');
            $table->decimal('tt3_tw1', 8, 2)->default('0.00');
            $table->decimal('tt3_tw2', 8, 2)->default('0.00');
            $table->decimal('tt3_tw3', 8, 2)->default('0.00');
            $table->decimal('tt3_tw4', 8, 2)->default('0.00');
            $table->decimal('tt4_tw1', 8, 2)->default('0.00');
            $table->decimal('tt4_tw2', 8, 2)->default('0.00');
            $table->decimal('tt4_tw3', 8, 2)->default('0.00');
            $table->decimal('tt4_tw4', 8, 2)->default('0.00');
            $table->decimal('tt5_tw1', 8, 2)->default('0.00');
            $table->decimal('tt5_tw2', 8, 2)->default('0.00');
            $table->decimal('tt5_tw3', 8, 2)->default('0.00');
            $table->decimal('tt5_tw4', 8, 2)->default('0.00');
            // capaian triwulan
            $table->decimal('ct1_tw1', 8, 2)->default('0.00');
            $table->decimal('ct1_tw2', 8, 2)->default('0.00');
            $table->decimal('ct1_tw3', 8, 2)->default('0.00');
            $table->decimal('ct1_tw4', 8, 2)->default('0.00');
            $table->decimal('ct2_tw1', 8, 2)->default('0.00');
            $table->decimal('ct2_tw2', 8, 2)->default('0.00');
            $table->decimal('ct2_tw3', 8, 2)->default('0.00');
            $table->decimal('ct2_tw4', 8, 2)->default('0.00');
            $table->decimal('ct3_tw1', 8, 2)->default('0.00');
            $table->decimal('ct3_tw2', 8, 2)->default('0.00');
            $table->decimal('ct3_tw3', 8, 2)->default('0.00');
            $table->decimal('ct3_tw4', 8, 2)->default('0.00');
            $table->decimal('ct4_tw1', 8, 2)->default('0.00');
            $table->decimal('ct4_tw2', 8, 2)->default('0.00');
            $table->decimal('ct4_tw3', 8, 2)->default('0.00');
            $table->decimal('ct4_tw4', 8, 2)->default('0.00');
            $table->decimal('ct5_tw1', 8, 2)->default('0.00');
            $table->decimal('ct5_tw2', 8, 2)->default('0.00');
            $table->decimal('ct5_tw3', 8, 2)->default('0.00');
            $table->decimal('ct5_tw4', 8, 2)->default('0.00');
            $table->timestamps();
            $table->softDeletes('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ccd_indicators');
    }
};

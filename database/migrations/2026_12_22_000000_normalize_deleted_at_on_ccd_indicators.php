<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Normalisasi nilai deleted_at lama (0 / kosong) menjadi NULL agar data
     * indikator lama tetap terbaca oleh SoftDeletes.
     */
    public function up(): void
    {
        DB::table('ccd_indicators')
            ->whereNotNull('deleted_at')
            ->whereRaw("CAST(deleted_at AS CHAR) IN ('0', '', '0000-00-00 00:00:00')")
            ->update(['deleted_at' => null]);
    }

    public function down(): void
    {
        // Nilai lama tidak dikembalikan karena tidak ada informasi asal per baris.
    }
};

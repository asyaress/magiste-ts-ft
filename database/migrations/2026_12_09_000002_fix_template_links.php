<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Tombol slider bawaan mengarah ke anchor yang tidak ada di beranda → arahkan ke halaman yang benar. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['btn1_url', 'btn2_url'] as $col) {
            DB::table('hero_slides')->where($col, '#kurikulum')->update([$col => '/kurikulum']);
            DB::table('hero_slides')->where($col, '#sistem-perkuliahan')->update([$col => '/jadwal']);
        }
    }

    public function down(): void
    {
        //
    }
};

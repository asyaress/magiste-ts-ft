<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Tautan "#" (placeholder template) di data dosen → kosong, agar ikon yang tidak berfungsi tidak tampil. */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['profile_url', 'linkedin_url', 'scholar_url', 'website_url'] as $col) {
            DB::table('teachers')->whereIn($col, ['#', ''])->update([$col => null]);
        }
    }

    public function down(): void
    {
        //
    }
};

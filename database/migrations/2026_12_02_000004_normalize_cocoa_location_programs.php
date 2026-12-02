<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('cocoa_locations')
            ->where('program', 'Perluasan')
            ->update(['program' => 'perluasan']);
        DB::table('cocoa_locations')
            ->where('program', 'Peremajaan')
            ->update(['program' => 'peremajaan']);
    }

    public function down(): void
    {
        DB::table('cocoa_locations')
            ->where('program', 'perluasan')
            ->update(['program' => 'Perluasan']);
        DB::table('cocoa_locations')
            ->where('program', 'peremajaan')
            ->update(['program' => 'Peremajaan']);
    }
};

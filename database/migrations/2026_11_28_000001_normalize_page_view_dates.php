<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Earlier builds stored `viewed_on` as "Y-m-d 00:00:00", which broke the daily counter lookup. Trim to a plain date. */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('page_views')->update(['viewed_on' => DB::raw('substr(viewed_on, 1, 10)')]);
    }

    public function down(): void {}
};

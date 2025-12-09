<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Remove "Categories / " prefix from category names
        DB::table('categories')
            ->where('name', 'like', 'Categories / %')
            ->update([
                'name' => DB::raw("REPLACE(name, 'Categories / ', '')"),
                'slug' => DB::raw("REPLACE(slug, 'categories-', '')")
            ]);
    }

    public function down(): void
    {
        // Add back "Categories / " prefix to category names
        DB::table('categories')
            ->where('name', 'not like', 'Categories / %')
            ->update([
                'name' => DB::raw("CONCAT('Categories / ', name)"),
                'slug' => DB::raw("CONCAT('categories-', slug)")
            ]);
    }
};
